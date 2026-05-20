<div class="navbar navbar-expand-lg bg-dark navbar-dark shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{route('home')}}">Event Ticketing System</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"  aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a href="{{route('home')}}" class="nav-link">Home</a></li>
                <li class="nav-item"><a href="{{route('events.index')}}" class="nav-link">Event List</a></li>
                <li class="nav-item"><a href="{{route('transactions.index')}}" class="nav-link">Transactions</a></li>
            </ul>

            <div class="d-flex align-items-center gap-3">
                <span class="text-light small">Hello, Admin!</span>
                <a href="{{route('auth.login')}}" class="btn btn-outline-light btn-sm" onclick="return confirm('Are you sure you want to logout?')">Logout</a>
            </div>
        </div>
    </div>
</div>