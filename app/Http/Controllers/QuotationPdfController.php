<?php

namespace App\Http\Controllers;

use App\Models\Quotation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class QuotationPdfController extends Controller
{
    public function __invoke(Quotation $quotation)
    {
        $quotation->load(['agent.market', 'itinerary']);

        $pdf = Pdf::loadView('pdf.quotation', compact('quotation'));

        return $pdf->stream('quotation-'.$quotation->quote_number.'.pdf');
    }
}
