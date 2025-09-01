@extends('layouts.app')

@section('content')
<div class="container-fluid content-inner mt-n5 py-0">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow rounded-4 border-0">
                <div class="card-header bg-light border-bottom d-flex justify-content-between">
                    <div>
                        <h4 class="card-title mb-0 text-primary">Follow-Up Details</h4>
                        <p class="mb-0">
                            <strong>Patient:</strong> {{ $case->patient->name }} &nbsp;
                            <strong>Doctor:</strong> {{ $case->doctor->name ?? '-' }} &nbsp;
                            <strong class="text-danger">Case No: CASE-{{ $case->id }}</strong>
                        </p>
                    </div>
                    <a class="btn btn-outline-primary btn-sm" href="{{ route('admin.patient.cases.report') }}">
                        ← Back to Reports
                    </a>
                </div>

                <div class="card-body">
                    {{-- Existing follow-ups --}}
					@if(!empty($followupGeneral))
                    @if(count($followupGeneral))
                    <h5 class="text-success mb-3">Previous Follow-Ups</h5>
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered">
                            <thead>
                                <tr class="table-light">
                                    <th style="width: 150px;">Date</th>
                                    <th>Observations</th>
                                    <th>Treatment</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($followupGeneral as $f)
                                <tr>
                                    <td> {{ isset($f['date']) ? \Carbon\Carbon::parse($f['date'])->format('d-m-Y') : '-' }}</td>
                                    <td>{{ $f['observation'] ?? '-' }}</td>
                                    <td>{{ $f['treatment'] ?? '-' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif @endif

                    {{-- Add new follow-up --}}
                    <h5 class="text-primary mb-3">Add New Follow-Up</h5>
                    <form action="{{ route('admin.patient.cases.storeFollowup') }}" method="POST">
                        @csrf
                        <input type="hidden" name="case_id" value="{{ $case->id }}">

                        <div class="row mb-3">
                            <div class="col-md-2">
                                <label class="fw-bold text-secondary mb-1">Date</label>
                                <input type="date" name="date" class="form-control" required>
                            </div>

                            <div class="col-md-5">
                                <label class="fw-bold text-secondary mb-1">Clinical Observations</label>
                                <textarea name="observation" class="form-control" rows="4" placeholder="Enter clinical observations" required></textarea>
                            </div>

                            <div class="col-md-5">
                                <label class="fw-bold text-secondary mb-1">Treatment</label>
                                <textarea name="treatment" class="form-control" rows="4" placeholder="Enter treatment advised" required></textarea>
                            </div>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-success px-4">Save Follow-Up</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
