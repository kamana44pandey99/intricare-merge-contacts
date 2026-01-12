@forelse($contacts as $c)
<tr>
    <td><input type="checkbox" class="contact-checkbox" value="{{ $c->id }}"></td>
    <td>{{ $c->name }}</td>
    <td>{{ $c->email }}</td>
    <td>{{ $c->phone }}</td>
    <td>{{ ucfirst($c->gender) }}</td>
    @foreach($customFields as $field)
        @php
            $val = $c->customValues->where('custom_field_id', $field->id)->first()->value ?? '-';
        @endphp
        <td>{{ $val }}</td>
    @endforeach
    <td>
        <button class="btn btn-sm btn-primary editBtn" data-id="{{ $c->id }}" data-bs-toggle="tooltip" title="Edit Contact">
            <i class="fas fa-edit"></i>
        </button>
        <button class="btn btn-sm btn-danger deleteBtn" data-id="{{ $c->id }}" data-bs-toggle="tooltip" title="Delete Contact">
            <i class="fas fa-trash"></i>
        </button>
        @if($c->merged_history_count > 0)
            <button class="btn btn-sm btn-info text-white historyBtn" data-id="{{ $c->id }}" data-bs-toggle="tooltip" title="View Merge History">
                <i class="fas fa-history"></i>
            </button>
        @endif
    </td>

</tr>
@empty
<tr><td colspan="{{ 6 + count($customFields) }}" class="text-center">No contacts found</td></tr>
@endforelse
