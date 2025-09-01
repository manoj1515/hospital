<?php $__env->startSection('content'); ?>
<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background: #fff;
        color: #000;
    }

    .print-wrapper {
        max-width: 800px;
        margin: 0 auto;
        padding: 20px;
        background: #fff;
    }

    .print-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 10px;
    }

    .print-header img {
        height: 60px;
    }

    .print-title {
        font-size: 24px;
        font-weight: bold;
        text-align: right;
        flex: 1;
        padding-left: 20px;
    }

    .top-info {
        display: flex;
        justify-content: flex-end;
        gap: 30px;
        margin-bottom: 10px;
        font-size: 14px;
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

    .section-heading {
        margin: 20px 0 10px;
        font-size: 18px;
        font-weight: 600;
        border-bottom: 1px solid #999;
        padding-bottom: 4px;
    }

    @media print {
        body * {
            visibility: hidden;
        }

        #printSection, #printSection * {
            visibility: visible;
        }

        #printSection {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }

        .no-print {
            display: none !important;
        }
    }
</style>

<div class="print-wrapper" id="printSection">

    <div class="print-header">
        <img src="<?php echo e(asset('assets/images/RCH_Logo.png')); ?>" alt="Logo">
        <div class="print-title">Patient Profile</div>
    </div>

    <div class="top-info">
        <div><strong>Case ID:</strong> ____________</div>
        <div><strong>Date:</strong> ____________</div>
    </div>

    <div class="section-heading">Personal Details</div>
    <div class="field-group"><span class="field-label">Name:</span> <span class="field-value"><?php echo e($patient->name); ?></span></div>
    <div class="field-group"><span class="field-label">Email:</span> <span class="field-value"><?php echo e($patient->email); ?></span></div>
    <div class="field-group"><span class="field-label">Phone:</span> <span class="field-value"><?php echo e($patient->phone); ?></span></div>
    <div class="field-group"><span class="field-label">Alternate Phone:</span> <span class="field-value"><?php echo e(optional($patient->detail)->alternate_phone); ?></span></div>
    <div class="field-group"><span class="field-label">DOB:</span> <span class="field-value"><?php echo e(optional($patient->detail)->dob ? \Carbon\Carbon::parse($patient->detail->dob)->format('d-m-Y') : ''); ?></span></div>
    <div class="field-group"><span class="field-label">National ID:</span> <span class="field-value"><?php echo e(optional($patient->detail)->nationalid); ?></span></div>
    <div class="field-group"><span class="field-label">Gender:</span> <span class="field-value"><?php echo e(optional($patient->detail)->gender); ?></span></div>
    <div class="field-group"><span class="field-label">Marital Status:</span> <span class="field-value"><?php echo e(optional($patient->detail)->marital_status); ?></span></div>
    <div class="field-group"><span class="field-label">Occupation:</span> <span class="field-value"><?php echo e(optional($patient->detail)->occupation); ?></span></div>

    <div class="section-heading">Medical Profile</div>
    <div class="field-group"><span class="field-label">Blood Group:</span> <span class="field-value"><?php echo e(optional($patient->detail)->blood_group); ?></span></div>
    <div class="field-group"><span class="field-label">Height (cm):</span> <span class="field-value"><?php echo e(optional($patient->detail)->height); ?></span></div>
    <div class="field-group"><span class="field-label">Weight (kg):</span> <span class="field-value"><?php echo e(optional($patient->detail)->weight); ?></span></div>
    <div class="field-group"><span class="field-label">Allergies:</span> <span class="field-value"><?php echo e(optional($patient->detail)->allergies); ?></span></div>
    <div class="field-group"><span class="field-label">Medical History:</span> <span class="field-value"><?php echo e(optional($patient->detail)->medical_history); ?></span></div>
    <div class="field-group"><span class="field-label">Doctor:</span> <span class="field-value"><?php echo e($patient->doctor->name ?? '-'); ?></span></div>

    <div class="section-heading">Contact & Emergency</div>
    <div class="field-group"><span class="field-label">Address:</span> <span class="field-value"><?php echo e($patient->address); ?></span></div>
    <div class="field-group"><span class="field-label">Emergency Name:</span> <span class="field-value"><?php echo e(optional($patient->detail)->emergency_contact_person); ?></span></div>
    <div class="field-group"><span class="field-label">Emergency Contact:</span> <span class="field-value"><?php echo e(optional($patient->detail)->emergency_contact); ?></span></div>

    <div class="section-heading">Case Plan</div>
    <div class="field-group"><span class="field-label">Case Plan:</span> <span class="field-value"><?php echo e(optional($patient->detail->case_plan)->plan_name ?? '-'); ?></span></div>
    <div class="field-group"><span class="field-label">Valid Until:</span> <span class="field-value"><?php echo e(optional($patient->detail)->plan_valid_until ?? '-'); ?></span></div>

    <div class="section-heading">Referral Source</div>
    <div class="field-group"><span class="field-label">Referred By:</span> <span class="field-value"><?php echo e(optional($patient->detail)->referred_by ?? '-'); ?></span></div>
    <div class="field-group"><span class="field-label">Referral Patient:</span> <span class="field-value"><?php echo e(optional($patient->detail)->reference_patient ?? '-'); ?></span></div>

    

    <div class="mt-4 text-end no-print">
        <button class="btn btn-primary" onclick="window.print()">🖨️ Print</button>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home3/richcmhu/app.richcarehomeopathy.in/resources/views/admin/patients/show.blade.php ENDPATH**/ ?>