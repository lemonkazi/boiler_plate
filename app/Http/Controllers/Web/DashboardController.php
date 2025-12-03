<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

/**
 * Dashboard Controller - Web
 *
 * SOLID: Single Responsibility Principle (SRP)
 * This controller is responsible only for displaying the admin dashboard.
 */
class DashboardController extends Controller
{
    /**
     * Show the admin dashboard
     */
    public function index(): View
    {
        return view('admin.dashboard');
    }
}

