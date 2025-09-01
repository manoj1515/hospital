<div class="row">
    <div class="col-md-6 mb-2"><strong>Patient:</strong> {{ $appointment->patient->name ?? '-' }}</div>
    <div class="col-md-6 mb-2"><strong>Doctor:</strong> {{ $appointment->doctor->name ?? '-' }}</div>
    <div class="col-md-6 mb-2">
        <strong>Date:</strong> {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d-m-Y') }}
    </div>
    <div class="col-md-6 mb-2">
        <strong>Time Slot:</strong> {{ $appointment->time_slot ?? '-' }}
    </div>
    <div class="col-md-6 mb-2"><strong>Visit Type:</strong> {{ $appointment->visit->name ?? '-' }}</div>
    <div class="col-md-6 mb-2"><strong>Status:</strong> {{ $appointment->status ?? '-' }}</div>
    <div class="col-md-12 mb-2"><strong>Description:</strong><br>{{ $appointment->notes ?? '-' }}</div>
    <div class="col-md-6 mb-2">
        <strong>Amount:</strong> ₹{{ number_format($appointment->payment->amount ?? 0, 2) }}
    </div>
    <div class="col-md-6 mb-2"><strong>Bill Status:</strong> {{ $appointment->payment->status ?? 'Unpaid' }}</div>
</div>
