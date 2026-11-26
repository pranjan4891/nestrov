

<!-- Header -->
<nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                    <i class="fa-solid fa-bars"></i>
                </a>
            </li>
            <li class="nav-item d-none d-md-block">
                <a href="{{ route('admin.dashboard') }}" class="nav-link">Home</a>
            </li>
            <li class="nav-item d-none d-md-block">
                <a href="" class="nav-link">Contact</a>
            </li>
        </ul>

        <ul class="navbar-nav ms-auto">
            <!-- User Dropdown -->
            <li class="nav-item dropdown user-menu">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                    <img src="{{ asset('public/dist/assets/img/user2-160x160.jpg') }}" class="user-image rounded-circle shadow" alt="User Image">
                    <span class="d-none d-md-inline">{{ Auth::user()->name ?? 'Admin' }}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                    <li class="user-header text-bg-primary">
                        <img src="{{ asset('public/dist/assets/img/user2-160x160.jpg') }}" class="rounded-circle shadow" alt="User Image">
                      @php
    $user = Auth::user();
@endphp

<p>
    {{ $user->name ?? 'Admin' }} - Web Developer
    @if($user)
        <small>Member since {{ $user->created_at->format('M. Y') }}</small>
    @else
        <small>Member since —</small>
    @endif
</p>

                    </li>
                    <li class="user-footer">
                        <a href="{{ route('admin.profile') }}" class="btn btn-default btn-flat">Profile</a>
                       <form action="{{ route('admin.logout') }}" method="POST">
    @csrf
    <button type="submit" class="dropdown-item">Sign Out</button>
</form>


                    </li>
                </ul>
            </li>
        </ul>
    </div>
</nav>
