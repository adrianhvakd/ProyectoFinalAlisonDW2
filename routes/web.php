<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;

// Incluir rutas de autenticación
require __DIR__.'/auth.php';

// Landing page (pública)
Route::get('/', [LandingController::class, 'index'])->name('home');

// Rutas autenticadas
Route::middleware('auth')->group(function () {
    // Dashboard usuario
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Documentos
        Route::get('/documents', [DocumentController::class, 'catalog'])->name('documents.catalog');
        // Alias público para evitar conflicto con la carpeta `public/documents`
        Route::get('/catalog', [DocumentController::class, 'catalog'])->name('documents.catalog.alias');
    Route::get('/documents/{document}', [DocumentController::class, 'show'])->name('documents.show');
    Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
    Route::get('/documents/{document}/purchase', [DocumentController::class, 'purchase'])->name('documents.purchase');
    Route::get('/my-documents', [DocumentController::class, 'myDocuments'])->name('documents.my');

    // Pagos
    Route::get('/payment/{document}', [PaymentController::class, 'showPaymentForm'])->name('payments.form');
    Route::get('/payment-history', [PaymentController::class, 'history'])->name('payments.history');

    // Recibos
    Route::post('/purchase/{purchase}/receipt', [ReceiptController::class, 'store'])->name('receipt.store');

    // Perfil
    Route::get('/profile', function () {
        return view('profile.show');
    })->name('profile.show');
});

// Verificación de compra (pública - sin autenticación)
Route::get('/purchase/{purchase}/verify', [ReceiptController::class, 'verify'])->name('purchase.verify');

// Rutas de administración
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/audit', [AdminDashboardController::class, 'audit'])->name('audit');
    
    // Gestión de usuarios (via Livewire)
    Route::get('/users', function () {
        return view('admin.users');
    })->name('users');

    // Verificación de pagos (via Livewire)
    Route::get('/payments', function () {
        return view('admin.payments');
    })->name('payments');

    // Gestión de accesos (via Livewire)
    Route::get('/accesses', function () {
        return view('admin.accesses');
    })->name('accesses');

    // Gestión de documentos (via Livewire)
    Route::get('/documents', function () {
        return view('admin.documents');
    })->name('documents');

    // Gestión de compras (via Livewire)
    Route::get('/purchases', function () {
        return view('admin.purchases');
    })->name('purchases');
});

// Ruta de desarrollo: enviar correo de prueba al admin (solo en local)
if (app()->environment('local')) {
    Route::get('/_dev/send-test-mail', function () {
        $p = \App\Models\Payment::with('purchase.user','purchase.document')->latest()->first();
        if (! $p) {
            return response('No payments found', 200);
        }

        try {
            \Illuminate\Support\Facades\Mail::to(env('ADMIN_EMAIL'))->send(new \App\Mail\PaymentReceived($p->purchase, $p));
            return response('Mail sent to ' . env('ADMIN_EMAIL'), 200);
        } catch (\Exception $e) {
            \Log::error('Send test mail error: ' . $e->getMessage());
            return response('Error sending mail: ' . $e->getMessage(), 500);
        }
    });
}
