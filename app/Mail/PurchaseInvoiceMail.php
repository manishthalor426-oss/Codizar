<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Purchases;


class PurchaseInvoiceMail extends Mailable
{
    use Queueable, SerializesModels;

    
   public Purchases $Purchases;

    public function __construct(Purchases $Purchases)
    {
        $this->Purchases = $Purchases;
    }

   

       public function build()
    {
        return $this->subject('Invoice #' . $this->Purchases->reference)
            ->view('emails.purchase-invoice')
            ->with([
                'Purchases' => $this->Purchases,
            ]);
    }
}
