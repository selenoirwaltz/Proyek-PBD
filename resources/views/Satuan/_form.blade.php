@php $d = $d ?? null; @endphp
<label>Nama Satuan
    <input type="text" name="nama_satuan" maxlength="45" value="{{ old('nama_satuan', $d->nama_satuan ?? '') }}" required>
</label>
@error('nama_satuan') <div class="field-error">{{ $message }}</div> @enderror

<label>Status
    <select name="status" required>
        <option value="1" @selected((string) old('status', $d->status ?? '1') === '1')>Aktif</option>
        <option value="0" @selected((string) old('status', $d->status ?? '1') === '0')>Nonaktif</option>
    </select>
</label>
@error('status') <div class="field-error">{{ $message }}</div> @enderror
