<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\PubgMatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $errorMessage = '';
        
        // --- Match Status Filter Logic ---
        $allowed_status_filters = ['upcoming', 'finished'];
        $current_status_filter = strtolower($request->query('status', 'upcoming'));

        if (!in_array($current_status_filter, $allowed_status_filters)) {
            $current_status_filter = 'upcoming';
        }

        try {
            // 1. Live Match Info (Eloquent)
            $live_match_info = PubgMatch::with('league')
                ->where('status', 'live')
                ->orderByDesc('match_time')
                ->first();

            // 2. Match List (Eloquent)
            $orderDirection = ($current_status_filter === 'upcoming' ? 'ASC' : 'DESC');
            $match_list = PubgMatch::with('league')
                ->withCount('registrations')
                ->where('status', $current_status_filter)
                ->orderBy('match_time', $orderDirection)
                ->get();

            // 3. Banners (Eloquent)
            $banners = Banner::where('banner_active', 1)
                ->whereNotNull('img')
                ->get();

        } catch (\Illuminate\Database\QueryException $e) {
            $errorMessage = "Database Error: " . $e->getMessage();
            // Log::error($e); // အမှန်တကယ်သုံးရင် Log file မှာ မှတ်ထားသင့်
        }

        // User data ကို Auth ကနေ ယူပါ (Breeze ကြောင့်)
        $user = Auth::user();

        // Data တွေကို View ဆီ ပို့ပါ
        return view('dashboard', [
            'banners' => $banners,
            'live_match_info' => $live_match_info,
            'match_list' => $match_list,
            'errorMessage' => $errorMessage,
            'current_status_filter' => $current_status_filter,
            'user_currency' => $user->wallet_balance ?? 0, // $_SESSION အစား
        ]);
    }
}