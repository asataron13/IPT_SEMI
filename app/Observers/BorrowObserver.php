<?php

namespace App\Observers;

use App\Models\Borrow;

class BorrowObserver
{
    public function created(Borrow $borrow)
    {
        $borrow->item->decrement('available_stock', $borrow->quantity);
    }

    public function updated(Borrow $borrow)
    {
        if ($borrow->status == 'Returned') {
            $borrow->item->increment('available_stock', $borrow->quantity);
        }
    }
}
