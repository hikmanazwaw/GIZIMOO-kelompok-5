<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBidanRequest;
use App\Http\Requests\UpdateBidanRequest;
use App\Models\Bidan;
use App\Services\BidanAvatarGenerator;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BidanController extends Controller
{
    public function __construct(private readonly BidanAvatarGenerator $avatarGenerator)
    {
        $this->authorizeResource(Bidan::class, 'bidan', ['except' => ['index', 'show']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $status = $request->string('status')->toString();
        $tempatPraktik = $request->string('tempat_praktik')->toString();
        $sort = $request->string('sort')->toString();
        $sort = in_array($sort, ['nama_bidan', 'created_at'], true) ? $sort : 'created_at';
        $direction = $request->string('direction')->toString();
        $direction = in_array($direction, ['asc', 'desc'], true)
            ? $direction
            : ($sort === 'nama_bidan' ? 'asc' : 'desc');
        $user = $request->user();

        if ($user !== null) {
            $this->authorize('viewAny', Bidan::class);
        }

        $bidans = Bidan::query()
            ->when($user === null, fn (Builder $query) => $query->where('status_aktif', 'Aktif'))
            ->when($search !== '', function (Builder $query) use ($search, $user): void {
                $query->where(function (Builder $query) use ($search, $user): void {
                    $query->where('nama_bidan', 'like', '%'.$search.'%')
                        ->orWhere('tempat_praktik', 'like', '%'.$search.'%');

                    if ($user !== null) {
                        $query->orWhere('nomor_str', 'like', '%'.$search.'%');
                    }
                });
            })
            ->when(in_array($status, ['Aktif', 'Cuti', 'Nonaktif'], true), function (Builder $query) use ($status): void {
                $query->where('status_aktif', $status);
            })
            ->when($tempatPraktik !== '', function (Builder $query) use ($tempatPraktik): void {
                $query->where('tempat_praktik', $tempatPraktik);
            })
            ->orderBy($sort, $direction)
            ->orderBy('id', $direction)
            ->paginate(10)
            ->withQueryString();

        $tempatPraktiks = Bidan::query()
            ->when($user === null, fn (Builder $query) => $query->where('status_aktif', 'Aktif'))
            ->select('tempat_praktik')
            ->distinct()
            ->orderBy('tempat_praktik')
            ->pluck('tempat_praktik');

        foreach ($bidans->getCollection() as $bidan) {
            $this->ensureAvatar($bidan);
        }

        return view('bidans.index', compact(
            'bidans',
            'search',
            'status',
            'tempatPraktik',
            'tempatPraktiks',
            'sort',
            'direction',
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('bidans.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBidanRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('bidans', 'public');

            if ($foto === false) {
                return back()
                    ->withInput()
                    ->with('error', 'Foto bidan gagal diunggah. Silakan coba kembali.');
            }

            $data['foto'] = $foto;
        }

        $bidan = Bidan::create($data);

        $this->ensureAvatar($bidan);

        return redirect()
            ->route('bidans.show', $bidan)
            ->with('success', 'Data bidan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Bidan $bidan): View
    {
        if ($request->user() === null) {
            abort_unless($bidan->status_aktif === 'Aktif', 404);
        } else {
            $this->authorize('view', $bidan);
        }

        $this->ensureAvatar($bidan);

        return view('bidans.show', compact('bidan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Bidan $bidan): View
    {
        $this->ensureAvatar($bidan);

        return view('bidans.edit', compact('bidan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBidanRequest $request, Bidan $bidan): RedirectResponse
    {
        $data = $request->validated();
        $fotoLama = $bidan->foto;

        if ($request->hasFile('foto')) {
            $fotoBaru = $request->file('foto')->store('bidans', 'public');

            if ($fotoBaru === false) {
                return back()
                    ->withInput()
                    ->with('error', 'Foto bidan gagal diunggah. Data belum diperbarui.');
            }

            $data['foto'] = $fotoBaru;
        }

        if (! $bidan->update($data)) {
            if (isset($data['foto']) && ! Storage::disk('public')->delete($data['foto'])) {
                return redirect()
                    ->route('bidans.show', $bidan)
                    ->with('error', 'Data bidan gagal diperbarui dan foto baru gagal dibersihkan.');
            }

            return redirect()
                ->route('bidans.show', $bidan)
                ->with('error', 'Data bidan gagal diperbarui. Silakan coba kembali.');
        }

        if (
            isset($data['foto'])
            && $fotoLama !== null
            && Storage::disk('public')->exists($fotoLama)
            && ! Storage::disk('public')->delete($fotoLama)
        ) {
            return redirect()
                ->route('bidans.show', $bidan)
                ->with('error', 'Data bidan berhasil diperbarui, tetapi foto lama gagal dihapus.');
        }

        return redirect()
            ->route('bidans.show', $bidan)
            ->with('success', 'Data bidan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Bidan $bidan): RedirectResponse
    {
        if ($bidan->consultations()->exists()) {
            return redirect()
                ->route('bidans.show', $bidan)
                ->with('error', 'Profil bidan tidak dapat dihapus karena memiliki riwayat konsultasi.');
        }

        $foto = $bidan->foto;

        if (! $bidan->delete()) {
            return redirect()
                ->route('bidans.index')
                ->with('error', 'Data bidan gagal dihapus. Silakan coba kembali.');
        }

        if (
            $foto !== null
            && Storage::disk('public')->exists($foto)
            && ! Storage::disk('public')->delete($foto)
        ) {
            return redirect()
                ->route('bidans.index')
                ->with('error', 'Data bidan berhasil dihapus, tetapi foto gagal dihapus dari penyimpanan.');
        }

        return redirect()
            ->route('bidans.index')
            ->with('success', 'Data bidan berhasil dihapus.');
    }

    private function ensureAvatar(Bidan $bidan): void
    {
        if ($bidan->foto !== null && Storage::disk('public')->exists($bidan->foto)) {
            return;
        }

        $result = $this->avatarGenerator->generate($bidan);

        if ($result['success'] && $result['path'] !== null) {
            $bidan->forceFill(['foto' => $result['path']])->save();
        }
    }
}
