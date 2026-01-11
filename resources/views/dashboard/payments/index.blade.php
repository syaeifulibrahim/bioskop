@extends('layouts.dashboard')

@section('content')
<div class="card">
    <h2>Verifikasi Pembayaran</h2>

    <table border="1" cellpadding="8" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>No</th>
                <th>User</th>
                <th>Film</th>
                <th>Metode</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($payments as $payment)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $payment->booking->user->name }}</td>
                    <td>{{ $payment->booking->schedule->film->title ?? '-' }}</td>
                    <td>{{ strtoupper($payment->method) }}</td>
                    <td>Rp {{ number_format($payment->amount) }}</td>
                    <td>
                        <strong>{{ strtoupper($payment->status) }}</strong>
                    </td>
                    <td>
                        @if ($payment->status === 'pending')
                            <form method="POST"
                                  action="{{ route('dashboard.staff.payments.approve', $payment) }}"
                                  style="display:inline">
                                @csrf
                                <button>✔ Approve</button>
                            </form>

                            <form method="POST"
                                  action="{{ route('dashboard.staff.payments.reject', $payment) }}"
                                  style="display:inline">
                                @csrf
                                <button>✖ Reject</button>
                            </form>
                        @else
                            —
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Belum ada pembayaran</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
