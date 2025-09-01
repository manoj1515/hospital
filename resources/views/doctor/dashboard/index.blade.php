@extends('layouts.app')
@section('content')
<div class="container-fluid content-inner py-0">
     <div class="row">
        <div class="col-md-12 mb-3 d-flex justify-content-end">
            @if(auth()->user()->role === 'doctor')
                <a href="{{ route('doctor.dashboard.export') }}" class="btn btn-success">
                    Export Excel Data
                </a>
            @endif
        </div>

    <div class="row">
        <!-- Today Appointments -->
        <div class="col-md-12">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    Today's Appointments
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Patient</th>
                                <th>Doctor</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse(($todayAppointments ?? []) as $key => $appointment)
                                <tr>
                                    <td>{{ $key+1 }}</td>
                                    <td>
                                        {{ $appointment->patient->name ?? 'N/A' }} <br>
                                        <small>{{ $appointment->patient->phone ?? '' }}</small>
                                    </td>
                                    <td>{{ $appointment->doctor->name ?? 'N/A' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d M Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">No appointments today</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Upcoming Appointments -->
        <!-- <div class="col-md-12">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-success text-white">
                    Upcoming Appointments
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Patient</th>
                                <th>Doctor</th>
                                <th>Date</th>
                                <th>Feedback / Reason</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse(($upcomingAppointments ?? []) as $key => $appointment)
                                <tr>
                                    <td>{{ $key+1 }}</td>
                                    <td>
                                        {{ $appointment->patient->name ?? 'N/A' }} <br>
                                        <small>{{ $appointment->patient->phone ?? '' }}</small>
                                    </td>
                                    <td>{{ $appointment->doctor->name ?? 'N/A' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d M Y') }}</td>
                                    <td>
                                        <input type="text" name="feedback[{{ $appointment->id }}]"
                                               class="form-control"
                                               placeholder="Enter reason if not visiting">
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">No upcoming appointments</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div> -->
        <!-- Upcoming Appointments -->
<div class="col-md-12">
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-success text-white">
            Upcoming Appointments
        </div>
        <div class="card-body table-responsive">

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Date</th>
                        <th>Future Date</th>
                        <th>Feedback / Reason</th>
                         <th>Action</th>
                         <th>Postpone</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(($upcomingAppointments ?? []) as $key => $appointment)
                        <tr>
                            <td>{{ $key+1 }}</td>
                            <td>
                                {{ $appointment->patient->name ?? 'N/A' }} <br>
                                <small>{{ $appointment->patient->phone ?? '' }}</small>
                            </td>
                            <td>{{ $appointment->doctor->name ?? 'N/A' }}</td>
                            <td>{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d M Y') }}
                               
                            </td>
                        <td><!-- Postpone Form (date + button inline) -->
                            <form action="{{ route('appointments.postpone') }}" method="POST" class="d-flex align-items-center">
                                @csrf
                                <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
                                <input type="date" name="new_date" class="form-control form-control-sm me-2" required>
                                <button type="submit" class="btn btn-sm btn-success">Future Date</button>
                            </form></td>

                            <td>
                                <form action="{{ route('appointments.feedback') }}" method="POST" class="d-flex">
                                    @csrf
                                    <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
                                    <input type="text"
                                           name="feedback"
                                           class="form-control me-2"
                                           value="{{ $appointment->feedback ?? '' }}"
                                           placeholder="Enter reason...">
                                    <button type="submit" class="btn btn-sm btn-primary">Save</button>
                                </form>
                               
                                
                            </td>
                            <td>
                                {{ $appointment->feedback ?? '-' }}
                            </td>
                            <td>
                                <!-- Delete/Postpone button -->
                                <form action="{{ route('appointments.delete') }}" method="POST" onsubmit="return confirm('Are you sure you want to postpond this appointment?');">
                                    @csrf
                                    <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
                                    <button type="submit" class="btn btn-sm btn-danger">postpond</button>
                                </form>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">No upcoming appointments</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

    </div>

</div>
@endsection
