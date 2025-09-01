@extends('layouts.app')

@section('content')
<div class="container-fluid content-inner mt-n5 py-0">
    <div class="row">
        <div class="col-12">
            <div class="card shadow rounded-4 border-0">
                <div class="card-header bg-light border-bottom">
                    <h4 class="card-title text-primary mb-1">Physical & Mental General Examination</h4>
                    <p class="mb-0">
                        <span class="fw-bold">Patient:</span> {{ $case->patient->name }} &nbsp;&nbsp;
                        <span class="fw-bold">Doctor:</span> {{ $case->doctor->name ?? '-' }} &nbsp;&nbsp;
                        <span class="fw-bold text-danger">Case No: CASE-{{ $case->id }}</span>
                    </p>
                </div>

                <div class="card-body px-4 py-3">
                    <form action="{{ route('admin.patient.cases.storePhysicalGeneral') }}" method="POST">
                        @csrf
                        <input type="hidden" name="case_id" value="{{ $case->id }}">

                        <div class="row mb-4">
                            <div class="col-md-4">
                                <label class="form-label fw-bold text-secondary">Date</label>
                                <input type="date" name="date" class="form-control" value="{{ old('date', $physicalGeneral['date'] ?? '') }}">
                            </div>
                        </div>

                        <h5 class="text-primary border-bottom pb-1">PHYSICAL GENERALS</h5>
                        <div class="row g-3">
                            @php
                                $physicalFields = [
                                    'appetite', 'hunger', 'thermals', 'thirst',
                                    'cravings', 'aversions', 'bladder', 'bowels',
                                    'perspiration', 'sleep', 'sleep_position',
                                    'sensitivity', 'tongue', 'sun_aggravation'
                                ];
                            @endphp
                            @foreach($physicalFields as $field)
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">{{ ucwords(str_replace('_', ' ', $field)) }}</label>
                                    <textarea name="physical[{{ $field }}]" class="form-control" rows="2">{{ old("physical.$field", $physicalGeneral[$field] ?? '') }}</textarea>
                                </div>
                            @endforeach
                        </div>

                        <hr class="my-4">
                        <h5 class="text-success border-bottom pb-1">MENTAL GENERALS / DISPOSITION</h5>
                        <div class="row g-3">
                            @php
                                $mentalFields = [
                                    'will', 'intellect', 'morals', 'speed_reaction',
                                    'fears', 'childhood', 'dreams', 'habits'
                                ];
                            @endphp
                            @foreach($mentalFields as $field)
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">{{ ucwords(str_replace('_', ' ', $field)) }}</label>
                                    <textarea name="mental[{{ $field }}]" class="form-control" rows="2">{{ old("mental.$field", $physicalGeneral[$field] ?? '') }}</textarea>
                                </div>
                            @endforeach
                        </div>

                        <div class="text-end mt-4">
                            <button type="submit" class="btn btn-success px-4">
                                Save Physical & Mental Details
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
