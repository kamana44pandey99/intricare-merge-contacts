<div class="modal fade" id="mergeModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Merge Contacts</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Select the <strong>Master Record</strong>. The other record will be merged into it.</p>
                <form id="mergeForm">
                    @csrf
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Field</th>
                                @foreach($contacts as $c)
                                <th class="text-center @if($loop->first) table-primary @endif" id="header_{{ $c->id }}">
                                    Contact #{{ $c->id }} <br>
                                    <input type="radio" name="master_id" value="{{ $c->id }}" 
                                           class="btn-check master-selector" id="btnradio{{ $c->id }}" 
                                           autocomplete="off" @if($loop->first) checked @endif>
                                    <label class="btn btn-outline-primary btn-sm mt-2" for="btnradio{{ $c->id }}">Select as Master</label>
                                </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Name</td>
                                @foreach($contacts as $c) <td>{{ $c->name }}</td> @endforeach
                            </tr>
                            <tr>
                                <td>Email</td>
                                @foreach($contacts as $c) <td>{{ $c->email }}</td> @endforeach
                            </tr>
                            <tr>
                                <td>Phone</td>
                                @foreach($contacts as $c) <td>{{ $c->phone }}</td> @endforeach
                            </tr>
                            @php 
                                $allFields = \App\Models\CustomField::all(); 
                            @endphp
                            @foreach($allFields as $field)
                            <tr>
                                <td>{{ $field->name }}</td>
                                @foreach($contacts as $c)
                                    @php
                                        $val = $c->customValues->where('custom_field_id', $field->id)->first()->value ?? '-';
                                    @endphp
                                    <td>{{ $val }}</td>
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <input type="hidden" name="duplicate_id" id="duplicate_id" value="{{ $contacts[1]->id }}">
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="confirmMergeBtn">Confirm Merge</button>
            </div>
        </div>
    </div>
</div>

<script>
    $('.master-selector').on('change', function() {
        let masterId = $(this).val();
        let allIds = [{{ $contacts[0]->id }}, {{ $contacts[1]->id }}];
        let duplicateId = allIds.find(id => id != masterId);
        
        $('#duplicate_id').val(duplicateId);
        
        $('th').removeClass('table-primary');
        $('#header_' + masterId).addClass('table-primary');
    });

    $('#confirmMergeBtn').on('click', function() {
        if(!confirm("Are you sure? This action cannot be undone.")) return;

        $.post("{{ url('/contacts/merge/confirm') }}", $('#mergeForm').serialize(), function(res) {
            alert(res.message);
            $('#mergeModal').modal('hide');
            location.reload(); 
        }).fail(function(xhr) {
            alert("Merge failed: " + xhr.responseJSON.message);
        });
    });
</script>
