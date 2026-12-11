<form method="POST" action="{{ $action }}">
    @csrf
    <div class="card">
        <div class="table-scroll">
            <table class="data">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Jenis</th>
                        <th>Satuan</th>
                        <th class="right">Stok</th>
                        <th class="right">Harga</th>
                        <th class="right">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $it)
                        <tr>
                            <td>{{ $it->{'Produk'} }}</td>
                            <td>{{ $it->{'Jenis'} }}</td>
                            <td>{{ $it->{'Satuan'} }}</td>
                            <td class="right">{{ $it->{'Stok'} }}</td>
                            <td class="right">Rp {{ number_format($it->{'Harga'}, 0, ',', '.') }}</td>
                            <td class="right">
                                @if ($it->{'Stok'} > 0)
                                    <input class="qty" type="number" name="qty[{{ $it->{'No.'} }}]" min="0" max="{{ $it->{'Stok'} }}"
                                           value="{{ old('qty.' . $it->{'No.'}, 0) }}" aria-label="Jumlah {{ $it->{'Produk'} }}">
                                @else
                                    <span class="muted">Habis</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td class="empty" colspan="6">Belum ada barang.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="form-actions">
        <button type="submit" class="btn">{{ $submit }}</button>
    </div>
</form>
