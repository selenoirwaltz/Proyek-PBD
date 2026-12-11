@php $b = $b ?? null; @endphp
<label>Jenis
    <select name="jenis" required>
        @foreach (['a' => 'Kue', 'b' => 'Brownies', 'c' => 'Roti'] as $k => $label)
            <option value="{{ $k }}" @selected(old('jenis', $b->jenis ?? '') === $k)>{{ $label }}</option>
        @endforeach
    </select>
</label>
@error('jenis') <div class="field-error">{{ $message }}</div> @enderror

<label>Nama
    <input type="text" name="nama" maxlength="45" value="{{ old('nama', $b->nama ?? '') }}" required>
</label>
@error('nama') <div class="field-error">{{ $message }}</div> @enderror

<label>Satuan
    <select name="idsatuan" required>
        @foreach ($s as $row)
            <option value="{{ $row->idsatuan }}" @selected((int) old('idsatuan', $b->idsatuan ?? 0) === (int) $row->idsatuan)>{{ $row->nama_satuan }}</option>
        @endforeach
    </select>
</label>
@error('idsatuan') <div class="field-error">{{ $message }}</div> @enderror

<label>Harga
    <input type="number" name="harga" min="0" value="{{ old('harga', $b->harga ?? '') }}" required>
</label>
@error('harga') <div class="field-error">{{ $message }}</div> @enderror
