<?php

namespace App\Services;

use App\Models\User;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ProfileService
{
    public function buildQrPayload(User $user): string
    {
        $lines = array_filter([
            'Nama: '.($user->nama ?? '-'),
            'Username: '.($user->username ?? '-'),
            'Telpon: '.($user->telpon ?? '-'),
            'Email: '.($user->email ?? '-'),
            $user->jabatan ? 'Jabatan: '.$user->jabatan : null,
        ]);

        return implode("\n", $lines);
    }

    public function generateQrSvg(User $user, int $size = 150): string
    {
        return QrCode::size($size)
            ->margin(1)
            ->generate($this->buildQrPayload($user));
    }

    public function generateQrPng(User $user, int $size = 300): string
    {
        return QrCode::format('png')
            ->size($size)
            ->margin(1)
            ->generate($this->buildQrPayload($user));
    }

    /**
     * @return array<string, mixed>
     */
    public function formatProfileResponse(User $user): array
    {
        $user->load('unitUsahas');

        return [
            'id_user' => $user->id_user,
            'no' => $user->id_user,
            'username' => $user->username,
            'nama' => $user->nama,
            'jabatan' => $user->jabatan,
            'alamat' => $user->alamat,
            'telpon' => $user->telpon,
            'email' => $user->email,
            'keterangan' => $user->keterangan,
            'tanggal_masuk' => $user->tanggal_masuk?->format('Y-m-d'),
            'tanggal_masuk_label' => $user->tanggal_masuk?->format('d/m/Y') ?? '-',
            'foto_url' => $user->foto_profil_url,
            'unit_usahas' => $user->unitUsahas->map(fn ($unit) => [
                'nama_unit' => $unit->nama_unit,
                'jabatan' => $unit->pivot->jabatan,
                'label' => $unit->nama_unit.' — '.($unit->pivot->jabatan ?: '-'),
            ])->values()->all(),
            'qr_svg' => $this->generateQrSvg($user),
        ];
    }
}
