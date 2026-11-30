<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AppController extends Controller
{
    public function dashboard()
    {
        $todayStart = Carbon::today()->startOfDay();
        $todayEnd   = Carbon::today()->endOfDay();
        $allUsers   = DB::table('users')->where('user_type', 'user')->get();

        // Subquery: excludes subscriptions paid via SabPaisa
        $excludeSabpaisa = function ($query) {
            $query->select(DB::raw(1))
                ->from('subscriptions_transactions')
                ->whereColumn('subscriptions_transactions.subscriptions_id', 'subscriptions.id')
                ->where('payment_type', 'sabpaisa');
        };

        $cards = [
            [
                'title' => 'Total Users',
                'count' => $allUsers->count(),
                'color' => '#28a745',
            ],
            [
                'title' => 'Total Subscribers',
                'count' => DB::table('subscriptions')
                    ->where('status', 'active')
                    // ->whereNotExists($excludeSabpaisa)
                    ->distinct()
                    ->count('user_id'),
                'color' => '#0d6efd',
            ],
            [
                'title' => 'Today Total Users',
                'count' => DB::table('users')
                    ->whereBetween('created_at', [$todayStart, $todayEnd])
                    ->count(),
                'color' => '#ffc107',
            ],
            [
                'title' => 'Today Total Subscriptions',
                'count' => DB::table('subscriptions')
                    ->where('status', 'active')
                    ->whereBetween('start_date', [$todayStart, $todayEnd])
                    // ->whereNotExists($excludeSabpaisa)
                    ->count(),
                'color' => '#dc3545',
            ],
        ];

        // ---------- LAST 5 DAYS ----------
        $dates = collect(range(4, 0))
            ->map(fn($i) => Carbon::now()->subDays($i)->format('Y-m-d'));

        $usersPerDay = DB::table('users')
            ->selectRaw('DATE(created_at) as d, COUNT(*) as t')
            ->whereBetween('created_at', [
                Carbon::now()->subDays(4)->startOfDay(),
                Carbon::now()->endOfDay(),
            ])
            ->groupBy('d')
            ->orderBy('d', 'desc')
            ->pluck('t', 'd')
            ->toArray();

        $subsPerDay = DB::table('subscriptions')
            ->selectRaw('DATE(start_date) as d, COUNT(*) as t')
            ->where('status', 'active')
            // ->whereNotExists($excludeSabpaisa)
            ->whereBetween('start_date', [
                Carbon::now()->subDays(4)->startOfDay(),
                Carbon::now()->endOfDay(),
            ])
            ->groupBy('d')
            ->orderBy('d', 'desc')
            ->pluck('t', 'd')
            ->toArray();

        $dailyStats = $dates->map(function ($d) use ($usersPerDay, $subsPerDay) {
            return [
                'raw_date'      => $d,
                'date'          => Carbon::parse($d)->format('d M Y'),
                'users'         => $usersPerDay[$d] ?? 0,
                'subscriptions' => $subsPerDay[$d] ?? 0,
            ];
        })
            ->sortByDesc('raw_date')
            ->values()
            ->map(function ($item) {
                unset($item['raw_date']);
                return $item;
            });

        return view('dashboard', compact('cards', 'dailyStats'));
    }
}
