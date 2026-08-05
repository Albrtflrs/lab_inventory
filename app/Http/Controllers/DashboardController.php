<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        // ─── Basic stats ──────────────────────────────────────────
        $totalItems = Item::count();
        $lowStockCount = Item::whereColumn('quantity', '<=', 'low_stock_threshold')->count();
        $totalBorrowsToday = Transaction::whereDate('created_at', today())->count();

        // ─── Recent transactions ──────────────────────────────────
        $recentTransactions = Transaction::with(['user', 'item'])
            ->latest()
            ->limit(5)
            ->get();

        // ─── Low stock items ──────────────────────────────────────
        $lowStockItems = Item::with('category')
            ->whereColumn('quantity', '<=', 'low_stock_threshold')
            ->orderBy('quantity')
            ->get();

        // ─── In-stock items (top 10) ─────────────────────────────
        $inStockItems = Item::with('category')
            ->whereColumn('quantity', '>', 'low_stock_threshold')
            ->orderBy('name')
            ->limit(10)
            ->get();

        // ─── 🏆 Top borrowers this month ─────────────────────────
        $topBorrowers = Transaction::where('type', 'borrow')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->selectRaw('user_id, count(*) as borrow_count, sum(quantity) as total_items')
            ->with('user')
            ->groupBy('user_id')
            ->orderBy('borrow_count', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($record) {
                return [
                    'user' => $record->user,
                    'borrow_count' => $record->borrow_count,
                    'total_items' => $record->total_items,
                ];
            });

        // ─── 📦 Most borrowed items this month ───────────────────
        $mostBorrowedItems = Transaction::where('type', 'borrow')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->selectRaw('item_id, count(*) as borrow_count, sum(quantity) as total_quantity')
            ->with('item')
            ->groupBy('item_id')
            ->orderBy('borrow_count', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($record) {
                return [
                    'item' => $record->item,
                    'borrow_count' => $record->borrow_count,
                    'total_quantity' => $record->total_quantity,
                ];
            });

        // ─── 📊 Borrow vs Return stats ────────────────────────────
        $borrowCountThisMonth = Transaction::where('type', 'borrow')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $returnCountThisMonth = Transaction::where('type', 'return')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // ─── ⏳ Pending approvals ──────────────────────────────────
        $pendingBorrows = Transaction::where('type', 'borrow')
            ->where('status', 'pending')
            ->count();

        $pendingReturns = Transaction::where('type', 'return')
            ->where('status', 'pending')
            ->count();

        // ─── 📈 Daily activity (borrows per day this week) ──────
        $dailyStats = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $dailyStats[] = [
                'date' => $date->toDateString(),
                'label' => $date->format('D'),
                'borrows' => Transaction::where('type', 'borrow')
                    ->whereDate('created_at', $date)
                    ->count(),
                'returns' => Transaction::where('type', 'return')
                    ->whereDate('created_at', $date)
                    ->count(),
            ];
        }

        return Inertia::render('Dashboard', [
            // ─── Basic stats ───
            'totalItems' => $totalItems,
            'lowStockCount' => $lowStockCount,
            'totalBorrowsToday' => $totalBorrowsToday,
            'recentTransactions' => $recentTransactions,
            'lowStockItems' => $lowStockItems,
            'inStockItems' => $inStockItems,

            // ─── Advanced analytics ───
            'topBorrowers' => $topBorrowers,
            'mostBorrowedItems' => $mostBorrowedItems,
            'borrowCountThisMonth' => $borrowCountThisMonth,
            'returnCountThisMonth' => $returnCountThisMonth,
            'pendingBorrows' => $pendingBorrows,
            'pendingReturns' => $pendingReturns,
            'dailyStats' => $dailyStats,
        ]);
    }
}