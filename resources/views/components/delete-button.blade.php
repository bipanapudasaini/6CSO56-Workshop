<form action="{{ $attributes->get('action') }}" method="POST" style="display:inline;">
    @csrf
    @method('DELETE')

    <button type="submit" onclick="return confirm('Are you sure you want to delete this?')">
        Delete
    </button>
</form>