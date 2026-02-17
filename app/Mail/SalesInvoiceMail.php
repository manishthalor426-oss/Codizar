<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Sales;
class SalesInvoiceMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */

        public Sales $sale;

    public function __construct(Sales $sale)
    {
        $this->sale = $sale;
    }

   

       public function build()
    {
        return $this->subject('Invoice #' . $this->sale->reference)
            ->view('emails.sales-invoice')
            ->with([
                'sale' => $this->sale,
            ]);
    }
}
