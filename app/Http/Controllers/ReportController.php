<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Display transaction reports.
     */
    public function index(Request $request): View
    {
        $query = Transaction::with(['user', 'transactionItems.product']);

        // Filter by date ranges
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $transactions = $query->latest()->paginate(20);

        // Calculate summary
        $summary = [
            'total_transactions' => Transaction::count(),
            'total_revenue' => Transaction::where('status', 'completed')->sum('total_amount'),
            'today_transactions' => Transaction::whereDate('created_at', today())->count(),
            'today_revenue' => Transaction::whereDate('created_at', today())
                ->where('status', 'completed')
                ->sum('total_amount'),
        ];

        return view('reports.index', compact('transactions', 'summary'));
    }
}
