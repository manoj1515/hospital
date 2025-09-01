@extends('layouts.appdoctor')

@section('content')

<style>
    .tab-content .card {
        border: none;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }

    .info-title {
        color: #555;
        font-weight: 600;
        margin-bottom: 6px;
    }

   
    .tab-pane h5 {
        font-size: 18px;
        margin-top: 25px;
        color: #0d6efd;
        border-bottom: 1px solid #dee2e6;
        padding-bottom: 8px;
    }

    .nav-tabs .nav-link {
        color: #495057;
        font-weight: 600;
    }

    .nav-tabs .nav-link.active {
        color: #fff;
        background-color: #0d6efd;
        border-color: #0d6efd #0d6efd #fff;
    }

    .profile-img {
        border-radius: 10px;
        object-fit: cover;
        border: 2px solid #dee2e6;
    }
</style>

<div class="conatiner-fluid content-inner mt-n5 py-0">

    {{-- Tabs Navigation --}}
    <ul class="nav nav-tabs mb-3" id="patientTabs" role="tablist">
        @foreach(['Basic', 'Appointments', 'Vital Signs', 'Prescription', 'Lab', 'Documents', 'Medical History'] as $tab)
            <li class="nav-item">
                <a class="nav-link {{ $loop->first ? 'active' : '' }}"
                   id="{{ Str::slug($tab) }}-tab"
                   data-bs-toggle="tab"
                   href="#{{ Str::slug($tab) }}"
                   role="tab">
                   {{ $tab }}
                </a>
            </li>
        @endforeach
    </ul>

    {{-- Tab Content --}}
    <div class="tab-content" id="patientTabContent">

        {{-- BASIC --}}
        <div class="tab-pane fade show active" id="basic" role="tabpanel" aria-labelledby="basic-tab">
            <div class="card p-4">
                <h5><i class="bi bi-person-circle"></i> Personal Details</h5>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <div class="info-title">Name</div>
                        <div class="info-value">{{ $patient->name }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-title">Email</div>
                        <div class="info-value">{{ $patient->email }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-title">Phone</div>
                        <div class="info-value">{{ $patient->phone }}</div>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <div class="info-title">Date of Birth</div>
                        <div class="info-value">{{ $patient->detail->dob ?? '-' }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-title">National ID</div>
                        <div class="info-value">{{ $patient->detail->nationalid ?? '-' }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-title">Gender</div>
                        <div class="info-value"></div>
                    </div>
                </div>

                <h5><i class="bi bi-heart-pulse text-danger"></i> Medical Profile</h5>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <div class="info-title">Blood Group</div>
                        <div class="info-value">{{ $patient->detail->blood_group ?? '-' }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-title">Height</div>
                        <div class="info-value">{{ $patient->detail->height ?? '-' }} cm</div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-title">Weight</div>
                        <div class="info-value">{{ $patient->detail->weight ?? '-' }} kg</div>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="info-title">Known Allergies</div>
                        <div class="info-value">{{ $patient->detail->allergies ?? '-' }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-title">Medical History</div>
                        <div class="info-value">{{ $patient->detail->medical_history ?? '-' }}</div>
                    </div>
                </div>

                <h5><i class="bi bi-person-lines-fill text-info"></i> Contact</h5>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="info-title">Address</div>
                        <div class="info-value">{{ $patient->address ?? '-' }}</div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-title">Emergency Contact Name</div>
                        <div class="info-value">{{ $patient->detail->emergency_contact_person ?? '-' }}</div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-title">Emergency Contact Number</div>
                        <div class="info-value">{{ $patient->detail->emergency_contact ?? '-' }}</div>
                    </div>
                </div>

                <h5><i class="bi bi-person-badge text-primary"></i> Assigned Doctor</h5>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <div class="info-title">Doctor</div>
                        <div class="info-value">{{ optional($patient->doctor)->name ?? 'N/A' }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-title">Photo</div>
                        <div class="info-value">
                            <img src="{{ $patient->photo ? asset('storage/' . $patient->photo) : asset('default-image.png') }}" class="profile-img" width="100" height="100">
                        </div>
                    </div>
                </div>
            </div>
        </div>
<div class="tab-pane fade" id="appointments" role="tabpanel" aria-labelledby="appointments-tab">
    <div class="table-responsive">
        <table id="appointmentsTable" class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Patient</th>
                    <th>Doctor</th>
                    <th>Date-Time</th>
                    <th>Visit Type</th>
                    <th>Status</th>
                    <th>Description</th>
                    <th>Amount</th>
                    <th>Bill Status</th>
                    <th>Action</th>
                </tr>
            </thead>
        </table>
    </div>
</div>
<div class="tab-pane fade" id="vital-signs" role="tabpanel" aria-labelledby="vital-signs-tab">
<div class="d-flex justify-content-between align-items-center my-2">
    <h5 class="text-primary mb-0">Vital Signs</h5>
    <button class="btn btn-sm btn-success" id="addVitalBtn" data-patient-id="{{ $patient->id }}">
        + Add Vital Sign
    </button>
</div>
    <div class="table-responsive">
     <table class="table table-bordered" id="vitalSignsTable">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Date</th>
               
                <th>BP (Sys/Dia)</th>
             
                <th>BMI</th>
                <th>Height (cm)</th>
                <th>Weight (kg)</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>@include('doctor.patients.partials.vital_modal') {{-- Modal --}}
    </div>
</div>

        {{-- Other Tabs --}}
        @foreach(['appointments',  'prescription', 'lab', 'documents', 'medical-history'] as $tab)
        <div class="tab-pane fade" id="{{ $tab }}" role="tabpanel" aria-labelledby="{{ $tab }}-tab">
            <div class="card p-4">
                <h5 class="mb-3">{{ ucwords(str_replace('-', ' ', $tab)) }}</h5>
                <div class="alert alert-info">No data available for {{ ucwords(str_replace('-', ' ', $tab)) }} yet.</div>
            </div>
        </div>
        @endforeach

    </div>
	
	
</div>
<!-- Appointment Modal -->
<div class="modal fade" id="appointmentModal" tabindex="-1" aria-labelledby="appointmentModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="appointmentModalLabel">Appointment Details</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="appointmentDetails">
        <!-- Content loaded by AJAX -->
        <div class="text-center py-5">Loading...</div>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="vitalViewModal" tabindex="-1" aria-labelledby="vitalViewModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content" id="vitalViewContent">
      <!-- Content from AJAX will be injected here -->
    </div>
  </div>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        var hash = window.location.hash;
        if (hash) {
            const tabTrigger = document.querySelector(`a[href="${hash}"]`);
            if (tabTrigger) {
                new bootstrap.Tab(tabTrigger).show();
            }
        }
    });
</script>

@endsection
@push('scripts')
<script>

$(document).ready(function() {
    $('#appointmentsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("doctor.patient.appointments.ajax", $patient->id) }}',
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'patient', name: 'patient.name' },
            { data: 'doctor', name: 'doctor.name' },
            { data: 'datetime', name: 'appointment_date' },
            { data: 'visit_type', name: 'visit.name' },
            { data: 'status', name: 'status' },
            { data: 'description', name: 'notes' },
            { data: 'amount', name: 'payment.amount' },
            { data: 'bill_status', name: 'payment.status' },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ]
    });
});

const BASE_URL = "{{ url('/') }}";

$(document).on('click', '.view-appointment', function (e) {
    e.preventDefault();
    var id = $(this).data('id');

    $('#appointmentDetails').html(`
        <div class="text-center text-muted py-5">
            <div class="spinner-border text-primary" role="status"></div>
            <div class="mt-2">Loading appointment details...</div>
        </div>
    `);
    $('#appointmentModal').modal('show');

    $.ajax({
        url: `${BASE_URL}/doctor/appointments/view/${encodeURIComponent(id)}`,
        type: 'GET',
        success: function (response) {
            $('#appointmentDetails').html(response);
        },
        error: function (xhr) {
            console.error(xhr);
            $('#appointmentDetails').html(`
                <div class="text-danger text-center py-5">
                    <i class="bi bi-exclamation-triangle"></i>
                    Failed to load details. Please try again.
                </div>
            `);
        }
    });
});




</script><script>
$(document).ready(function () {
    $('#vitalSignsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("doctor.patient.vitals", $patient->id) }}',
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'created_at', name: 'created_at' },
          
            { data: 'blood_pressure', name: 'blood_pressure', orderable: false, searchable: false },
           
         
            { data: 'bmi', name: 'bmi' },
            { data: 'height_cm', name: 'height_cm' },
            { data: 'weight_kg', name: 'weight_kg' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ]
    });
});


$(document).on('click', '.view-vital', function () {
    const id = $(this).data('id');
    $('#vitalViewContent').html('<div class="text-center p-4 text-muted">Loading...</div>');
    
    $.ajax({
        url: `${BASE_URL}/doctor/patient/vitals/${id}/show`,
        method: 'GET',
        success: function (res) {
            $('#vitalViewContent').html(res);
            $('#vitalViewModal').modal('show'); // 🔁 Make sure this ID matches your modal ID
        },
        error: function () {
            $('#vitalViewContent').html('<div class="text-danger p-4">Failed to load details.</div>');
        }
    });
});
$(document).on('click', '#addVitalBtn', function () {
    let patientId = $(this).data('patient-id');
    $('#vitalForm')[0].reset();
    $('#vital_id').val('');
    $('#patient_id').val(patientId);
    $('#vitalModal').modal('show');
});

$(document).on('click', '.edit-vital', function () {
    let id = $(this).data('id');
    $.get(`${BASE_URL}/doctor/patient/vitals/${id}/edit`, function (res) {
        $('#vital_id').val(res.id);
        $('#patient_id').val(res.patient_id);
        $('#heart_rate').val(res.heart_rate);
        $('#systolic_bp').val(res.systolic_bp);
        $('#diastolic_bp').val(res.diastolic_bp);
        $('#temperature').val(res.temperature);
        $('#oxygen_saturation').val(res.oxygen_saturation);
        $('#bmi').val(res.bmi);
        $('#height_cm').val(res.height_cm);
        $('#weight_kg').val(res.weight_kg);
        $('#vitalModal').modal('show');
    });
});

$('#vitalForm').on('submit', function (e) {
    e.preventDefault();
    let id = $('#vital_id').val();
    let url = id ? `${BASE_URL}/doctor/patient/vitals/${id}` : `${BASE_URL}/doctor/patient/vitals/store`;
    let method = id ? 'PUT' : 'POST';

    $.ajax({
        url: url,
        method: method,
        data: $('#vitalForm').serialize(),
        success: function () {
            $('#vitalModal').modal('hide');
            $('#VitalSignsTable').DataTable().ajax.reload();
        }
    });
});

$(document).on('click', '.delete-vital', function () {
    if (!confirm("Are you sure?")) return;
    let id = $(this).data('id');
    $.ajax({
        url: `${BASE_URL}/doctor/patient/vitals/${id}`,
        method: 'DELETE',
        data: { _token: "{{ csrf_token() }}" },
        success: function () {
            $('#VitalSignsTable').DataTable().ajax.reload();
        }
    });
});


</script>
@endpush