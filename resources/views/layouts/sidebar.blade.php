<aside class="w-64 bg-white min-h-screen border-r p-4">
    <ul class="space-y-2">

        <li>
            <a href="{{ route('dashboard') }}" class="block hover:text-indigo-600">
                Dashboard
            </a>
        </li>

        @if(auth()->user()->role === 'admin')
            <li>
                <a href="{{ route('films.index') }}">
                    Kelola Film
                </a>
            </li>
        @endif

        <li>
            <a href="{{ route('payments.index') }}">
                Verifikasi Pembayaran
            </a>
        </li>

    </ul>
</aside>
