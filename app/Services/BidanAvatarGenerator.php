<?php

namespace App\Services;

use App\Models\Bidan;
use Illuminate\Support\Facades\Storage;

class BidanAvatarGenerator
{
    /**
     * @return array{success: bool, path: ?string, error: ?string}
     */
    public function generate(Bidan $bidan): array
    {
        if ($bidan->foto !== null && Storage::disk('public')->exists($bidan->foto)) {
            return ['success' => true, 'path' => $bidan->foto, 'error' => null];
        }

        $seed = $bidan->id > 0 ? $bidan->id : abs(crc32($bidan->nama_bidan));
        $skinTones = ['#F2C6A0', '#E9B78C', '#D99A72', '#C9835B', '#A96548', '#8E5742'];
        $hairColors = ['#24202B', '#35291F', '#493328', '#1D1A20'];
        $uniformColors = ['#6EC3D8', '#77AFCF', '#91C9DE', '#AFCBDF'];

        $skin = $skinTones[$seed % count($skinTones)];
        $hair = $hairColors[($seed * 3) % count($hairColors)];
        $uniform = $uniformColors[($seed * 5) % count($uniformColors)];
        $hairstyle = $seed % 3;
        $faceOffset = (($seed % 5) - 2) * 3;

        $hairShape = match ($hairstyle) {
            0 => '<path d="M178 240c-8-84 24-128 78-128 58 0 91 43 82 132l-25-36c-31-23-76-26-114-3z" fill="'.$hair.'"/>',
            1 => '<path d="M169 238c-7-89 29-130 87-130 60 0 92 48 82 133l-20-25c-22-37-65-52-116-31z" fill="'.$hair.'"/>',
            default => '<path d="M174 232c-4-79 30-121 82-121 55 0 88 40 84 124l-28-32c-28-20-82-23-112 7z" fill="'.$hair.'"/>',
        };

        $hairBack = match ($hairstyle) {
            0 => '<path d="M164 195c0-77 38-123 92-123 57 0 96 46 92 124l-30 117H192z" fill="'.$hair.'"/>',
            1 => '<path d="M166 180c2-73 43-108 92-108 55 0 91 39 90 116l-22 184H184z" fill="'.$hair.'"/>',
            default => '<path d="M168 188c0-78 39-116 90-116 56 0 91 44 90 119l-27 128H193z" fill="'.$hair.'"/>',
        };

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="512" height="512" viewBox="0 0 512 512" role="img" aria-label="Ilustrasi representatif avatar bidan profesional">
<rect width="512" height="512" fill="#EAF4F6"/>
<rect y="368" width="512" height="144" fill="#D4E9ED"/>
<path d="M48 368V132h416v236" fill="#F8FBFC"/>
<rect x="62" y="150" width="388" height="218" rx="18" fill="#DDECF0"/>
<rect x="82" y="174" width="348" height="168" rx="14" fill="#EDF6F7"/>
<path d="M112 342h288" stroke="#B8D3D8" stroke-width="8"/>
<circle cx="430" cy="85" r="38" fill="#C7E2E7"/>
<path d="M406 85h48M430 61v48" stroke="#8AC2CC" stroke-width="8"/>
'.$hairBack.'
<ellipse cx="'.(256 + $faceOffset).'" cy="239" rx="98" ry="112" fill="'.$skin.'"/>
'.$hairShape.'
<ellipse cx="'.(226 + $faceOffset).'" cy="226" rx="8" ry="6" fill="#382B27"/>
<ellipse cx="'.(288 + $faceOffset).'" cy="226" rx="8" ry="6" fill="#382B27"/>
<path d="M'.(240 + $faceOffset).' 292c12 10 27 10 39 0" fill="none" stroke="#A35C58" stroke-width="7" stroke-linecap="round"/>
<path d="M'.(256 + $faceOffset).' 238c-4 20-7 29-2 34h16" fill="none" stroke="#C58A69" stroke-width="5" stroke-linecap="round"/>
<path d="M126 512c8-93 48-137 130-137s122 44 130 137z" fill="'.$uniform.'"/>
<path d="M207 375l49 64 49-64" fill="#F7FAFB"/>
<path d="M256 439v73" stroke="#E0EEF2" stroke-width="5"/>
<circle cx="256" cy="457" r="13" fill="#F8FBFC" stroke="#86B7C5" stroke-width="5"/>
<path d="M256 470c-36 19-48 42-48 42" fill="none" stroke="#86B7C5" stroke-width="5"/>
<circle cx="208" cy="512" r="7" fill="#86B7C5"/>
</svg>';

        $path = 'bidans/avatar-'.$bidan->id.'.svg';

        try {
            $saved = Storage::disk('public')->put($path, $svg);
        } catch (\Throwable $exception) {
            return ['success' => false, 'path' => null, 'error' => $exception->getMessage()];
        }

        if (! $saved) {
            return ['success' => false, 'path' => null, 'error' => 'File avatar gagal disimpan.'];
        }

        return ['success' => true, 'path' => $path, 'error' => null];
    }
}
