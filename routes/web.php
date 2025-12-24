<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\QuotationPdfController;
use App\Http\Controllers\VoucherPdfController;

Route::get('/', function () {
    return redirect('/admin');
});

Route::get('/quotations/{quotation}/pdf', QuotationPdfController::class)->name('quotations.pdf');
Route::get('/vouchers/{voucher}/pdf', VoucherPdfController::class)->name('vouchers.pdf');
