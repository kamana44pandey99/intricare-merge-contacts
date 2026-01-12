@if($history->isEmpty())
    <p class="text-center">No merged contacts found for this record.</p>
@else
    <div class="table-responsive">
        <table class="table table-bordered table-sm">
            <thead>
                <tr>
                    <th>Original Name</th>
                    <th>Original Email</th>
                    <th>Merged Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($history as $item)
                    <tr>
                        <td>{{ $item->data['name'] ?? 'N/A' }}</td>
                        <td>{{ $item->data['email'] ?? 'N/A' }}</td>
                        <td>{{ $item->created_at->format('Y-m-d H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
