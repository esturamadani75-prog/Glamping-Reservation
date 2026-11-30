{{-- [Anggota 4] Tabel transaksi (dipakai di dashboard & halaman transaksi) --}}
<div class="overflow-x-auto">
    <table class="min-w-full divide-y divide-slate-100">
        <thead class="bg-canvas">
            <tr>
                <th class="table-th">Kode</th><th class="table-th">Tamu</th><th class="table-th">Unit</th>
                <th class="table-th">Check-in / out</th><th class="table-th">Asuransi</th><th class="table-th text-right">Total</th>
                <th class="table-th">Status</th><th class="table-th"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($bookings as $b)
                <tr class="hover:bg-canvas">
                    <td class="table-td font-mono font-semibold">{{ $b->booking_code }}</td>
                    <td class="table-td"><p class="font-medium text-merapi">{{ $b->guest_name }}</p><p class="text-xs text-slate-500">{{ $b->guest_email }}</p></td>
                    <td class="table-td">{{ $b->unit->name }} × {{ $b->unit_qty }}</td>
                    <td class="table-td">{{ tanggal($b->check_in_date) }}<br><span class="text-xs text-slate-500">→ {{ tanggal($b->check_out_date) }}</span></td>
                    <td class="table-td">{{ $b->has_insurance ? '✔' : '–' }}</td>
                    <td class="table-td text-right font-semibold">{{ rupiah($b->total_price) }}</td>
                    <td class="table-td"><x-status-badge :status="$b->status" /></td>
                    <td class="table-td text-right"><a href="{{ route('staff.transaksi.show', $b) }}" class="text-sm font-semibold text-paddy hover:underline">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="8" class="px-4 py-10 text-center text-sm text-slate-500">Tidak ada transaksi.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
