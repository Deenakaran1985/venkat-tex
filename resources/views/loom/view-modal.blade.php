{{-- resources/views/loom/view-modal.blade.php --}}
<div class="row">
    <div class="col-md-6">
        <table class="table table-borderless">
            <tr><th>Name:</th><td><strong>{{ $loomMan->name }}</strong></td></tr>
            <tr><th>Phone:</th><td>{{ $loomMan->phone }}</td></tr>
            <tr><th>Email:</th><td>{{ $loomMan->email }}</td></tr>
            <tr><th>Address:</th><td>{{ $loomMan->address }}</td></tr>
        </table>
    </div>
    <div class="col-md-6">
        <table class="table table-borderless">
            <tr><th>Number of Looms:</th><td>{{ $loomMan->number_of_looms }}</td></tr>
            <tr><th>Loom Types:</th>
                <td>
                    @php $types = is_array($loomMan->loom_types) ? $loomMan->loom_types : json_decode($loomMan->loom_types, true); @endphp
                    @foreach($types as $type)
                        <span class="badge bg-secondary">{{ $type }}</span>
                    @endforeach
                </td>
            </tr>
            <tr><th>Experience:</th><td>{{ $loomMan->experience_years }} years</td></tr>
            <tr><th>Status:</th>
                <td>
                    @if($loomMan->status == 'active')
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-danger">Inactive</span>
                    @endif
                </td>
            </tr>
        </table>
    </div>
</div>

@if($loomMan->weftEntries->count() > 0 || $loomMan->productions->count() > 0)
    <hr>
    <h6 class="mt-3">Activity Summary</h6>
    <div class="row">
        <div class="col-md-6">
            <div class="alert alert-info">
                <strong>Weft Entries:</strong> {{ $loomMan->weftEntries->count() }}
            </div>
        </div>
        <div class="col-md-6">
            <div class="alert alert-success">
                <strong>Productions:</strong> {{ $loomMan->productions->count() }}
            </div>
        </div>
    </div>
@endif