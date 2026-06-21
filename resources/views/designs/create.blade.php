    {{-- resources/views/designs/create.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Add New Design</h1>
        <a href="{{ route('designs.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('designs.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="name" class="form-label">Design Name *</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="code" class="form-label">Design Code *</label>
                        <input type="text" class="form-control @error('code') is-invalid @enderror" 
                               id="code" name="code" value="{{ old('code') }}" required>
                        @error('code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="meters_per_kg" class="form-label">Meters per KG *</label>
                        <input type="number" step="0.01" class="form-control @error('meters_per_kg') is-invalid @enderror" 
                               id="meters_per_kg" name="meters_per_kg" value="{{ old('meters_per_kg') }}" required>
                        <small class="text-muted">How many meters can be made from 1 KG of yarn</small>
                        @error('meters_per_kg')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="weight_per_meter" class="form-label">Weight per Meter (kg) *</label>
                        <input type="number" step="0.001" class="form-control @error('weight_per_meter') is-invalid @enderror" 
                               id="weight_per_meter" name="weight_per_meter" value="{{ old('weight_per_meter') }}" required>
                        <small class="text-muted">Weight of 1 meter of fabric</small>
                        @error('weight_per_meter')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-12 mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="3">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">Save Design</button>
                    <a href="{{ route('designs.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection