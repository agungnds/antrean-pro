<?php

namespace App\Http\Controllers;

use App\Models\QueueHistory;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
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
     * Validasi Login Operator (setara checkLogin di code.gs).
     */
    public function checkLogin(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $email = strtolower(trim($validated['email']));
        $user = User::whereRaw('LOWER(email) = ?', [$email])->first();

        if ($user && Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'success' => true,
                'email' => $user->email,
            ]);
        }

        return response()->json(['success' => false]);
    }

    /**
     * Mendaftarkan User Baru (setara registerUser di code.gs).
     */
    public function registerUser(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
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
     * Ambil nomor terakhir untuk user + prefix tertentu (setara getLatestNumber di code.gs).
     */
    public function getLatestNumber(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string'],
            'prefix' => ['required', 'string', 'max:10'],
        ]);

        $email = strtolower(trim($validated['email']));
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
     * Ambil nomor terbaru tiap prefix berdasarkan EMAIL tertentu (setara getDashboardData di code.gs).
     */
    public function getDashboardData(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string'],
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
     * Tambah antrean baru (setara nextQueue di code.gs).
     */
    public function nextQueue(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string'],
            'prefix' => ['required', 'string', 'max:10'],
        ]);

        $email = strtolower(trim($validated['email']));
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
     * Menghapus semua riwayat antrean berdasarkan email user (setara clearUserData di code.gs).
     */
    public function clearUserData(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string'],
        ]);

        $email = strtolower(trim($validated['email']));

        QueueHistory::whereRaw('LOWER(email) = ?', [$email])->delete();

        return response()->json(['success' => true]);
    }
}
