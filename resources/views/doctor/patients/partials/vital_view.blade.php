<table class="table table-bordered">
    <tr>
        <th>Date</th>
        <td>{{ \Carbon\Carbon::parse($vital->created_at)->format('d-m-Y') }}</td>
    </tr>
    <tr>
        <th>Heart Rate</th>
        <td>{{ $vital->heart_rate ?? '-' }} bpm</td>
    </tr>
    <tr>
        <th>Blood Pressure</th>
        <td>{{ $vital->systolic_bp }}/{{ $vital->diastolic_bp }}</td>
    </tr>
    <tr>
        <th>Temperature</th>
        <td>{{ $vital->temperature ?? '-' }} °C</td>
    </tr>
    <tr>
        <th>Oxygen Saturation</th>
        <td>{{ $vital->oxygen_saturation ?? '-' }}%</td>
    </tr>
    <tr>
        <th>BMI</th>
        <td>{{ $vital->bmi ?? '-' }}</td>
    </tr>
    <tr>
        <th>Height</th>
        <td>{{ $vital->height_cm ?? '-' }} cm</td>
    </tr>
    <tr>
        <th>Weight</th>
        <td>{{ $vital->weight_kg ?? '-' }} kg</td>
    </tr>
</table>
