<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();
        $totalTasks = $user->tasks()->count();
        $completedTasks = $user->tasks()->where('status', 'Completed')->count();
        $pendingTasks = $user->tasks()->where('status', 'Pending')->count();

        return view('dashboard', compact('totalTasks', 'completedTasks', 'pendingTasks'));
    }
}
