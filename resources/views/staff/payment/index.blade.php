<x-app-layout>
    <h1 class="text-xl font-bold mb-4">Verifikasi Pembayaran</h1>

    <table class="w-full bg-white shadow rounded">
        <tr class="border-b">
            <th class="p-2">Booking</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        @foreach($payments as $payment)
        <tr>
            <td class="p-2">#{{ $payment->booking_id }}</td>
            <td>{{ $payment->status }}</td>
            <td>
                <form method="POST" action="{{ route('admin.payments.approve', $payment->id) }}">
                    @csrf
                    <button class="text-green-600">Approve</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</x-app-layout>
