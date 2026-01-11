<nav class="bg-white border-b">
    <div class="max-w-7xl mx-auto px-4 flex justify-between h-16 items-center">

        <!-- Logo -->
        <a href="{{ route('films.index') }}" class="font-bold text-lg">
            BIOSKOP
        </a>

        <!-- Menu -->
        <div class="flex items-center space-x-4">
            @guest
                <a href="{{ route('login') }}">Login</a>
            @endguest

            @auth
                @if(auth()->user()->role === 'user')
                    <a href="{{ route('booking.history') }}">History</a>
                @endif

                <span class="font-medium">{{ auth()->user()->name }}</span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            @endauth
        </div>
    </div>
</nav>
