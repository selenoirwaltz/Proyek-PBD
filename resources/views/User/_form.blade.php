@php $d = $d ?? null; @endphp
<label>Username
    <input type="text" name="username" maxlength="45" value="{{ old('username', $d->username ?? '') }}" required>
</label>
@error('username') <div class="field-error">{{ $message }}</div> @enderror

<label>Password @if ($d) <span class="muted">(kosongkan jika tidak diganti)</span> @endif
    <input type="password" name="password" minlength="6" maxlength="100" @required(!$d)>
</label>
@error('password') <div class="field-error">{{ $message }}</div> @enderror

<label>Ulangi Password
    <input type="password" name="password_confirmation" minlength="6" maxlength="100" @required(!$d)>
</label>

<label>Role
    <select name="idrole" required>
        @foreach ($roles as $r)
            <option value="{{ $r->idrole }}" @selected((int) old('idrole', $d->idrole ?? 0) === (int) $r->idrole)>{{ $r->nama_role }}</option>
        @endforeach
    </select>
</label>
@error('idrole') <div class="field-error">{{ $message }}</div> @enderror
