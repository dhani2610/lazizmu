<div>
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border">
            <thead>
                <tr>
                    <th class="px-4 py-2 border">Donasi</th>
                    <th class="px-4 py-2 border">Transfer</th>
                    <th class="px-4 py-2 border">Tgl</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($histories as $history)
                    <tr>
                        <td class="px-4 py-2 border">{{ $history->transaksi->donasi->nama }}</td>
                        <td class="px-4 py-2 border">Rp.
                            {{ number_format($history->transaksi->jumlah_transfer, 0, ',', '.') }}</td>
                        <td class="px-4 py-2 border">{{ $history->transaksi->created_at->format('d-m-Y H:i') }}</td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-2 text-center border">No history found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
