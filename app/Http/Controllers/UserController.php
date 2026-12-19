<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\Balita;
use App\Models\IbuHamil;
use App\Models\Posyandu;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(User::class, 'user', ['except' => ['show']]);
    }

    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $role = $request->string('role')->toString();
        $users = User::query()
            ->with('posyandu')
            ->when($search !== '', fn (Builder $query) => $query->where(
                fn (Builder $searchQuery) => $searchQuery
                    ->where('name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%'),
            ))
            ->when(in_array($role, ['admin', 'kader', 'keluarga'], true), fn (Builder $query) => $query->where('role', $role))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'search', 'role'));
    }

    public function create(): View
    {
        return view('admin.users.create', $this->formData(new User));
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $balitaIds = $data['balita_ids'] ?? [];
        $ibuHamilIds = $data['ibu_hamil_ids'] ?? [];
        unset($data['balita_ids'], $data['ibu_hamil_ids']);

        $user = DB::transaction(function () use ($data, $balitaIds, $ibuHamilIds): User {
            $user = User::create($data);
            $user->balitas()->sync($user->isKeluarga() ? $balitaIds : []);
            $user->ibuHamils()->sync($user->isKeluarga() ? $ibuHamilIds : []);

            return $user;
        });

        return redirect()
            ->route('users.index')
            ->with('success', 'Akun pengguna berhasil dibuat.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', $this->formData($user));
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();
        $balitaIds = $data['balita_ids'] ?? [];
        $ibuHamilIds = $data['ibu_hamil_ids'] ?? [];
        unset($data['balita_ids'], $data['ibu_hamil_ids']);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        if ($user->isAdmin() && $data['role'] !== 'admin' && User::query()->where('role', 'admin')->count() === 1) {
            return back()
                ->withInput()
                ->with('error', 'Akun administrator terakhir tidak dapat diturunkan perannya.');
        }

        $updated = DB::transaction(function () use ($data, $balitaIds, $ibuHamilIds, $user): bool {
            if (! $user->update($data)) {
                return false;
            }

            $user->balitas()->sync($user->isKeluarga() ? $balitaIds : []);
            $user->ibuHamils()->sync($user->isKeluarga() ? $ibuHamilIds : []);

            return true;
        });

        if (! $updated) {
            return back()->withInput()->with('error', 'Akun pengguna gagal diperbarui.');
        }

        return redirect()
            ->route('users.index')
            ->with('success', 'Akun pengguna berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->isAdmin() && User::query()->where('role', 'admin')->count() === 1) {
            return redirect()
                ->route('users.index')
                ->with('error', 'Akun administrator terakhir tidak dapat dihapus.');
        }

        if (! $user->delete()) {
            return redirect()
                ->route('users.index')
                ->with('error', 'Akun pengguna gagal dihapus.');
        }

        return redirect()
            ->route('users.index')
            ->with('success', 'Akun pengguna berhasil dihapus.');
    }

    /**
     * @return array{user: User, posyandus: Collection, balitas: Collection, ibuHamils: Collection}
     */
    private function formData(User $user): array
    {
        return [
            'user' => $user->exists ? $user->load(['balitas', 'ibuHamils']) : $user,
            'posyandus' => Posyandu::query()->orderBy('name')->get(),
            'balitas' => Balita::query()->orderBy('nama_anak')->get(),
            'ibuHamils' => IbuHamil::query()->orderBy('nama_ibu')->get(),
        ];
    }
}
