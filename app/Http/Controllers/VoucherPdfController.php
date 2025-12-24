<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class VoucherPdfController extends Controller
{
    public function __invoke(Voucher $voucher)
    {
        $voucher->load('booking.quotation.agent');

        $pdf = Pdf::loadView('pdf.voucher', compact('voucher'));

        return $pdf->stream('voucher-'.$voucher->id.'.pdf');
    }
}
