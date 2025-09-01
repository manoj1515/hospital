<?php $__env->startSection('content'); ?>
<div class="container-fluid content-inner mt-n5 py-0">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow rounded-4 border-0">
                <div class="card-header bg-light border-bottom d-flex justify-content-between">
                    <div>
                        <h4 class="card-title mb-0 text-primary">Follow-Up Details</h4>
                        <p class="mb-0">
                            <strong>Patient:</strong> <?php echo e($case->patient->name); ?> &nbsp;
                            <strong>Doctor:</strong> <?php echo e($case->doctor->name ?? '-'); ?> &nbsp;
                            <strong class="text-danger">Case No: CASE-<?php echo e($case->id); ?></strong>
                        </p>
                    </div>
                    <a class="btn btn-outline-primary btn-sm" href="<?php echo e(route('admin.patient.cases.report')); ?>">
                        ← Back to Reports
                    </a>
                </div>

                <div class="card-body">
                    
					<?php if(!empty($followupGeneral)): ?>
                    <?php if(count($followupGeneral)): ?>
                    <h5 class="text-success mb-3">Previous Follow-Ups</h5>
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered">
                            <thead>
                                <tr class="table-light">
                                    <th style="width: 150px;">Date</th>
                                    <th>Observations</th>
                                    <th>Treatment</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $followupGeneral; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td> <?php echo e(isset($f['date']) ? \Carbon\Carbon::parse($f['date'])->format('d-m-Y') : '-'); ?></td>
                                    <td><?php echo e($f['observation'] ?? '-'); ?></td>
                                    <td><?php echo e($f['treatment'] ?? '-'); ?></td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?> <?php endif; ?>

                    
                    <h5 class="text-primary mb-3">Add New Follow-Up</h5>
                    <form action="<?php echo e(route('admin.patient.cases.storeFollowup')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="case_id" value="<?php echo e($case->id); ?>">

                        <div class="row mb-3">
                            <div class="col-md-2">
                                <label class="fw-bold text-secondary mb-1">Date</label>
                                <input type="date" name="date" class="form-control" required>
                            </div>

                            <div class="col-md-5">
                                <label class="fw-bold text-secondary mb-1">Clinical Observations</label>
                                <textarea name="observation" class="form-control" rows="4" placeholder="Enter clinical observations" required></textarea>
                            </div>

                            <div class="col-md-5">
                                <label class="fw-bold text-secondary mb-1">Treatment</label>
                                <textarea name="treatment" class="form-control" rows="4" placeholder="Enter treatment advised" required></textarea>
                            </div>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-success px-4">Save Follow-Up</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home3/richcmhu/app.richcarehomeopathy.in/resources/views/admin/patients/case-records/followup.blade.php ENDPATH**/ ?>