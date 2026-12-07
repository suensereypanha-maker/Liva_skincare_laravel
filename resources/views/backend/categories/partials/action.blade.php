<x-action-dropdown>
    <li>
        <a href="{{ route('admin.categories.edit', $id) }}" class="dropdown-item">
            <i class="bi bi-pencil me-2"></i> Edit
        </a>
    </li>

    <li>
        <form action="{{ route('admin.categories.destroy', $id) }}" method="POST"
            onsubmit="return confirm('Are you sure you want to delete this category?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="dropdown-item text-danger">
                <i class="bi bi-trash me-2"></i> Delete
            </button>
        </form>
    </li>
</x-action-dropdown>
