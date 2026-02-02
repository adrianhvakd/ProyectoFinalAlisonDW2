<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Document;
use App\Models\Payment;
use App\Models\Purchase;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Mostrar dashboard del administrador
     */
    public function index(): View
    {
        $stats = [
            'total_users' => User::where('role', User::ROLE_USER)->count(),
            'active_users' => User::where('role', User::ROLE_USER)
                ->where('is_active', true)->count(),
            'total_documents' => Document::count(),
            'total_sales' => Purchase::where('status', Purchase::STATUS_APPROVED)->sum('price'),
            'pending_payments' => Payment::where('status', Payment::STATUS_PENDING)->count(),
            'verified_payments' => Payment::where('status', Payment::STATUS_VERIFIED)->count(),
            'total_accesses' => \App\Models\DocumentAccess::where('is_active', true)
                ->count(),
        ];

        $recent_payments = Payment::with(['purchase.user', 'purchase.document'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $recent_registrations = User::where('role', User::ROLE_USER)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent_payments', 'recent_registrations'));
    }

    /**
     * Ver auditoría completa
     */
    public function audit(): View
    {
        $logs = AuditLog::with(['user', 'admin'])
            ->orderBy('created_at', 'desc')
            ->paginate();

        return view('admin.audit', compact('logs'));
    }
}
