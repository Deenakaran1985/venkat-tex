{{-- resources/views/warps/create.blade.php --}}
@extends('layouts.app-test')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Create New Warp</h1>
        <a href="{{ route('warps.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('warps.store') }}" method="POST" id="warpForm">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="warp_man_id" class="form-label">Select Warp Man *</label>
                        <select class="form-control @error('warp_man_id') is-invalid @enderror" 
                                id="warp_man_id" name="warp_man_id" required>
                            <option value="">Select Warp Man</option>
                            @foreach($warpMen as $warpMan)
                                <option value="{{ $warpMan->id }}" {{ old('warp_man_id') == $warpMan->id ? 'selected' : '' }}>
                                    {{ $warpMan->name }} (Exp: {{ $warpMan->experience_years }} yrs)
                                </option>
                            @endforeach
                        </select>
                        @error('warp_man_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="design_id" class="form-label">Select Design *</label>
                        <select class="form-control @error('design_id') is-invalid @enderror" 
                                id="design_id" name="design_id" required>
                            <option value="">Select Design</option>
                            @foreach($designs as $design)
                                <option value="{{ $design->id }}" 
                                        data-meters-per-kg="{{ $design->meters_per_kg }}"
                                        {{ old('design_id') == $design->id ? 'selected' : '' }}>
                                    {{ $design->name }} ({{ $design->code }}) - {{ $design->meters_per_kg }} m/kg
                                </option>
                            @endforeach
                        </select>
                        @error('design_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label for="beam_paper_weight" class="form-label">Beam Paper Weight (kg) *</label>
                        <input type="number" step="0.01" class="form-control @error('beam_paper_weight') is-invalid @enderror" 
                               id="beam_paper_weight" name="beam_paper_weight" value="{{ old('beam_paper_weight', 0) }}" required>
                        @error('beam_paper_weight')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label for="total_weight" class="form-label">Total Weight (kg) *</label>
                        <input type="number" step="0.01" class="form-control @error('total_weight') is-invalid @enderror" 
                               id="total_weight" name="total_weight" value="{{ old('total_weight') }}" required>
                        @error('total_weight')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label for="warp_weight" class="form-label">Warp Weight (kg) - Auto</label>
                        <input type="text" class="form-control" id="warp_weight" readonly>
                        <small class="text-muted">Total Weight - Beam Paper Weight</small>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="total_meters" class="form-label">Total Meters - Auto</label>
                        <input type="text" class="form-control" id="total_meters" readonly>
                        <small class="text-muted">Warp Weight × Meters per KG</small>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label for="date" class="form-label">Date *</label>
                        <input type="date" class="form-control @error('date') is-invalid @enderror" 
                               id="date" name="date" value="{{ old('date', date('Y-m-d')) }}" required>
                        @error('date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label for="time" class="form-label">Time *</label>
                        <input type="time" class="form-control @error('time') is-invalid @enderror" 
                               id="time" name="time" value="{{ old('time', date('H:i')) }}" required>
                        @error('time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">Create Warp</button>
                    <a href="{{ route('warps.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function calculateWarpWeight() {
        let beamWeight = parseFloat($('#beam_paper_weight').val()) || 0;
        let totalWeight = parseFloat($('#total_weight').val()) || 0;
        let warpWeight = totalWeight - beamWeight;
        
        $('#warp_weight').val(warpWeight.toFixed(2));
        
        let selectedDesign = $('#design_id option:selected');
        let metersPerKg = parseFloat(selectedDesign.data('meters-per-kg')) || 0;
        let totalMeters = warpWeight * metersPerKg;
        
        $('#total_meters').val(totalMeters.toFixed(2));
    }
    
    $('#beam_paper_weight, #total_weight').on('input', calculateWarpWeight);
    $('#design_id').on('change', calculateWarpWeight);
    
    calculateWarpWeight();
</script>
@endpush
@endsection