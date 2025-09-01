<?php $__env->startSection('content'); ?>
<div class="container-fluid content-inner mt-n5 py-0">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h4 class="card-title">Add Prescription</h4>
                    </div>
                    <a class="btn btn-secondary" href="<?php echo e(route('admin.prescription.index')); ?>">Back to Prescriptions</a>
                </div>

                <div class="card-body">
                    <form action="<?php echo e(route('admin.prescription.store')); ?>" method="POST">
    <?php echo csrf_field(); ?>
    <div class="row">
        <!-- BASIC INFO -->
        <div class="col-md-6">
            <div class="card border">
                <div class="card-header border-bottom d-flex align-items-center">
                    <i class="bi bi-info-circle-fill text-primary me-2"></i>
                    <h5 class="mb-0">BASIC INFORMATION</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Date <span class="text-danger">*</span></label>
                        <input type="date" name="date" class="form-control" value="<?php echo e(old('date', date('Y-m-d'))); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Doctor <span class="text-danger">*</span></label>
                        <select name="doctor_id" class="form-select">
                            <option value="">Select Doctor</option>
                            <?php $__currentLoopData = $doctors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doctor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($doctor->id); ?>"><?php echo e($doctor->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Patient <span class="text-danger">*</span></label>
                        <select name="patient_id" class="form-select">
                            <option value="">Select Patient</option>
                            <?php $__currentLoopData = $patients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $patient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($patient->id); ?>"><?php echo e($patient->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">History</label>
                        <textarea name="history" class="form-control"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Advice</label>
                        <textarea name="advice" class="form-control"></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- MEDICINE INFO -->
        <div class="col-md-6">
            <div class="card border">
                <div class="card-header border-bottom d-flex align-items-center">
                    <i class="bi bi-capsule-pill text-danger me-2"></i>
                    <h5 class="mb-0">MEDICINE INFORMATION</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Select Medicines</label>
                        <select name="medicines[]" id="medicines" class="form-select" multiple>
                            <?php $__currentLoopData = $all_medicines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $medicine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($medicine->id); ?>" data-name="<?php echo e($medicine->name); ?>"><?php echo e($medicine->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div id="medicine-details-wrapper">
                        <!-- JS can dynamically insert dosage/timing here -->
                    </div>
                    <div class="d-flex justify-content-between mt-4">
                        <button type="submit" class="btn btn-primary">Submit</button>
                        <a href="#" onclick="window.print()" class="btn btn-outline-primary">
                            <i class="bi bi-printer"></i> Print
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php $__env->startPush('scripts'); ?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function () {
            $('#medicines').select2({ placeholder: 'Select Medicines', width: '100%' });

            const wrapper = $('#medicine-details-wrapper');

            function renderMedicineDetail(medicineId, medicineName) {
                return `
                <div class="card p-2 mb-2 medicine-detail" data-id="${medicineId}">
                    <input type="hidden" name="medicine_ids[]" value="${medicineId}">
                    <div class="row">
                            <div class="col-md-6">
                                <label class="form-label text-secondary">Medicine</label>
                                <input type="text" class="form-control" value="${medicineName}" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-secondary">Dosage</label>
                                <input type="text" name="medicine_details[${medicineId}][dosage]" class="form-control" placeholder="100 mg">
                            </div>
                    </div>
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label text-secondary">Frequency</label>
                                <input type="text" name="medicine_details[${medicineId}][frequency]" class="form-control" placeholder="1+0+1">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-secondary">Days</label>
                                <input type="text" name="medicine_details[${medicineId}][days]" class="form-control" placeholder="7 days">
                            </div>
                        </div>
                        <div class="row">
                        <div class="col">
                            <label class="form-label text-secondary">Instructions</label>
                            <textarea name="medicine_details[${medicineId}][instructions]" class="form-control" rows="2" placeholder="Instructions"></textarea>
                        </div>

                </div>`;
            }

            $('#medicines').on('change', function () {
                const selected = $(this).val();
                const existing = [];

                wrapper.find('.medicine-detail').each(function () {
                    const id = $(this).data('id').toString();
                    if (!selected.includes(id)) {
                        $(this).remove();
                    } else {
                        existing.push(id);
                    }
                });

                $('#medicines option:selected').each(function () {
                    const id = $(this).val();
                    const name = $(this).data('name');

                    if (!existing.includes(id)) {
                        wrapper.append(renderMedicineDetail(id, name));
                    }
                });
            });
        });
    </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home3/richcmhu/app.richcarehomeopathy.in/resources/views/admin/prescriptions/create.blade.php ENDPATH**/ ?>