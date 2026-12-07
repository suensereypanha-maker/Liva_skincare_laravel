<x-action-dropdown>
    <li>
        <a href="{{ route('admin.admins.edit', $id) }}" class="dropdown-item">
            <i class="bi bi-pencil me-2"></i> Edit
        </a>
    </li>

    <li>
        <form action="{{ route('admin.admins.destroy', $id) }}" method="POST"
            onsubmit="return confirm('Are you sure you want to delete this admin?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="dropdown-item text-danger">
                <i class="bi bi-trash me-2"></i> Delete
            </button>
        </form>
    </li>
</x-action-dropdown>
