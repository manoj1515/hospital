<?php $__env->startSection('content'); ?>
<div class="container-fluid py-4">
    <div class="card shadow-sm">
        <div class="card-header bg-warning text-dark">
            <h5>Edit Service</h5>
        </div>

        <div class="card-body">
            <?php if($errors->any()): ?>
                <div class="alert alert-danger">
                    <strong>Whoops!</strong> Please fix the errors:
                    <ul class="mb-0"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($err); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
                </div>
            <?php endif; ?>

            <form action="<?php echo e(route('admin.services.update', $service->id)); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label>Name <span class="text-danger">*</span></label>
                        <input name="name" type="text" class="form-control" value="<?php echo e(old('name', $service->name)); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label>Image</label>
                        <input name="image" type="file" class="form-control">
                        <?php if($service->image): ?>
                            <img src="<?php echo e(asset('storage/' . $service->image)); ?>" alt="Service Image" width="100" class="mt-2">
                        <?php endif; ?>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label>Category <span class="text-danger">*</span></label>
                        <select name="department_id" class="form-select" required>
							<option value="">-- Select Department --</option>
							<?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
								<option value="<?php echo e($dept->id); ?>"
									<?php echo e(old('department_id', $service->department_id ?? '') == $dept->id ? 'selected' : ''); ?>>
									<?php echo e($dept->name); ?>

								</option>
							<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
						</select>

                    </div>
                    <div class="col-md-6">
                         
                        <label class="form-label">Service Type <span class="text-danger">*</span></label>
						<select name="service_type" class="form-select" required>
							<option value="">-- Select Type --</option>
							<option value="online" <?php echo e(old('service_type', $service->service_type ?? '') == 'online' ? 'selected' : ''); ?>>Online</option>
							<option value="inclinic" <?php echo e(old('service_type', $service->service_type ?? '') == 'inclinic' ? 'selected' : ''); ?>>In-clinic</option>
						</select>

                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label>Service Duration (minutes)</label>
                        <input name="service_duration" type="number" class="form-control" min="1" value="<?php echo e(old('service_duration', $service->service_duration)); ?>">
                    </div>
                    <div class="col-md-6">
                        <label>Price ($) <span class="text-danger">*</span></label>
                        <input name="default_price" type="number" step="0.01" class="form-control" min="0" value="<?php echo e(old('default_price', $service->default_price)); ?>" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label>Service Type <span class="text-danger">*</span></label>
                        <select name="service_type" class="form-select" required>
                            <option value="online" <?php echo e(old('service_type', $service->service_type) == 'online' ? 'selected' : ''); ?>>Online</option>
                            <option value="inclinic" <?php echo e(old('service_type', $service->service_type) == 'inclinic' ? 'selected' : ''); ?>>In-clinic</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label>Status</label>
                        <select name="status" class="form-select">
                            <option value="active" <?php echo e(old('status', $service->status) == 'active' ? 'selected' : ''); ?>>Active</option>
                            <option value="inactive" <?php echo e(old('status', $service->status) == 'inactive' ? 'selected' : ''); ?>>Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="3"><?php echo e(old('description', $service->description)); ?></textarea>
                </div>

                <div class="form-check mb-3">
                    <input name="has_discount" type="checkbox" class="form-check-input" id="hasDiscount"
                        <?php echo e(old('has_discount', $service->has_discount) ? 'checked' : ''); ?>>
                    <label class="form-check-label" for="hasDiscount">Has Discount?</label>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label>Discount Type</label>
                        <select name="discount_type" class="form-select">
                            <option value="fixed" <?php echo e(old('discount_type', $service->discount_type) == 'fixed' ? 'selected' : ''); ?>>Fixed</option>
                            <option value="percent" <?php echo e(old('discount_type', $service->discount_type) == 'percent' ? 'selected' : ''); ?>>Percent</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label>Discount Value</label>
                        <input name="discount_value" type="number" step="0.01" class="form-control" min="0" value="<?php echo e(old('discount_value', $service->discount_value)); ?>">
                    </div>
                </div>

                <div class="d-grid">
                    <button class="btn btn-success">Update Service</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home3/richcmhu/app.richcarehomeopathy.in/resources/views/admin/services/edit.blade.php ENDPATH**/ ?>