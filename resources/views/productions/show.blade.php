{{-- resources/views/productions/show.blade.php --}}
@extends('layouts.app-test')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Production Details</h1>
        <div>
            <a href="{{ route('productions.edit', $production->id) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('productions.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <i class="fas fa-info-circle me-2"></i> Production Information
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-bordered">
                        <tr><th>Warp No:</th><td>{{ $production->warp->warp_no ?? 'N/A' }}</td></tr>
                        <tr><th>Beam No:</th><td>{{ $production->warp->beam_no ?? 'N/A' }}</td></tr>
                        <tr><th>Design:</th><td>{{ $production->warp->design->name ?? 'N/A' }}</td></tr>
                        <tr><th>Loom Man:</th><td>{{ $production->loomMan->name ?? 'N/A' }}</td></tr>
                        <tr><th>Loom Number:</th><td>{{ $production->loom_number }}</td></tr>
                        <tr><th>Quantity:</th><td>{{ number_format($production->quantity, 2) }} meters</td></tr>
                        <tr><th>Weight:</th><td>{{ number_format($production->weight, 2) }} kg</td></tr>
                        <tr><th>Date & Time:</th><td>{{ $production->date }} at {{ $production->time }}</td></tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection