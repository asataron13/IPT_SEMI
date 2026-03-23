<?php

namespace App\Http\Controllers;

use App\Models\Borrow;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\BorrowMail;
use Barryvdh\DomPDF\Facade\Pdf;

class BorrowController extends Controller
{
    public function index()
    {
        return view('borrows.index', [
            'borrows' => Borrow::with('user', 'item')->get()
        ]);
    }

    public function create()
    {
        return view('borrows.create', [
            'items' => Item::all()
        ]);
    }

    public function store(Request $request)
    {
        $borrow = Borrow::create([
            'user_id' => auth()->id(),
            'item_id' => $request->item_id,
            'quantity' => $request->quantity,
            'borrow_date' => now()
        ]);

        Mail::to(auth()->user()->email)->send(new BorrowMail($borrow));

        return redirect()->route('borrows.index');
    }

    public function edit(Borrow $borrow)
    {
        return view('borrows.edit', compact('borrow'));
    }

    public function update(Request $request, Borrow $borrow)
    {
        $borrow->update([
            'status' => $request->status,
            'return_date' => now()
        ]);

        return redirect()->route('borrows.index');
    }

    public function destroy(Borrow $borrow)
    {
        $borrow->delete();
        return back();
    }

    public function report()
{
    $borrows = Borrow::with('user','item')->get();

    $pdf = Pdf::loadView('reports.borrow', compact('borrows'));

    return $pdf->download('report.pdf');
}
}
