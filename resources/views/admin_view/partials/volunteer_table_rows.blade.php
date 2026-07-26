@forelse($volunteers as $index => $user)
<tr data-name="{{ strtolower($user->first_name.' '.$user->last_name) }}">
    <td>{{ $volunteers->firstItem() + $index }}</td>
    <td>{{ $user->first_name }} {{ $user->last_name }}</td>
    <td>{{ $user->ultimatum ? 'Yes' : 'No' }}</td>
    <td>{{ $user->status ?? 'Active' }}</td>
    <td class="text-center">
        <div class="d-flex justify-content-center flex-wrap gap-2">
            <a href="{{ route('admin_volunteer.show', $user->id) }}" class="btn btn-sm btn-primary">View</a>
            <button class="btn btn-sm btn-warning editBtn"
                data-id="{{ $user->id }}"
                data-ultimatum="{{ $user->ultimatum }}"
                data-status="{{ $user->status ?? 'Active' }}"
                data-bs-toggle="modal" data-bs-target="#editModal">
                Edit
            </button>
            @if($user->status === 'Inactive' && $user->ultimatum)
            <form action="{{ route('admin_volunteer.archive', $user->id) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-sm btn-danger">Archive</button>
            </form>
            @endif
        </div>
    </td>
</tr>
@empty
<tr class="empty-row">
    <td colspan="5" class="text-center text-muted">No volunteers found.</td>
</tr>
@endforelse