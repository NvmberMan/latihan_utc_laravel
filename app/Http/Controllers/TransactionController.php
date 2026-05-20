<?php

namespace App\Http\Controllers;

use App\Models\Events;
use App\Models\PaymentMethods;
use App\Models\Transactions;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transactions::with(['event', 'payment_method'])->get();

        return view('transactions.index', compact('transactions'));
    }

    public function create($id)
    {
        $event = Events::where('id', $id)->first();
        $payment_methods = PaymentMethods::get();

        return view('transactions.create', compact('event', 'payment_methods'));
    }

    public function insert(Request $request)
    {
        $new_transaction = new Transactions;

        $new_transaction->event_id = $request->id;
        $new_transaction->payment_method_id = $request->method_id;
        $new_transaction->customer_name = $request->customer_name;
        $new_transaction->ticket_quantity = $request->ticket_quantity;
        $new_transaction->save();

        if ($new_transaction) {
            return redirect()->route('transactions.index');
        }

        return back()->withInput()->with('error_message', 'Failed to create data');
    }

    public function delete($id)
    {
        $transaction = Transactions::find($id);

        if (! $transaction) {
            return redirect()->route('transactions.index')->with('error_message', 'Transaksi tidak ditemukan.');
        }

        $ammountOfTicket = $transaction->ticket_quantity;
        $curr_event = Events::find($transaction->event_id);

        $transaction->delete();

        if ($curr_event) {
            $curr_event->total_ticket = $curr_event->total_ticket + $ammountOfTicket;
            $curr_event->save();
        }

        return redirect()->route('transactions.index');
    }
}
