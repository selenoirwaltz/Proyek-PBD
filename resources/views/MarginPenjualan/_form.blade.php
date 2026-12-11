@php
    $d = $d ?? null;
    // data lama bisa tersimpan sebagai pecahan (0.1 = 10%), tampilkan sebagai persen utuh
    $persen = $d ? ($d->persen > 0 && $d->persen < 1 ? $d->persen * 100 : $d->persen) : '';
@endphp
<label>Persentase Margin (%)
    <input type="number" name="persen" min="0" max="100" step="any" value="{{ old('persen', $persen) }}" required>
</label>
@error('persen') <div class="field-error">{{ $message }}</div> @enderror
<p class="muted">Isi angka utuh, misalnya 10 untuk 10%. Hanya satu margin yang bisa aktif; mengaktifkan margin ini menonaktifkan yang lain.</p>

<label>Status
    <select name="status" required>
        <option value="1" @selected((string) old('status', $d->status ?? '1') === '1')>Aktif</option>
        <option value="0" @selected((string) old('status', $d->status ?? '1') === '0')>Nonaktif</option>
    </select>
</label>
@error('status') <div class="field-error">{{ $message }}</div> @enderror
