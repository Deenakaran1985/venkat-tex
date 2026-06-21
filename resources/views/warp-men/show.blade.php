{{-- resources/views/warp-men/show.blade.php --}}
@extends('layouts.app-test')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Warp Man Details</h1>
        <div>
            <a href="{{ route('warp-men.edit', $warpMan) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('warp-men.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-5">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-info-circle me-2"></i> Personal Information
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th width="35%">
                                <i class="fas fa-user text-primary me-2"></i> Full Name:
                            </th>
                            <td><strong>{{ $warpMan->name }}</strong></td>
                        </tr>
                        <tr>
                            <th>
                                <i class="fas fa-phone text-primary me-2"></i> Phone:
                            </th>
                            <td>{{ $warpMan->phone }}</td>
                        </tr>
                        <tr>
                            <th>
                                <i class="fas fa-envelope text-primary me-2"></i> Email:
                            </th>
                            <td>{{ $warpMan->email }}</td>
                        </tr>
                        <tr>
                            <th>
                                <i class="fas fa-map-marker-alt text-primary me-2"></i> Address:
                            </th>
                            <td>{{ $warpMan->address }}</td>
                        </tr>
                        <tr>
                            <th>
                                <i class="fas fa-chart-line text-primary me-2"></i> Experience:
                            </th>
                            <td>
                                <span class="badge bg-info">
                                    {{ $warpMan->experience_years }} {{ $warpMan->experience_years == 1 ? 'year' : 'years' }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <i class="fas fa-toggle-on text-primary me-2"></i> Status:
                            </th>
                            <td>
                                @if($warpMan->status == 'active')
                                    <span class="badge bg-success">
                                        <i class="fas fa-check-circle"></i> Active
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        <i class="fas fa-times-circle"></i> Inactive
                                    </span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <i class="fas fa-calendar-alt text-primary me-2"></i> Registered On:
                            </th>
                            <td>{{ $warpMan->created_at->format('d M Y, h:i A') }}</td>
                        </tr>
                        <tr>
                            <th>
                                <i class="fas fa-edit text-primary me-2"></i> Last Updated:
                            </th>
                            <td>{{ $warpMan->updated_at->format('d M Y, h:i A') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-thread me-2"></i> Warp History
                    <span class="badge bg-primary ms-2">{{ $warpMan->warps->count() }} Total Warps</span>
                </div>
                <div class="card-body">
                    @if($warpMan->warps->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead>
                                    <tr>
                                        <th>Warp No</th>
                                        <th>Design</th>
                                        <th>Total Meters</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($warpMan->warps as $warp)
                                    <tr>
                                        <td>
                                            <strong>{{ $warp->warp_no }}</strong>
                                            <br>
                                            <small class="text-muted">ID: #{{ $warp->id }}</small>
                                        </td>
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
                                            <a href="{{ route('warps.show', $warp) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                         </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-thread fa-3x text-muted mb-3 d-block"></i>
                            <p class="mb-0">No warps created yet.</p>
                            <a href="{{ route('warps.create') }}?warp_man={{ $warpMan->id }}" class="btn btn-primary mt-3">
                                <i class="fas fa-plus"></i> Create Warp for {{ $warpMan->name }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection