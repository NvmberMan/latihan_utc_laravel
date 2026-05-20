@extends('layouts.master')
@section('title', 'Update Event Page')

@section('content')
    @include('layouts.navbar')

    <div class="container">
        <div class="card mt-4">
            <div class="card-body">
                <h3>Update Event Data</h3>
                <hr>
                @if (session('error_message'))
                    <div class="alert alert-warning">
                        {{session('error_message')}}
                    </div>
                @endif
                <form action="{{ route('events.update', $event->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Event Name</label>
                        <input value="{{old('name', $event->event_name)}}" type="text" class="form-control" id="name" name="event_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="date" class="form-label">Event Date</label>
                        <input value="{{old('date', $event->event_date)}}" type="date" class="form-control" id="date" name="event_date" required>
                    </div>
                    <div class="mb-3">
                        <label for="location" class="form-label">Event Location</label>
                        <input value="{{old('location', $event->event_location)}}" type="text" class="form-control" id="location" name="event_location" required>
                    </div>
                    <div class="mb-3">
                        <label for="capacity" class="form-label">Ticket Capacity</label>
                        <input value="{{old('capacity', $event->total_ticket)}}" type="number" class="form-control" id="capacity" name="total_ticket" min="1" required>
                    </div>
                    <button type="submit" class="btn btn-primary me-2">Update Event</button>
                    <a href="{{route('events.index')}}" class="btn btn-outline-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
@endsection