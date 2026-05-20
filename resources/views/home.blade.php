@extends('layouts.master')
@section('title', 'Home Page')

@section('content')
    @include('layouts.navbar')
    <div class="container py-3">
        <div class="card mb-3">
            <div class="card-body">
                <h3 class="h5 mb-3">Upcoming Events</h3>
                <div class="d-flex flex-wrap gap-2 col">
                    @foreach ($events as $event)
                        <div class="col-auto">
                            <div class="col">
                                <img src="https://placehold.co/300x200" class="img-fluid rounded-start w-100"
                                    alt="Event Image">
                            </div>

                            <div class="col">
                                <div class="card-body">
                                    <h4 class="card-title h5 mb-3">{{ $event->event_name }}</h4>
                                    <p class="card-text mb-1"><strong>Date:</strong> {{ $event->event_date }}</p>
                                    <p class="card-text mb-1"><strong>Venue:</strong> {{ $event->event_location }}</p>
                                    <p class="card-text mb-0"><strong>Tickets Remaining:</strong>
                                        {{ $event->total_ticket }}
                                        Tickets</p>

                                    <form action="{{ route('transactions.create', $event->id) }}" method="GET">
                                        @csrf
                                        <button class="btn btn-primary mt-2">Add Ticket Transaction</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    
                </div>
            </div>
        </div>
    </div>
@endsection
