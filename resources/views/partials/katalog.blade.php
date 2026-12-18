<div class="inline-form cari-produk">
    <input type="search" id="cariProduk" placeholder="Cari produk atau jenis (contoh: brownies)" autocomplete="off" aria-label="Cari produk">
    <span class="muted" id="infoCari"></span>
</div>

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
                        <tr data-cari="{{ mb_strtolower($it->{'Produk'} . ' ' . $it->{'Jenis'}) }}">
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
                    <tr id="barisKosongCari" style="display: none"><td class="empty" colspan="6">Produk tidak ditemukan.</td></tr>
                </tbody>
            </table>
        </div>
    </div>
    <div class="form-actions">
        <button type="submit" class="btn">{{ $submit }}</button>
    </div>
</form>

<script>
    (function () {
        var kotak  = document.getElementById('cariProduk');
        var baris  = document.querySelectorAll('tr[data-cari]');
        var kosong = document.getElementById('barisKosongCari');
        var info   = document.getElementById('infoCari');

        function saring() {
            // beberapa kata boleh: semua kata harus ada di nama atau jenis produk
            var kata   = kotak.value.toLowerCase().trim().split(/\s+/).filter(Boolean);
            var tampil = 0;

            baris.forEach(function (tr) {
                var cocok = kata.every(function (k) { return tr.dataset.cari.indexOf(k) !== -1; });
                tr.style.display = cocok ? '' : 'none';
                if (cocok) tampil++;
            });

            kosong.style.display = (baris.length > 0 && tampil === 0) ? '' : 'none';
            info.textContent = kata.length ? tampil + ' dari ' + baris.length + ' produk' : baris.length + ' produk';
        }

        kotak.addEventListener('input', saring);
        saring();
    })();
</script>
