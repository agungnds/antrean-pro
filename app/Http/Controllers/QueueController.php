<?php

namespace App\Http\Controllers;

use App\Models\QueueHistory;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class QueueController extends Controller
{
    /**
     * Tampilkan halaman utama Sistem Antrean Multi-Counter.
     */
    public function index(): View
    {
        return view('index');
    }

    /**
     * Validasi Login Operator dan buat sesi autentikasi di server.
     */
    public function checkLogin(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $email = strtolower(trim($validated['email']));
        $user = User::whereRaw('LOWER(email) = ?', [$email])->first();

        if ($user && Hash::check($validated['password'], $user->password)) {
            Auth::login($user);
            $request->session()->regenerate();

            return response()->json([
                'success' => true,
                'email' => $user->email,
            ]);
        }

        return response()->json(['success' => false]);
    }

    /**
     * Logout operator dan invalidate sesi.
     */
    public function logout(Request $request): JsonResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'success' => true,
            'csrfToken' => csrf_token(),
        ]);
    }

    /**
     * Mendaftarkan User Baru dengan panjang password minimal 8 karakter.
     */
    public function registerUser(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $email = strtolower(trim($validated['email']));

        if (User::whereRaw('LOWER(email) = ?', [$email])->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Email sudah terdaftar!',
            ]);
        }

        User::create([
            'name' => explode('@', $email)[0],
            'email' => $email,
            'password' => $validated['password'],
        ]);

        return response()->json(['success' => true]);
    }

    /**
     * Ambil nomor terakhir untuk operator terautentikasi + prefix tertentu.
     */
    public function getLatestNumber(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'prefix' => ['required', 'string', 'regex:/^[A-Z]$/'],
        ]);

        $email = strtolower(trim($request->user()->email));
        $prefix = $validated['prefix'];

        $lastNum = QueueHistory::whereRaw('LOWER(email) = ?', [$email])
            ->where('prefix', $prefix)
            ->orderByDesc('id')
            ->value('number');

        return response()->json([
            'number' => (int) ($lastNum ?? 0),
        ]);
    }

    /**
     * Ambil nomor terbaru tiap prefix berdasarkan EMAIL tertentu (Monitor Publik).
     */
    public function getDashboardData(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'max:255'],
        ]);

        $email = strtolower(trim($validated['email']));

        $rows = QueueHistory::whereRaw('LOWER(email) = ?', [$email])
            ->orderByDesc('id')
            ->get(['prefix', 'number']);

        $latest = [];
        foreach ($rows as $row) {
            if (! isset($latest[$row->prefix])) {
                $latest[$row->prefix] = $row->prefix . str_pad((string) $row->number, 3, '0', STR_PAD_LEFT);
            }
        }

        return response()->json(empty($latest) ? (object) [] : $latest);
    }

    /**
     * Tambah antrean baru untuk operator terautentikasi.
     */
    public function nextQueue(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'prefix' => ['required', 'string', 'regex:/^[A-Z]$/'],
        ]);

        $email = strtolower(trim($request->user()->email));
        $prefix = $validated['prefix'];

        $result = DB::transaction(function () use ($email, $prefix): array {
            $currentLast = QueueHistory::whereRaw('LOWER(email) = ?', [$email])
                ->where('prefix', $prefix)
                ->orderByDesc('id')
                ->lockForUpdate()
                ->value('number');

            $nextNum = ((int) ($currentLast ?? 0)) + 1;

            QueueHistory::create([
                'email' => $email,
                'prefix' => $prefix,
                'number' => $nextNum,
            ]);

            $formatted = $prefix . str_pad((string) $nextNum, 3, '0', STR_PAD_LEFT);

            return [
                'number' => $nextNum,
                'formatted' => $formatted,
            ];
        });

        return response()->json($result);
    }

    /**
     * Menghapus riwayat antrean milik operator terautentikasi (per jalur atau semua jalur).
     */
    public function clearUserData(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'prefix' => ['nullable', 'string', 'regex:/^[A-Z]$/'],
        ]);

        $email = strtolower(trim($request->user()->email));
        $prefix = $validated['prefix'] ?? null;

        $query = QueueHistory::whereRaw('LOWER(email) = ?', [$email]);

        if ($prefix !== null) {
            $query->where('prefix', $prefix);
        }

        $query->delete();

        return response()->json([
            'success' => true,
            'prefix' => $prefix,
        ]);
    }
}
