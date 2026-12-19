<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateBidanProfileRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BidanProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $bidan = $request->user()->bidan()->firstOrFail();

        return view('consultations.bidan-profile', compact('bidan'));
    }

    public function update(UpdateBidanProfileRequest $request): RedirectResponse
    {
        $bidan = $request->user()->bidan()->firstOrFail();
        $data = $request->validated();
        $fotoLama = $bidan->foto;

        if ($request->hasFile('foto')) {
            $fotoBaru = $request->file('foto')->store('bidans', 'public');

            if ($fotoBaru === false) {
                return back()->withInput()->with('error', 'Foto bidan gagal diunggah.');
            }

            $data['foto'] = $fotoBaru;
        }

        if (! $bidan->update($data)) {
            if (isset($data['foto'])) {
                Storage::disk('public')->delete($data['foto']);
            }

            return back()->withInput()->with('error', 'Profil bidan gagal diperbarui.');
        }

        if (
            isset($data['foto'])
            && $fotoLama !== null
            && Storage::disk('public')->exists($fotoLama)
            && ! Storage::disk('public')->delete($fotoLama)
        ) {
            return back()->with('error', 'Profil berhasil diperbarui, tetapi avatar lama gagal dibersihkan.');
        }

        return back()->with('success', 'Profil bidan berhasil diperbarui.');
    }
}
