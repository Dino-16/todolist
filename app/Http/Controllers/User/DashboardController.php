<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
class DashboardController extends Controller
{
    public function index() {

    $user = auth()->user();

    $tasks = $user->tasks;
    $taskCount = $user->tasks()->count();
    $completedCount = $user->tasks()->where('is_complete', true)->count();
    $pendingCount = $user->tasks()->where('is_complete', false)->count();        

    $completedPerDay = $user->tasks()
        ->where('is_complete', true)
        ->whereDate('updated_at', '>=', Carbon::now()->subDays(6))
        ->select(
            DB::raw('DATE(updated_at) as date'),
            DB::raw('COUNT(*) as total')
        )
        ->groupBy('date')
        ->orderBy('date')
        ->get()
        ->keyBy('date');

    // Prepare data for chart
    $dates = collect();
    $totals = collect();

    for ($i = 6; $i >= 0; $i--) {
        $date = Carbon::now()->subDays($i)->toDateString();
        $dates->push($date);
        $totals->push($completedPerDay[$date]->total ?? 0);
    }

    return view('user.dashboard', compact(
        'tasks',
        'taskCount',
        'completedCount',
        'pendingCount',
        'dates',
        'totals'
    ));
    }
}
