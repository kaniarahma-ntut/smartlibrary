@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <h1 class="text-3xl font-bold text-gray-800">Dashboard Admin</h1>

    <!-- Charts row -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Trend peminjaman -->
        <div class="bg-white p-4 rounded shadow">
            <h2 class="text-xl font-semibold mb-4">Tren Peminjaman (Bulan ini)</h2>
            <canvas id="trendChart" width="400" height="200"></canvas>
        </div>
        <!-- Status ketersediaan pie -->
        <div class="bg-white p-4 rounded shadow">
            <h2 class="text-xl font-semibold mb-4">Status Ketersediaan</h2>
            <canvas id="availabilityChart" width="400" height="200"></canvas>
        </div>
    </div>

    <!-- Active members stats -->
    <div class="bg-white p-4 rounded shadow">
        <h2 class="text-xl font-semibold mb-4">Statistik Anggota Aktif</h2>
        <div class="flex justify-around">
            <div class="text-center">
                <p class="text-3xl font-bold text-blue-600">{{ $newMembers }}</p>
                <p>Anggota Baru Bulan Ini</p>
            </div>
            <div class="text-center">
                <p class="text-3xl font-bold text-green-600">{{ $activeMembers }}</p>
                <p>Anggota Aktif Meminjam</p>
            </div>
        </div>
    </div>

    <!-- Late returns & fines list -->
    <div class="bg-white p-4 rounded shadow">
        <h2 class="text-xl font-semibold mb-4">Laporan Keterlambatan & Denda</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="py-2 px-4 border">Anggota</th>
                        <th class="py-2 px-4 border">Buku</th>
                        <th class="py-2 px-4 border">Tenggat</th>
                        <th class="py-2 px-4 border">Denda</th>
                        <th class="py-2 px-4 border">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lateReturns as $loan)
                        <tr>
                            <td class="py-2 px-4 border">{{ $loan->user->nama_lengkap }}</td>
                            <td class="py-2 px-4 border">{{ $loan->bookItem->book->judul }}</td>
                            <td class="py-2 px-4 border">{{ $loan->due_at->format('d/m/Y') }}</td>
                            <td class="py-2 px-4 border">Rp {{ number_format($loan->denda?->jumlah_denda ?? 0, 0, ',', '.') }}</td>
                            <td class="py-2 px-4 border">
                                @if($loan->denda && $loan->denda->status_pembayaran == 'belum')
                                    <span class="text-red-600">Belum dibayar</span>
                                @else
                                    <span class="text-green-600">Lunas</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-4">Tidak ada keterlambatan</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Trend chart
        const trendCtx = document.getElementById('trendChart').getContext('2d');
        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($trendPeminjaman->pluck('month')) !!},
                datasets: [{
                    label: 'Jumlah Peminjaman',
                    data: {!! json_encode($trendPeminjaman->pluck('total')) !!},
                    borderColor: 'rgb(59, 130, 246)',
                    tension: 0.1
                }]
            }
        });

        // Availability pie chart
        const availCtx = document.getElementById('availabilityChart').getContext('2d');
        new Chart(availCtx, {
            type: 'pie',
            data: {
                labels: ['Tersedia', 'Dipinjam'],
                datasets: [{
                    data: [{{ $available }}, {{ $borrowed }}],
                    backgroundColor: ['#10B981', '#F59E0B']
                }]
            }
        });
    });
</script>
@endpush
@endsection
