@extends('layouts.master')
@section('title', 'Event List Page')

@section('content')
    @include('layouts.navbar')
    <div class="container">
        <div class="card mt-4">
            <div class="card-body">
                <h3>Event List</h3>
                <hr>
                <div class="d-flex justify-content-end">
                    <a href="{{route('events.create')}}" class="btn btn-primary mb-2">Add Events</a>
                </div>
                @if (session('error_message'))
                    <div class="alert alert-danger">
                        {{session('error_message')}}
                    </div>
                @endif

                @if (session('success_message'))
                    <div class="alert alert-success">
                        {{session('success_message')}}
                    </div>
                @endif
                <table class="table table-stripped">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Event Name</th>
                            <th>Venue</th>
                            <th>Date</th>
                            <th>Remaining Tickets</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- 4. sistem menampilkan daftar semua event --}}
                            @php
                                $i = 1;
                            @endphp
                        @foreach ($events as $event)
                            <tr>
                                <td>@php
                                    echo $i++
                                @endphp</td>
                                <td>{{ $event->event_name }}</td>
                                <td>{{ $event->event_location }}</td>
                                <td>{{ $event->event_date }}</td>
                                <td>{{ $event->total_ticket }}</td>
                                <td class="d-flex gap-1">
                                    <a href="{{ route('events.detail', $event->id) }}" class="btn btn-sm btn-outline-info">Detail</a>
                                    <a href="{{ route('events.edit', $event->id) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                                    <form action="{{ route('events.delete', $event->id) }}" method="POST" style="margin: 0;">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete the event?')">Delete</button>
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