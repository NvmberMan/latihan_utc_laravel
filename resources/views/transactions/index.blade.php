@extends('layouts.master')
@section('title', 'Transaction List Page')

@section('content')
    @include('layouts.navbar')
    <div class="container">
        <div class="card mt-4">
            <div class="card-body">
                <h3>All Transaction History</h3>
                <hr>
                <table class="table table-stripped">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Date</th>
                            <th>Event Name</th>
                            <th>Customer Name</th>
                            <th>Qty</th>
                            <th>Payment Method</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transactions as $t)
                            <tr>
                                <td>1</td>
                                <td>{{$t->event->event_date}}</td>
                                <td>{{$t->event->event_name}}</td>
                                <td>{{$t->customer_name}}</td>
                                <td>{{$t->ticket_quantity}} tickets</td>
                                <td>{{$t->payment_method->name}}</td>
                                <td class="d-flex gap-1">
                                    <form action="{{ route('transactions.delete', $t->id) }}" method="POST" style="margin: 0;">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Are you sure you want to delete the transaction?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
