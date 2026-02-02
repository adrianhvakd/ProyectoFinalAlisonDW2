<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Mostrar dashboard del usuario
     */
    public function index(): View
    {
        $user = auth()->user();
        
        $stats = [
            'total_documents' => $user->purchases()
                ->where('status', 'approved')
                ->count(),
            'pending_payments' => $user->purchases()
                ->where('status', 'pending')
                ->count(),
            'total_spent' => $user->purchases()
                ->where('status', 'approved')
                ->sum('price'),
        ];

        return view('dashboard.index', compact('stats', 'user'));
    }
}
