<?php $__env->startSection('content'); ?>
<div class="container-fluid content-inner mt-n5 py-0">
    <div class="row">
        <div class="col-12">
            <div class="card shadow rounded-4 border-0">
                <div class="card-header bg-light border-bottom">
                    <h4 class="card-title text-primary mb-1">Physical & Mental General Examination</h4>
                    <p class="mb-0">
                        <span class="fw-bold">Patient:</span> <?php echo e($case->patient->name); ?> &nbsp;&nbsp;
                        <span class="fw-bold">Doctor:</span> <?php echo e($case->doctor->name ?? '-'); ?> &nbsp;&nbsp;
                        <span class="fw-bold text-danger">Case No: CASE-<?php echo e($case->id); ?></span>
                    </p>
                </div>

                <div class="card-body px-4 py-3">
                    <form action="<?php echo e(route('admin.patient.cases.storePhysicalGeneral')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="case_id" value="<?php echo e($case->id); ?>">

                        <div class="row mb-4">
                            <div class="col-md-4">
                                <label class="form-label fw-bold text-secondary">Date</label>
                                <input type="date" name="date" class="form-control" value="<?php echo e(old('date', $physicalGeneral['date'] ?? '')); ?>">
                            </div>
                        </div>

                        <h5 class="text-primary border-bottom pb-1">PHYSICAL GENERALS</h5>
                        <div class="row g-3">
                            <?php
                                $physicalFields = [
                                    'appetite', 'hunger', 'thermals', 'thirst',
                                    'cravings', 'aversions', 'bladder', 'bowels',
                                    'perspiration', 'sleep', 'sleep_position',
                                    'sensitivity', 'tongue', 'sun_aggravation'
                                ];
                            ?>
                            <?php $__currentLoopData = $physicalFields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold"><?php echo e(ucwords(str_replace('_', ' ', $field))); ?></label>
                                    <textarea name="physical[<?php echo e($field); ?>]" class="form-control" rows="2"><?php echo e(old("physical.$field", $physicalGeneral[$field] ?? '')); ?></textarea>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>

                        <hr class="my-4">
                        <h5 class="text-success border-bottom pb-1">MENTAL GENERALS / DISPOSITION</h5>
                        <div class="row g-3">
                            <?php
                                $mentalFields = [
                                    'will', 'intellect', 'morals', 'speed_reaction',
                                    'fears', 'childhood', 'dreams', 'habits'
                                ];
                            ?>
                            <?php $__currentLoopData = $mentalFields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold"><?php echo e(ucwords(str_replace('_', ' ', $field))); ?></label>
                                    <textarea name="mental[<?php echo e($field); ?>]" class="form-control" rows="2"><?php echo e(old("mental.$field", $physicalGeneral[$field] ?? '')); ?></textarea>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>

                        <div class="text-end mt-4">
                            <button type="submit" class="btn btn-success px-4">
                                Save Physical & Mental Details
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home3/richcmhu/app.richcarehomeopathy.in/resources/views/admin/patients/case-records/physical-general.blade.php ENDPATH**/ ?>