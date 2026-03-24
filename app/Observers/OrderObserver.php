<?php

namespace App\Observers;

use App\Models\Order;
use App\Models\Invoice;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\PDF;
use Illuminate\Support\Facades\Storage;

class OrderObserver
{
    /**
     * Handle the Order "created" event.
     */
    public function created(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "updated" event.
     */
    public function updated(Order $order): void
    {
        if($order->isDirty('status') && $order->status == 'paid' && !$order->invoice){



           $invoice = Invoice::create([
                'invoice_number' => $this->generateInvoiceNumber(),
                'order_id' => $order->id,
                'total' => $order->total_price,
                'pdf_url' => null
            ]);

            //PDF Generate
            $pdf = PDF::loadView('invoices.pdf',[
                'invoice' => $invoice->load('order')
            ]);
            $path = 'invoices/' . $invoice->invoice_number . '.pdf';
             Storage::put($path, $pdf->output());

            $invoice->update([
            'pdf_url' => $path
            ]);
        }
    }
    public function generateInvoiceNumber() :string
    {
        return 'INV-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6));
    }

    /**
     * Handle the Order "deleted" event.
     */
    public function deleted(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "restored" event.
     */
    public function restored(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "force deleted" event.
     */
    public function forceDeleted(Order $order): void
    {
        //
    }
}
