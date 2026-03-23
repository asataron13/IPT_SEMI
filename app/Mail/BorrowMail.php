<?php

namespace App\Mail;

use App\Models\Borrow;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Contracts\Queue\ShouldQueue;

class BorrowMail extends Mailable implements ShouldQueue
{
    use Queueable;

    public $borrow;

    public function __construct($borrow)
    {
        $this->borrow = $borrow;
    }

    public function build()
    {
        return $this->subject('Borrow Confirmation')
                    ->view('emails.borrow');
    }
}
