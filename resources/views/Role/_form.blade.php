@php $d = $d ?? null; @endphp
<label>Nama Role
    <input type="text" name="nama_role" maxlength="100" value="{{ old('nama_role', $d->nama_role ?? '') }}" required>
</label>
@error('nama_role') <div class="field-error">{{ $message }}</div> @enderror
