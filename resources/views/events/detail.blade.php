@extends('layouts.master')
@section('title', 'Login Page')

@section('content')
    @include('layouts.navbar')

    <div class="container">
        <div class="card mt-4">
            <div class="card-body">
                <div class="text-center mb-3">
                    <img src="https://placehold.co/400x200.png?text=Event+Image" alt="Event Image" class="img-fluid rounded">
                </div>
                <h3>{{$event->event_name}}</h3>
                <hr>
                <h2 class="h5">{{ \Carbon\Carbon::parse($event->event_date)->format('d F Y') }}</h2>
                <h2 class="h5">{{$event->event_location}}</h2>
                <h2 class="h5">{{$event->getRemainingTicket()}} / {{$event->total_ticket}}</h2>
            </div>
        </div>
        <div class="card mt-4">
            <div class="card-body">
                <h2 class="h5">Ticket Transaction History</h2>
                <hr>
                <table class="table table-stripped">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Date</th>
                            <th>Customer Name</th>
                            <th>Tickets</th>
                            <th>Payment Method</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($event->transactions as $transaction)
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{ \Carbon\Carbon::parse($transaction->created_at)->format('d F Y') }}</td>
                                <td>{{$transaction->customer_name}}</td>
                                <td>{{$transaction->ticket_quantity}}</td>
                                <td>{{$transaction->payment_method->name}}</td>
                                <td>
                                    <form action="" method="POST">
                                        @csrf
                                        @method("DELETE")
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this transaction?')">Delete</button>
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