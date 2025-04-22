<form action="{{ route('galery.destroy', $galery->id) }}" method="POST" style="display:inline;">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-danger"
        onclick="return confirm('Are you sure you want to delete this item?')">Delete</button>
</form>
