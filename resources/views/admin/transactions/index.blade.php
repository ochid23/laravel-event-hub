@extends('layouts.admin')

@section('page_title', 'Laporan Transaksi')
@section('page_subtitle', 'Pantau seluruh transaksi pemesanan tiket event')

@section('content')
<div class="space-y-8">

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 bg-slate-50 flex justify-between items-center">
            <h3 class="font-bold text-slate-800">Tabel Daftar Transaksi</h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase font-bold border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4">Order ID</th>
                        <th class="px-6 py-4">Pelanggan</th>
                        <th class="px-6 py-4">Event</th>
                        <th class="px-6 py-4">Total</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($transactions as $transaction)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 font-medium text-slate-900">{{ $transaction->order_id }}</td>
                        <td class="px-6 py-4">
                            <p class="font-bold text-slate-800">{{ $transaction->customer_name }}</p>
                            <p class="text-xs text-slate-400">{{ $transaction->customer_email }}</p>
                        </td>
                        <td class="px-6 py-4 font-medium text-indigo-600">{{ $transaction->event->title ?? 'Event Dihapus' }}</td>
                        <td class="px-6 py-4 font-bold text-slate-700">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            @if($transaction->status == 'success' || $transaction->status == 'settlement' || $transaction->status == 'capture')
                                <span class="px-2.5 py-1 bg-green-100 text-green-700 rounded-full text-xs font-bold">Sukses</span>
                            @elseif($transaction->status == 'pending')
                                <span class="px-2.5 py-1 bg-amber-100 text-amber-700 rounded-full text-xs font-bold">Pending</span>
                            @else
                                <span class="px-2.5 py-1 bg-red-100 text-red-700 rounded-full text-xs font-bold">{{ ucfirst($transaction->status) }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-slate-500">{{ $transaction->created_at ? $transaction->created_at->format('d M Y H:i') : '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-slate-400 font-medium">Belum ada transaksi yang tercatat.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="p-4 border-t border-slate-200">
            {{ $transactions->links() }}
        </div>
    </div>

</div>
@endsection
