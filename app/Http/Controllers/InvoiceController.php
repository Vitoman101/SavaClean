<?php

namespace App\Http\Controllers;

use App\Models\MonthlyInvoice;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class InvoiceController extends Controller
{
    public function view(MonthlyInvoice $invoice): Response
    {
        $invoice->load(['cleaner', 'lineItems.booking']);
        $invoice->markAsViewed();

        return response()->view('invoice.view', compact('invoice'));
    }
}
