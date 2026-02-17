<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\SalesReturn;

class SalesReturnInvoice extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */

    public SalesReturn $SalesReturn;

    public function __construct(SalesReturn $SalesReturn)
    {
        $this->SalesReturn = $SalesReturn;
    }

   

   public function build()
    {
        return $this->subject('Invoice #' . $this->SalesReturn->reference)
            ->view('emails.sales-return-invoice')
            ->with([
                'sale' => $this->SalesReturn,
            ]);
    }
}
