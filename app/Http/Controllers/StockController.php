<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index()
    {
        $counts = $this->getCurrentCounts();
        return view('dashboard', compact('counts'));
    }

    public function take(Request $request)
    {
        $type = $request->type;

        // 1. LOGIKA CANVA (Unlimited Copy - Tidak Pernah Habis/Dihapus)
        if ($type === 'canva') {
            $account = Account::where('type', 'canva')->first();

            if (!$account) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stok Canva Habis!'
                ]);
            }

            // Canva hanya dikembalikan, tidak diubah atau dihapus
            $finalText = $account->content;

            return response()->json([
                'success' => true,
                'data' => $finalText,
                'type' => 'canva',
                'is_canva' => true
            ]);
        }

        // 2. LOGIKA PRIME VIDEO (5 Profile + PIN Berbeda)
        if ($type === 'primevideo') {
            $account = Account::where('type', 'primevideo')
                ->where('is_expired', false)
                ->orderBy('usage_count', 'asc')
                ->first();

            if (!$account) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stok Prime Video Habis!'
                ]);
            }

            $account->usage_count += 1;

            $pins = [
                1 => '11111',
                2 => '22122',
                3 => '33233',
                4 => '44344',
                5 => '55455'
            ];
            $currentPin = $pins[$account->usage_count] ?? 'No PIN';

            if ($account->usage_count >= 5) {
                $account->is_expired = true;
            }
            $account->save();

            $parts = explode(':', $account->content);
            $email = $parts[0] ?? '-';
            $pass = $parts[1] ?? '-';

            $finalText = "PRIME VIDEO PREMIUM\nEmail: $email\nPassword: $pass\nProfile: " . $account->usage_count . "\nPIN Profile: $currentPin";

            return response()->json([
                'success' => true,
                'data' => $finalText,
                'type' => 'primevideo'
            ]);
        }

        // 3. LOGIKA NETFLIX (5 Kali Pakai)
        if ($type === 'netflix') {
            $account = Account::where('type', 'netflix')
                ->where('is_expired', false)
                ->orderBy('usage_count', 'asc')
                ->first();

            if (!$account) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stok Netflix Habis!'
                ]);
            }

            $account->usage_count += 1;
            if ($account->usage_count >= 5) {
                $account->is_expired = true;
            }
            $account->save();

            $parts = explode(':', $account->content);
            $finalText = "NETFLIX PREMIUM\nEmail : " . ($parts[0] ?? '-') . "\nPassword : " . ($parts[1] ?? '-');

            return response()->json([
                'success' => true,
                'data' => $finalText,
                'type' => 'netflix'
            ]);
        }

        // 4. LOGIKA SEKALI PAKAI (Spotify, Viu, CapCut, AlightMotion)
        // Langsung diambil dan dihapus setelah dipakai
        $account = Account::where('type', $type)->first();

        if (!$account) {
            return response()->json([
                'success' => false,
                'message' => 'Stok ' . strtoupper($type) . ' Habis!'
            ]);
        }

        $content = $account->content;

        // Format output
        if (str_contains($content, ':')) {
            $parts = explode(':', $content);
            $finalText = strtoupper($type) . " PREMIUM\nEmail : " . ($parts[0] ?? '-') . "\nPassword : " . ($parts[1] ?? '-');
        } else {
            $finalText = $content;
        }

        // LANGSUNG HAPUS SETELAH DIAMBIL
        $account->delete();

        return response()->json([
            'success' => true,
            'data' => $finalText,
            'type' => $type
        ]);
    }

    public function getCounts()
    {
        return response()->json($this->getCurrentCounts());
    }

    private function getCurrentCounts()
    {
        return [
            'canva' => Account::where('type', 'canva')->count(),
            'netflix' => Account::where('type', 'netflix')->where('is_expired', false)->count(),
            'primevideo' => Account::where('type', 'primevideo')->where('is_expired', false)->count(),
            'spotify' => Account::where('type', 'spotify')->count(),
            'viu' => Account::where('type', 'viu')->count(),
            'capcut' => Account::where('type', 'capcut')->count(),
            'alightmotion' => Account::where('type', 'alightmotion')->count(),
        ];
    }

    public function getStockList(Request $request)
    {
        $type = $request->type;

        return Account::where('type', $type)
            ->select('id', 'content', 'usage_count', 'is_expired')
            ->orderBy('is_expired', 'asc')
            ->orderBy('usage_count', 'asc')
            ->get()
            ->map(function($acc) use ($type) {
                // Untuk Canva, tampilkan content langsung tanpa masking
                if ($type === 'canva') {
                    $acc->display_email = $acc->content;
                } else {
                    $parts = explode(':', $acc->content);
                    $email = $parts[0];
                    $atPos = strpos($email, '@');

                    // Masking email
                    $acc->display_email = ($atPos !== false)
                        ? substr($email, 0, 1) . "******" . substr($email, $atPos - 1)
                        : substr($email, 0, 2) . "******";
                }

                return $acc;
            });
    }

    public function store(Request $request)
    {
        $akunArray = explode("\n", str_replace("\r", "", $request->list_akun));

        foreach ($akunArray as $item) {
            if (!empty(trim($item))) {
                Account::create([
                    'type' => $request->type,
                    'content' => trim($item),
                    'usage_count' => 0,
                    'is_expired' => false
                ]);
            }
        }

        return response()->json(['success' => true]);
    }

    public function destroy($id)
    {
        Account::destroy($id);
        return response()->json(['success' => true]);
    }
}
