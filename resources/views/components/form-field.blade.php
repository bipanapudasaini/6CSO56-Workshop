<div>
    <label>{{ $label }}</label><br>

    <input
        type="{{ $type ?? 'text' }}"
        name="{{ $name }}"
        value="{{ old($name, $value ?? '') }}"
    >

    @error($name)
        <p style="color: red;">{{ $message }}</p>
    @enderror
</div>

<br>