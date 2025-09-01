<?php $__env->startSection('content'); ?>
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
    
    <div class="print-header">
        <img src="<?php echo e(asset('assets/images/RCH_Logo.png')); ?>" alt="Logo">
        <div class="print-title">Patient Case Report</div>
    </div>

    
    <div class="top-info">
        <div><strong>Case ID:</strong> <?php echo e($case->id); ?></div>
        <div><strong>Date:</strong> <?php echo e(\Carbon\Carbon::parse($case->date)->format('d-m-Y')); ?></div>
    </div>

    
    <div class="section-heading">Patient Details</div>
    <?php $pd = is_array($case->patient_detail)
        ? $case->patient_detail
        : json_decode($case->patient_detail, true) ?? [];
     ?>
    <div class="field-group"><span class="field-label">Name:</span> <span class="field-value"><?php echo e($pd['name'] ?? '-'); ?></span></div>
    <div class="field-group"><span class="field-label">Phone:</span> <span class="field-value"><?php echo e($pd['phone'] ?? '-'); ?></span></div>
    <div class="field-group"><span class="field-label">Age:</span> <span class="field-value"><?php echo e($pd['age'] ?? '-'); ?> Years</span></div>
    <div class="field-group"><span class="field-label">Alternate Phone:</span> <span class="field-value"><?php echo e($pd['altphone'] ?? '-'); ?></span></div>
    <div class="field-group"><span class="field-label">Occupation:</span> <span class="field-value"><?php echo e($pd['occupation'] ?? '-'); ?></span></div>
    <div class="field-group"><span class="field-label">Marital Status:</span> <span class="field-value"><?php echo e($pd['marital'] ?? '-'); ?></span></div>
    <div class="field-group"><span class="field-label">Address:</span> <span class="field-value"><?php echo e($pd['address'] ?? '-'); ?></span></div>

    
    <div class="section-heading">Presenting Complaints</div>
    <?php
        $diagInvs = is_string($case->diagnosis_and_investigations)
            ? json_decode($case->diagnosis_and_investigations, true)
            : ($case->diagnosis_and_investigations ?? []);
    ?>
    <?php $__empty_1 = true; $__currentLoopData = $diagInvs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="field-group"><span class="field-label">Diagnosis:</span> <span class="field-value"><?php echo e($item['diagnosis'] ?? '-'); ?></span></div>
        <div class="field-group"><span class="field-label">Investigation:</span> <span class="field-value"><?php echo e($item['investigation'] ?? '-'); ?></span></div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="field-group"><span class="field-label">Diagnosis:</span> <span class="field-value">-</span></div>
    <?php endif; ?>

    
    <div class="section-heading">Past Treatment History</div>
    <div class="field-value"><?php echo e($case->past_treatment_history ?? '-'); ?></div>

    
    <div class="section-heading">Menstrual and Obstetric History</div>
    <div class="field-group"><span class="field-label">Menstrual History:</span> <span class="field-value"><?php echo e($case->menstrual_history ?? '-'); ?></span></div>
    <div class="field-group"><span class="field-label">Obstetric History:</span> <span class="field-value"><?php echo e($case->obstetric_history ?? '-'); ?></span></div>

    
    <div class="section-heading">Family History</div>
    <div class="field-group"><span class="field-label">Father (F):</span> <span class="field-value"><?php echo e($case->fh_f ?? '-'); ?></span></div>
    <div class="field-group"><span class="field-label">Mother (M):</span> <span class="field-value"><?php echo e($case->fh_m ?? '-'); ?></span></div>
    <div class="field-group"><span class="field-label">Paternal Side:</span> <span class="field-value"><?php echo e($case->fh_paternal ?? '-'); ?></span></div>
    <div class="field-group"><span class="field-label">Maternal Side:</span> <span class="field-value"><?php echo e($case->fh_maternal ?? '-'); ?></span></div>

    
    <div class="section-heading">Physical Exam</div>
    <div class="field-group"><span class="field-label">Appearance:</span> <span class="field-value"><?php echo e($case->physical_appearance ?? '-'); ?></span></div>
<?php
    $vitals = is_array($case->vitals)
        ? $case->vitals
        : json_decode($case->vitals, true) ?? [];
?>
    <div class="field-group"><span class="field-label">BP:</span> <span class="field-value"><?php echo e($vitals['bp'] ?? '-'); ?></span></div>
    <div class="field-group"><span class="field-label">Weight:</span> <span class="field-value"><?php echo e($vitals['weight'] ?? '-'); ?></span></div>
    <div class="field-group"><span class="field-label">Height:</span> <span class="field-value"><?php echo e($vitals['height'] ?? '-'); ?></span></div>
    <div class="field-group"><span class="field-label">Temp:</span> <span class="field-value"><?php echo e($vitals['temp'] ?? '-'); ?></span></div>

    <div class="field-group"><span class="field-label">General Exam:</span> <span class="field-value"><?php echo e($case->general_physical_exam ?? '-'); ?></span></div>
    <div class="field-group"><span class="field-label">Local Exam:</span> <span class="field-value"><?php echo e($case->local_exam ?? '-'); ?></span></div>

    
    <div class="section-heading">Differential Diagnosis of Remedies</div>
    <?php
        $remedies = is_string($case->remedies) ? json_decode($case->remedies, true) : ($case->remedies ?? []);
    ?>
    <?php $__empty_1 = true; $__currentLoopData = $remedies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="field-group"><span class="field-label">Remedy:</span> <span class="field-value"><?php echo e($r); ?></span></div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="field-group"><span class="field-label">Remedy:</span> <span class="field-value">-</span></div>
    <?php endif; ?>

    
    <div class="section-heading">Doctor Comments</div>
    <div class="field-value"><?php echo e($case->doctor_comments ?? '-'); ?></div>

    <div class="text-end no-print mt-4">
        <button class="btn btn-primary" onclick="window.print()">🖨️ Print</button>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home3/richcmhu/app.richcarehomeopathy.in/resources/views/admin/patients/case-records/view.blade.php ENDPATH**/ ?>