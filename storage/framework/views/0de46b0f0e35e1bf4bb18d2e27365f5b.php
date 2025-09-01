<?php $__env->startSection('content'); ?>
<div class="container-fluid py-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Create Subscription Package</h5>
        </div>

        <div class="card-body">
            <?php if($errors->any()): ?>
                <div class="alert alert-danger">
                    <strong>Whoops!</strong> Please fix the following errors:
                    <ul class="mb-0">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?php echo e(route('superadmin.subscription_packages.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Package Name <span class="text-danger">*</span></label>
                        <input type="text" name="package_name" class="form-control" value="<?php echo e(old('package_name')); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Duration (Months) <span class="text-danger">*</span></label>
                        <select name="duration" class="form-select" required>
                            <option value="1" <?php echo e(old('duration') == 1 ? 'selected' : ''); ?>>1 Month</option>
                            <option value="3" <?php echo e(old('duration') == 3 ? 'selected' : ''); ?>>3 Months</option>
                            <option value="6" <?php echo e(old('duration') == 6 ? 'selected' : ''); ?>>6 Months</option>
                            <option value="12" <?php echo e(old('duration') == 12 ? 'selected' : ''); ?>>12 Months</option>
                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Patient Limit <span class="text-danger">*</span></label>
                        <input type="number" name="patient_limit" class="form-control" min="0" value="<?php echo e(old('patient_limit', 0)); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Doctor Limit <span class="text-danger">*</span></label>
                        <input type="number" name="doctor_limit" class="form-control" min="0" value="<?php echo e(old('doctor_limit', 0)); ?>" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Original Price ($) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="original_price" class="form-control" min="0" value="<?php echo e(old('original_price')); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Discounted Price ($) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="discounted_price" class="form-control" min="0" value="<?php echo e(old('discounted_price')); ?>" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Modules <span class="text-danger">*</span></label>
                    <div class="row">
                        <?php $__currentLoopData = $modules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $module): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-md-3">
                                <div class="form-check">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        name="module_ids[]"
                                        id="module_<?php echo e($module->id); ?>"
                                        value="<?php echo e($module->id); ?>"
                                        <?php echo e(is_array(old('module_ids')) && in_array($module->id, old('module_ids')) ? 'checked' : ''); ?>

                                    >
                                    <label class="form-check-label" for="module_<?php echo e($module->id); ?>">
                                        <?php echo e($module->name); ?>

                                    </label>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6 form-check mt-2">
                        <input class="form-check-input" type="checkbox" name="show_in_frontend" value="1" id="showFrontend" <?php echo e(old('show_in_frontend') ? 'checked' : ''); ?>>
                        <label class="form-check-label" for="showFrontend">Show in Frontend</label>
                    </div>
                    <div class="col-md-6 form-check mt-2">
                        <input class="form-check-input" type="checkbox" name="is_recommended" value="1" id="isRecommended" <?php echo e(old('is_recommended') ? 'checked' : ''); ?>>
                        <label class="form-check-label" for="isRecommended">Recommended Package</label>
                    </div>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-success">Create Package</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('superadmin.dashboard.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home3/richcmhu/app.richcarehomeopathy.in/resources/views/superadmin/subscription_packages/create.blade.php ENDPATH**/ ?>