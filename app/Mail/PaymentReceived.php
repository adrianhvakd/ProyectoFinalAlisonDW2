<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PaymentReceived extends Mailable
{
    use Queueable, SerializesModels;

    public $purchase;
    public $payment;

    /**
     * Create a new message instance.
     */
    public function __construct($purchase, $payment)
    {
        $this->purchase = $purchase;
        $this->payment = $payment;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Nuevo comprobante de pago recibido')
                    ->view('emails.payment_received')
                    ->with([
                        'purchase' => $this->purchase,
                        'payment' => $this->payment,
                    ]);
    }
}
