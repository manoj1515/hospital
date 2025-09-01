@extends('layouts.app')

@section('content')
<style>
    @media print {
        body * {
            visibility: hidden !important;
        }
        #printSection, #printSection * {
            visibility: visible !important;
        }
        #printSection {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            padding: 20px;
        }
        .no-print {
            display: none !important;
        }
    }

    .print-wrapper {
        background: #fff;
        padding: 25px;
        max-width: 950px;
        margin: 0 auto;
        color: #000;
        font-family: 'Segoe UI', sans-serif;
    }

    .print-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .print-header img {
        height: 60px;
    }

    .print-title {
        font-size: 22px;
        font-weight: bold;
        text-align: right;
        flex: 1;
    }

    .top-info {
        display: flex;
        justify-content: flex-end;
        gap: 30px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .section-heading {
        font-size: 18px;
        font-weight: 600;
        border-bottom: 1px solid #ccc;
        margin-top: 20px;
        margin-bottom: 10px;
        padding-bottom: 5px;
    }

    .field-group {
        margin-bottom: 8px;
    }

    .field-label {
        font-weight: bold;
        display: inline-block;
        width: 200px;
    }

    .field-value {
        display: inline-block;
        min-width: 300px;
        border-bottom: 1px solid #ccc;
        padding: 1px 0;
    }
</style>

<div class="print-wrapper" id="printSection">
    {{-- Header --}}
    <div class="print-header">
        <img src="{{ asset('assets/images/RCH_Logo.png') }}" alt="Logo">
        <div class="print-title">Patient Case Report</div>
    </div>

    {{-- Top Info --}}
    <div class="top-info">
        <div><strong>Case ID:</strong> {{ $case->id }}</div>
        <div><strong>Date:</strong> {{ \Carbon\Carbon::parse($case->date)->format('d-m-Y') }}</div>
    </div>

    {{-- Personal Details --}}
    <div class="section-heading">Patient Details</div>
    @php $pd = is_array($case->patient_detail)
        ? $case->patient_detail
        : json_decode($case->patient_detail, true) ?? [];
     @endphp
    <div class="field-group"><span class="field-label">Name:</span> <span class="field-value">{{ $pd['name'] ?? '-' }}</span></div>
    <div class="field-group"><span class="field-label">Phone:</span> <span class="field-value">{{ $pd['phone'] ?? '-' }}</span></div>
    <div class="field-group"><span class="field-label">Age:</span> <span class="field-value">{{ $pd['age'] ?? '-' }} Years</span></div>
    <div class="field-group"><span class="field-label">Alternate Phone:</span> <span class="field-value">{{ $pd['altphone'] ?? '-' }}</span></div>
    <div class="field-group"><span class="field-label">Occupation:</span> <span class="field-value">{{ $pd['occupation'] ?? '-' }}</span></div>
    <div class="field-group"><span class="field-label">Marital Status:</span> <span class="field-value">{{ $pd['marital'] ?? '-' }}</span></div>
    <div class="field-group"><span class="field-label">Address:</span> <span class="field-value">{{ $pd['address'] ?? '-' }}</span></div>

    {{-- Diagnosis & Investigation --}}
    <div class="section-heading">Presenting Complaints</div>
    @php
        $diagInvs = is_string($case->diagnosis_and_investigations)
            ? json_decode($case->diagnosis_and_investigations, true)
            : ($case->diagnosis_and_investigations ?? []);
    @endphp
    @forelse ($diagInvs as $index => $item)
        <div class="field-group"><span class="field-label">Diagnosis:</span> <span class="field-value">{{ $item['diagnosis'] ?? '-' }}</span></div>
        <div class="field-group"><span class="field-label">Investigation:</span> <span class="field-value">{{ $item['investigation'] ?? '-' }}</span></div>
    @empty
        <div class="field-group"><span class="field-label">Diagnosis:</span> <span class="field-value">-</span></div>
    @endforelse

    {{-- Past Treatment History --}}
    <div class="section-heading">Past Treatment History</div>
    <div class="field-value">{{ $case->past_treatment_history ?? '-' }}</div>

    {{-- Menstrual & Obstetric --}}
    <div class="section-heading">Menstrual and Obstetric History</div>
    <div class="field-group"><span class="field-label">Menstrual History:</span> <span class="field-value">{{ $case->menstrual_history ?? '-' }}</span></div>
    <div class="field-group"><span class="field-label">Obstetric History:</span> <span class="field-value">{{ $case->obstetric_history ?? '-' }}</span></div>

    {{-- Family History --}}
    <div class="section-heading">Family History</div>
    <div class="field-group"><span class="field-label">Father (F):</span> <span class="field-value">{{ $case->fh_f ?? '-' }}</span></div>
    <div class="field-group"><span class="field-label">Mother (M):</span> <span class="field-value">{{ $case->fh_m ?? '-' }}</span></div>
    <div class="field-group"><span class="field-label">Paternal Side:</span> <span class="field-value">{{ $case->fh_paternal ?? '-' }}</span></div>
    <div class="field-group"><span class="field-label">Maternal Side:</span> <span class="field-value">{{ $case->fh_maternal ?? '-' }}</span></div>

    {{-- Physical & Vitals --}}
    <div class="section-heading">Physical Exam</div>
    <div class="field-group"><span class="field-label">Appearance:</span> <span class="field-value">{{ $case->physical_appearance ?? '-' }}</span></div>
@php
    $vitals = is_array($case->vitals)
        ? $case->vitals
        : json_decode($case->vitals, true) ?? [];
@endphp
    <div class="field-group"><span class="field-label">BP:</span> <span class="field-value">{{ $vitals['bp'] ?? '-' }}</span></div>
    <div class="field-group"><span class="field-label">Weight:</span> <span class="field-value">{{ $vitals['weight'] ?? '-' }}</span></div>
    <div class="field-group"><span class="field-label">Height:</span> <span class="field-value">{{ $vitals['height'] ?? '-' }}</span></div>
    <div class="field-group"><span class="field-label">Temp:</span> <span class="field-value">{{ $vitals['temp'] ?? '-' }}</span></div>

    <div class="field-group"><span class="field-label">General Exam:</span> <span class="field-value">{{ $case->general_physical_exam ?? '-' }}</span></div>
    <div class="field-group"><span class="field-label">Local Exam:</span> <span class="field-value">{{ $case->local_exam ?? '-' }}</span></div>

    {{-- Remedies --}}
    <div class="section-heading">Differential Diagnosis of Remedies</div>
    @php
        $remedies = is_string($case->remedies) ? json_decode($case->remedies, true) : ($case->remedies ?? []);
    @endphp
    @forelse($remedies as $r)
        <div class="field-group"><span class="field-label">Remedy:</span> <span class="field-value">{{ $r }}</span></div>
    @empty
        <div class="field-group"><span class="field-label">Remedy:</span> <span class="field-value">-</span></div>
    @endforelse

    {{-- Doctor Comments --}}
    <div class="section-heading">Doctor Comments</div>
    <div class="field-value">{{ $case->doctor_comments ?? '-' }}</div>

    <div class="text-end no-print mt-4">
        <button class="btn btn-primary" onclick="window.print()">🖨️ Print</button>
    </div>
</div>
@endsection
