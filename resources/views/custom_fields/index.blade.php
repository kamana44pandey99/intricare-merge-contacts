@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Custom Fields Management</h3>
    
    <div id="alert-container"></div>

    <form id="fieldForm" class="row g-3 border p-4 rounded mb-4">
        @csrf
        <div class="col-md-5">
            <label class="form-label">Field Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="col-md-5">
            <label class="form-label">Field Type</label>
            <select name="type" class="form-control">
                <option value="text">Text</option>
                <option value="date">Date</option>
                <option value="number">Number</option>
            </select>
        </div>
        <div class="col-md-2 align-self-end">
            <button type="submit" class="btn btn-primary w-100">Add Field</button>
        </div>
    </form>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th>
                <th>Type</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="fieldsTable">
            @foreach($fields as $field)
            <tr id="field-{{ $field->id }}">
                <td>{{ $field->name }}</td>
                <td>{{ ucfirst($field->type) }}</td>
                <td>
                    <button class="btn btn-danger btn-sm delete-field" data-id="{{ $field->id }}">Delete</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
$(document).ready(function() {
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    function showMessage(message, type = 'success') {
        let alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        $('#alert-container').html(`
            <div class="alert ${alertClass} alert-dismissible fade show">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `);
        setTimeout(() => $('.alert').alert('close'), 3000);
    }

    $('#fieldForm').on('submit', function(e) {
        e.preventDefault();
        $.post("{{ route('custom-fields.store') }}", $(this).serialize(), function(res) {
            showMessage(res.message);
            setTimeout(() => location.reload(), 1000);
        }).fail(function(xhr) {
            showMessage(xhr.responseJSON.message || 'Error occurred', 'danger');
        });
    });

    $('.delete-field').on('click', function() {
        if (!confirm('Delete this field?')) return;
        let id = $(this).data('id');
        $.ajax({
            url: "/custom-fields/" + id,
            type: 'DELETE',
            success: function(res) {
                $('#field-' + id).remove();
                showMessage(res.message);
            }
        });
    });
});
</script>
@endsection
