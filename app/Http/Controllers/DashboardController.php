<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Get statistics
        $stats = [
            'total_customers' => Customer::count(),
            'active_customers' => Customer::where('status', 'active')->count(),
            'total_users' => User::count(),
            'active_loans' => 0, // We'll implement this later
            'total_savings' => 0, // We'll implement this later
            'overdue_loans' => 0, // We'll implement this later
        ];

        return view('dashboard', compact('stats'));
    }
}