<?php

namespace App\Exports;

use App\Models\Appointment;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class DashboardExport implements FromCollection, WithHeadings
{
    protected $hospitalId;

    public function __construct($hospitalId)
    {
        $this->hospitalId = $hospitalId;
    }

    public function collection()
    {
        return Appointment::with('patient', 'doctor')
            ->where('hospital_id', $this->hospitalId)
            ->get()
            ->map(function ($appointment) {
                return [
                    'Patient Name'   => $appointment->patient->name ?? 'N/A',
                    'Patient Phone'  => $appointment->patient->phone ?? 'N/A',
                    'Doctor Name'    => $appointment->doctor->name ?? 'N/A',
                    'Date'           => $appointment->appointment_date,
                    'Feedback'       => $appointment->feedback ?? '',
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Patient Name',
            'Patient Phone',
            'Doctor Name',
            'Date',
            'Feedback',
        ];
    }
}
