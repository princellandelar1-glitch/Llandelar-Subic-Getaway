@guest
    <li><a class="header-auth-link" href="{{ route('login') }}">Log In</a></li>
    <li><a class="header-auth-link" href="{{ route('register') }}">Register</a></li>
@endguest

@auth
    <li><span class="header-user-name">{{ auth()->user()->name }}</span></li>
    @if(auth()->user()->is_admin)
        <li><a href="{{ route('admin.hotels.index') }}">Admin</a></li>
    @endif
    <li>
        <form action="{{ route('logout') }}" method="post" class="header-auth-form">
            @csrf
            <button type="submit">Log Out</button>
        </form>
    </li>
@endauth
