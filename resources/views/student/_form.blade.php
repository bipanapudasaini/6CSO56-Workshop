<x-form-field label="Name:" name="name" :value="$student->name ?? ''" />

<x-form-field label="Email:" name="email" type="email" :value="$student->email ?? ''" />

<x-form-field label="Phone:" name="phone" :value="$student->phone ?? ''" />

<div>
    <label>Address:</label><br>
    <textarea name="address">{{ old('address', $student->address ?? '') }}</textarea>
    @error('address')
        <p style="color: red;">{{ $message }}</p>
    @enderror
</div>

<br>

<x-form-field
    label="Date of Birth:"
    name="date_of_birth"
    type="date"
    :value="isset($student) && $student->date_of_birth ? $student->date_of_birth->format('Y-m-d') : ''"
/>