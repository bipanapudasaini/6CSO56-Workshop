<x-form-field label="Course Name:" name="name" :value="$course->name ?? ''" />

<x-form-field label="Course Code:" name="course_code" :value="$course->course_code ?? ''" />

<div>
    <label>Description:</label><br>
    <textarea name="description">{{ old('description', $course->description ?? '') }}</textarea>
    @error('description')
        <p style="color: red;">{{ $message }}</p>
    @enderror
</div>

<br>

<x-form-field
    label="Credits:"
    name="credits"
    type="number"
    :value="$course->credits ?? ''"
/>