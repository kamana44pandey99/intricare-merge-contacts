@extends('layouts.app')

@section('content')

<div class="container mt-4">
    <h3>Search / Filter</h3>
    <input type="text" id="search" placeholder="Search by name or email">

    <select id="gender_filter">
        <option value="">All</option>
        <option value="male">Male</option>
        <option value="female">Female</option>
    </select>
    
    <hr>

    <div class="d-flex justify-content-between align-items-center">
        <h4>Contacts List</h4>
        <button id="mergeBtn" class="btn btn-warning text-white" disabled>Merge Selected</button>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-striped mt-3">
            <thead>
                <tr>
                    <th width="50"><input type="checkbox" id="selectAll"></th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Gender</th>
                    @foreach($customFields as $field)
                        <th>{{ $field->name }}</th>
                    @endforeach
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="contactTable"></tbody>
        </table>
    </div>
</div>

<hr>

<div class="container mt-4">
    <!-- Alert Container -->
    <div id="alert-container"></div>

    <h3>Contacts Management</h3>
    <form id="contactForm" enctype="multipart/form-data" class="row g-3 border p-4 rounded">
        @csrf
        <div class="col-md-4">
            <label class="form-label">Name</label>
            <input type="text" id="name" name="name" class="form-control">
        </div>

        <div class="col-md-4">
            <label class="form-label">Email</label>
            <input type="email" id="email" name="email" class="form-control">
        </div>

        <div class="col-md-4">
            <label class="form-label">Phone</label>
            <input type="text" id="phone" name="phone" class="form-control">
        </div>

        <div class="col-md-12">
            <label class="form-label me-3">Gender:</label>
            <input type="radio" name="gender" value="male"> Male
            <input type="radio" name="gender" value="female" class="ms-2"> Female
        </div>

        <div class="col-md-6">
            <label class="form-label">Profile Image</label>
            <input type="file" id="profile" name="profile_image" class="form-control">
        </div>

        <div class="col-md-6">
            <label class="form-label">Extra File</label>
            <input type="file" id="extra" name="additional_file" class="form-control">
        </div>

        <!-- Custom Fields (Add Form) -->
        @foreach($customFields as $field)
        <div class="col-md-6">
            <label class="form-label">{{ $field->name }}</label>
            @if($field->type == 'text')
                <input type="text" name="custom_fields[{{ $field->id }}]" class="form-control">
            @elseif($field->type == 'date')
                <input type="date" name="custom_fields[{{ $field->id }}]" class="form-control">
            @elseif($field->type == 'number')
                <input type="number" name="custom_fields[{{ $field->id }}]" class="form-control">
            @endif
        </div>
        @endforeach

        <div class="col-md-12 text-end">
            <button type="submit" class="btn btn-primary" id="saveBtn">Save</button>
        </div>
    </form>
</div>

<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="editModalLabel">Edit Contact</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form id="editContactForm" enctype="multipart/form-data">
        @csrf 

        <div class="modal-body">
          <input type="hidden" id="edit_id" name="id"> 

          <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" id="edit_name" name="name" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" id="edit_email" name="email" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" id="edit_phone" name="phone" class="form-control">
          </div>
          
          <div class="mb-3">
            <label class="form-label me-3">Gender:</label>
            <input type="radio" id="edit_gender_male" name="gender" value="male"> Male
            <input type="radio" id="edit_gender_female" name="gender" value="female" class="ms-2"> Female
          </div>
          
          <hr>
          <h6>Custom Fields</h6>
          <div id="customFieldsContainer">
            @foreach($customFields as $field)
            <div class="mb-3">
                <label class="form-label">{{ $field->name }}</label>
                @if($field->type == 'text')
                    <input type="text" id="edit_custom_{{ $field->id }}" name="custom_fields[{{ $field->id }}]" class="form-control">
                @elseif($field->type == 'date')
                    <input type="date" id="edit_custom_{{ $field->id }}" name="custom_fields[{{ $field->id }}]" class="form-control">
                @elseif($field->type == 'number')
                    <input type="number" id="edit_custom_{{ $field->id }}" name="custom_fields[{{ $field->id }}]" class="form-control">
                @endif
            </div>
            @endforeach
          </div>
          
          <hr>
          <div class="mb-3">
            <label class="form-label">Profile Image (New)</label>
            <input type="file" id="edit_profile" name="profile_image" class="form-control">
          </div>

        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-success" id="updateBtn">Update</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>

      </form>
      </div>
  </div>
</div>

<div id="mergeModalContainer"></div>

<!-- History Modal -->
<div class="modal fade" id="historyModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Merge History</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="historyModalBody">
        <!-- Content loaded via AJAX -->
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
    
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $('body').tooltip({
        selector: '[data-bs-toggle="tooltip"]'
    });

    loadContacts();

    $(document).on('change', '.contact-checkbox, #selectAll', function() {
        if(this.id == 'selectAll') {
            $('.contact-checkbox').prop('checked', this.checked);
        }
        
        let checkedCount = $('.contact-checkbox:checked').length;
        if(checkedCount >= 2) {
            $('#mergeBtn').prop('disabled', false);
        } else {
            $('#mergeBtn').prop('disabled', true);
        }
    });

    $('#mergeBtn').on('click', function() {
        let selected = [];
        $('.contact-checkbox:checked').each(function() {
            selected.push($(this).val());
        });

        if(selected.length !== 2) {
            alert("Please select exactly 2 contacts to merge.");
            return;
        }

        $.post("{{ url('/contacts/merge/select') }}", {ids: selected}, function(html) {
            $('#mergeModalContainer').html(html);
            $('#mergeModal').modal('show');
        });
    });

    $('#search, #gender_filter').on('keyup change', function() {
        loadContacts();
    });

    function showMessage(message, type = 'success') {
        let alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        let html = `<div class="alert ${alertClass} alert-dismissible fade show" role="alert">
                        ${message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>`;
        $('#alert-container').html(html);
        
        // Auto hide after 3 seconds
        setTimeout(function() {
            $('.alert').alert('close');
        }, 5000);
    }

    function loadContacts() {
        let search = $('#search').val();
        let gender = $('#gender_filter').val();

        $.get("{{ route('contacts.index') }}", {search: search, gender: gender, ajax: 1}, function(data) {
            $('#contactTable').html(data);
        });
    }

    $('#contactForm').on('submit', function(e) {
        e.preventDefault();

        let formData = new FormData(this);

        $.ajax({
            url: "{{ route('contacts.store') }}",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function(res) {
                showMessage(res.message, 'success');
                $('#contactForm')[0].reset();
                loadContacts();
            },
            error: function(xhr) {
                let message = "Something went wrong!";
                if(xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }
                if(xhr.responseJSON && xhr.responseJSON.errors) {
                    let errors = Object.values(xhr.responseJSON.errors).flat();
                    message = errors.join('<br>');
                }
                showMessage(message, 'danger');
            }
        });
    });
    
    $(document).on('click', '.editBtn', function() {
        let id = $(this).data('id');
        
        let url = "{{ route('contacts.edit', ['id' => '__ID__']) }}".replace('__ID__', id);
        
        $.get(url, function(data) {
            $('#edit_id').val(data.id);
            $('#edit_name').val(data.name);
            $('#edit_email').val(data.email);
            $('#edit_phone').val(data.phone);
            
            $('input:radio[name="gender"][value="' + data.gender + '"]').prop('checked', true);

            $('[id^=edit_custom_]').val('');

            let values = data.custom_values || data.customValues;
            if(values) {
                values.forEach(function(cv) {
                    $('#edit_custom_' + cv.custom_field_id).val(cv.value);
                });
            }
            
            $('#editModal').modal('show');
        });
    });

    $('#editContactForm').on('submit', function(e) {
        e.preventDefault();

        let id = $('#edit_id').val();
        let formData = new FormData(this);
    
        let url = "{{ route('contacts.update', ['id' => '__ID__']) }}".replace('__ID__', id);

        $.ajax({
            url: url,
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function(res) {
                showMessage(res.message, 'success');
                $('#editModal').modal('hide');
                loadContacts();
            },
            error: function(xhr) {
                 let message = "An unknown error occurred.";
                 if(xhr.responseJSON && xhr.responseJSON.message) { 
                     message = xhr.responseJSON.message; 
                 }
                 if(xhr.responseJSON && xhr.responseJSON.errors) {
                    let errors = Object.values(xhr.responseJSON.errors).flat();
                    message = errors.join('<br>');
                }
                 showMessage(message, 'danger');
            }
        });
    });

    $(document).on('click', '.deleteBtn', function() {
        let id = $(this).data('id');
        
        if (confirm("Are you sure you want to delete this contact?")) {
            let url = "{{ route('contacts.destroy', ['id' => '__ID__']) }}".replace('__ID__', id);

            $.ajax({
                url: url, 
                type: "DELETE",
                success: function(res) {
                    showMessage(res.message, 'success');
                    loadContacts();
                },
                error: function(xhr) {
                    showMessage("Failed to delete contact.", 'danger');
                }
            });
        }
    });

    $(document).on('click', '.historyBtn', function() {
        let id = $(this).data('id');
        let url = "{{ route('contacts.history', ['id' => '__ID__']) }}".replace('__ID__', id);

        $.get(url, function(data) {
            $('#historyModalBody').html(data);
            $('#historyModal').modal('show');
        }).fail(function() {
            alert('Failed to load history.');
        });
    });

});
</script>

@endsection