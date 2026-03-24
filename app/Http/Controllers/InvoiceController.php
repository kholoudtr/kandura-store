<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InvoiceController extends Controller
{
    public function myInvoices(Request $request)
    {
        $userId = $request->user()->id;
        $invoices = Invoice::whereHas('order' ,function($q) use($userId){
            $q->where('user_id', $userId);
        })->with(['order:id,status,total_price'])->orderByDesc('id')->get();
        return response()->json([
            'success' => true,
            'data' => $invoices
        ]);
    }

 public function download(Invoice $invoice, Request $request)
{
    abort_if(!$request->user(), 401, 'Unauthorized');

    $filePath = $invoice->pdf_url;

    abort_if(!$filePath || !Storage::exists($filePath), 404, 'File not found.');

    return Storage::download(
        $filePath,
        'invoice-' . $invoice->invoice_number . '.pdf'
    );
}


}
