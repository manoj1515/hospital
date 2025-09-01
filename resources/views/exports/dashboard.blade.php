<table>
    <tr><th colspan="4">Dashboard Summary</th></tr>
    <tr><td>Total Appointments</td><td>{{ $totalAppointments }}</td></tr>
    <tr><td>Total Doctors</td><td>{{ $totalDoctors }}</td></tr>
    <tr><td>Total Patients</td><td>{{ $totalPatients }}</td></tr>
    <tr><td>Total Case Records</td><td>{{ $totalCaseRecords }}</td></tr>
</table>

<br>

<table>
    <tr><th colspan="4">Today's Appointments</th></tr>
    <tr>
        <th>#</th><th>Patient</th><th>Doctor</th><th>Date</th>
    </tr>
    @foreach($todayAppointments as $key => $appointment)
    <tr>
        <td>{{ $key+1 }}</td>
        <td>{{ $appointment->patient->name ?? 'N/A' }}</td>
        <td>{{ $appointment->doctor->name ?? 'N/A' }}</td>
        <td>{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d M Y') }}</td>
    </tr>
    @endforeach
</table>

<br>

<table>
    <tr><th colspan="4">Upcoming Appointments</th></tr>
    <tr>
        <th>#</th><th>Patient</th><th>Doctor</th><th>Date</th>
    </tr>
    @foreach($upcomingAppointments as $key => $appointment)
    <tr>
        <td>{{ $key+1 }}</td>
        <td>{{ $appointment->patient->name ?? 'N/A' }}</td>
        <td>{{ $appointment->doctor->name ?? 'N/A' }}</td>
        <td>{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d M Y') }}</td>
    </tr>
    @endforeach
</table>
