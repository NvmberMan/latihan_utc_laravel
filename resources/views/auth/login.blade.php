@extends('layouts.master')
@section('title', 'Login Page')

@section('content')
    <div class="row">
        <div class="col-6 bg-secondary"></div>
        <div class="col-6 vh-100 d-flex justify-content-center align-items-center">
            <div class="card" style="width:400px">
                <div class="card-body">
                    <h2>Login</h2>
                    <form action="{{ route("auth.do.login") }}" method="POST" class="mt-4">
                        @csrf
                        <div class="mt-2">
                            <label class="form-label">Email</label>
                            <input name="email" type="email" class="form-control" required>
                        </div>
                        <div class="mt-2">
                            <label class="form-label">Password</label>
                            <input name="password" type="password" class="form-control" required>
                        </div>
                        @if (@session('eror'))
                            <div class="mt-2 alert-danger text-danger p-2">
                                {{ session('eror') }}
                            </div>
                        @endif
                        <button type="submit" class="btn btn-primary mt-3 w-100">Login</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection