@php $d = $d ?? null; @endphp
<label>Nama Vendor
    <input type="text" name="nama_vendor" maxlength="100" value="{{ old('nama_vendor', $d->nama_vendor ?? '') }}" required>
</label>
@error('nama_vendor') <div class="field-error">{{ $message }}</div> @enderror

<label>Jenis Badan Hukum
    <select name="badan_hukum" required>
        @foreach (['a' => 'PT', 'b' => 'CV', 'c' => 'Toko'] as $k => $label)
            <option value="{{ $k }}" @selected(old('badan_hukum', $d->badan_hukum ?? 'a') === $k)>{{ $label }}</option>
        @endforeach
    </select>
</label>
@error('badan_hukum') <div class="field-error">{{ $message }}</div> @enderror

<label>Status
    <select name="status" required>
        <option value="1" @selected((string) old('status', $d->status ?? '1') === '1')>Aktif</option>
        <option value="0" @selected((string) old('status', $d->status ?? '1') === '0')>Nonaktif</option>
    </select>
</label>
@error('status') <div class="field-error">{{ $message }}</div> @enderror
