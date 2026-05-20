@extends('layouts.master')
@section('title', 'Create Transaction Page')

@section('content')
    @include('layouts.navbar')
    <div class="container">
        <div class="card mt-4">
            <div class="card-body">
                <h3>Add Transaction</h3>
                <hr>
                @if (session('error_message'))
                    <div class="alert alert-warning">
                        {{session('error_message')}}
                    </div>
                @endif
                <form action="{{ route("transactions.insert", $event->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="event_name" class="form-label">Event Name</label>
                        <input value="{{ $event->event_name }}" type="text" class="form-control" id="name" name="name" disabled>
                    </div>
                    <div class="mb-3">
                        <label for="customer_name" class="form-label">Customer Name</label>
                        <input value="" placeholder="Contoh: Budi" type="text" class="form-control" id="customer_name" name="customer_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="payment_id" class="form-label">Payment Method</label>
                        <select class="form-control" name="method_id" id="payment_id" required>
                            <option value="" selected disabled>-- Select Payment Method --</option>
                            @foreach ($payment_methods as $method)
                                <option value="{{$method->id}}">{{$method->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="ticket_qty" class="form-label">Ticket Quantity</label>
                        <input value="1" type="number" class="form-control" id="ticket_qty" name="ticket_quantity" min="1" required>
                    </div>
                    <button type="submit" class="btn btn-primary me-2">Add Transaction</button>
                    <a href="" class="btn btn-outline-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
@endsection