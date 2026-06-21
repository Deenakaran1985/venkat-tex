{{-- resources/views/warps/index.blade.php --}}
@extends('layouts.app-test')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Warp Management</h1>
        <a href="{{ route('warps.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Create New Warp 
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover datatable" id="warpsTable">
                    <thead>
                        <tr>
                            <th>Warp No</th>
                            <th>Warp Man</th>
                            <th>Design</th>
                            <th>Total Meters</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($warps as $warp)
                        <tr>
                            <td><strong>{{ $warp->warp_no }}</strong></td>
                            <td>{{ $warp->warpMan->name ?? 'N/A' }}</td>
                            <td>{{ $warp->design->name ?? 'N/A' }}</td>
                            <td>{{ number_format($warp->total_meters, 2) }} m</td>
                            <td>{{ $warp->date }}</td>
                            <td>
                                @if($warp->status == 'completed')
                                    <span class="badge bg-success">Completed</span>
                                @elseif($warp->status == 'with_loom')
                                    <span class="badge bg-info">With Loom</span>
                                @else
                                    <span class="badge bg-warning">Pending</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('warps.show', $warp) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('warps.edit', $warp) }}" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    @if($warp->status != 'completed')
                                        <button type="button" class="btn btn-sm btn-success" onclick="confirmComplete({{ $warp->id }})">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    @endif
                                    <form action="{{ route('warps.destroy', $warp) }}" method="POST" class="d-inline" id="delete-form-{{ $warp->id }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete({{ $warp->id }})">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">No warps found. <a href="{{ route('warps.create') }}">Create your first warp</a></td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="mt-3">
                {{ $warps->links() }}
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function confirmComplete(warpId) {
        Swal.fire({
            title: 'Complete Warp?',
            text: "Are you sure you want to mark this warp as completed?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, complete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/warps/${warpId}/complete`,
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        Swal.fire('Completed!', 'Warp has been marked as completed.', 'success');
                        setTimeout(() => {
                            location.reload();
                        }, 1500);
                    },
                    error: function() {
                        Swal.fire('Error!', 'Failed to complete warp.', 'error');
                    }
                });
            }
        });
    }
    
    function confirmDelete(warpId) {
        Swal.fire({
            title: 'Delete Warp?',
            text: "This action cannot be undone!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(`delete-form-${warpId}`).submit();
            }
        });
    }
</script>
@endpush
@endsection