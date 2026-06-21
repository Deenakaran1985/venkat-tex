{{-- resources/views/weft/index.blade.php --}}
@extends('layouts.app-test')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Weft Management</h1>
        <a href="{{ route('weft.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New Weft
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <i class="fas fa-thread me-2"></i> Weft Stock List
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="weftTable">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Type</th>
                            <th>Quality</th>
                            <th>Count</th>
                            <th>Color</th>
                            <th>Opening Balance</th>
                            <th>Current Balance</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($weftMasters as $weft)
                        <tr>
                            <td>{{ $weft->weft_code }}</td>
                            <td>{{ $weft->weft_type }}</td>
                            <td>{{ $weft->quality }}</td>
                            <td>{{ $weft->count }}s</small></td>
                            <td>{{ $weft->color ?? '-' }}</small></td>
                            <td>{{ number_format($weft->opening_balance, 2) }} kg</small></td>
                            <td>
                                <strong>{{ number_format($weft->current_balance, 2) }} kg</strong>
                                @if($weft->current_balance < 100)
                                    <span class="badge bg-warning">Low Stock</span>
                                @endif
                            </td>
                            <td>
                                @if($weft->status == 'active')
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <button class="btn btn-sm btn-info" onclick="viewTransactions({{ $weft->id }})">
                                    <i class="fas fa-history"></i> History
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $weftMasters->links() }}</div>
        </div>
    </div>
</div>
@endsection