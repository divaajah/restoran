<?php

namespace App\Http\Controllers;

use App\Services\ProfileService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProfileController extends Controller
{
    public function __construct(
        private readonly ProfileService $profileService
    ) {}

    public function index(): View
    {
        $user = Auth::user()->load('unitUsahas');
        $qrSvg = $this->profileService->generateQrSvg($user);
        $profileData = $this->profileService->formatProfileResponse($user);

        return view('profile.index', compact('user', 'qrSvg', 'profileData'));
    }

    public function update(Request $request): JsonResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'alamat' => ['nullable', 'string'],
            'telpon' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],
            'email' => ['required', 'email', 'max:100', 'unique:tb_users,email,'.$user->id_user.',id_user'],
            'keterangan' => ['nullable', 'string'],
            'tanggal_masuk' => ['nullable', 'date'],
        ]);

        $user->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Profil berhasil diperbarui.',
            'data' => $this->profileService->formatProfileResponse($user->fresh()),
        ]);
    }

    public function updateFoto(Request $request): JsonResponse
    {
        $user = Auth::user();

        $request->validate([
            'foto_profil' => ['required', 'image', 'max:2048'],
        ]);

        if ($user->foto_profil) {
            Storage::disk('public')->delete($user->foto_profil);
        }

        $path = $request->file('foto_profil')->store('profile', 'public');
        $user->update(['foto_profil' => $path]);

        return response()->json([
            'success' => true,
            'message' => 'Foto profil berhasil diperbarui.',
            'data' => $this->profileService->formatProfileResponse($user->fresh()),
        ]);
    }

    public function downloadQr(): StreamedResponse|Response
    {
        $user = Auth::user();
        $png = $this->profileService->generateQrPng($user);

        return response($png, 200, [
            'Content-Type' => 'image/png',
            'Content-Disposition' => 'attachment; filename="qr-'.($user->username ?? 'profile').'.png"',
        ]);
    }
}
