<?php $__env->startSection('content'); ?>
<div class="container-fluid content-inner mt-n5 py-0">
  <div class="row">
    <div class="col-sm-12">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h4 class="card-title mb-0">Edit Role - <?php echo e($role->name); ?></h4>
          <a href="<?php echo e(route('admin.roles.index')); ?>" class="btn btn-secondary btn-sm">Back to Roles</a>
        </div>
        <div class="card-body">

          <?php if($errors->any()): ?>
            <div class="alert alert-danger mb-3">
              <ul class="mb-0">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </ul>
            </div>
          <?php endif; ?>

          <form action="<?php echo e(route('admin.roles.update', $role->id)); ?>" method="POST">
		  
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

			<!---<div class="mb-3">
			  <label for="role" class="form-label">Role Name</label>
			  <select name="name" id="name" class="form-control" required>
				<option value="" disabled>Select a Role</option>
				<option value="PRO" <?php echo e($role->name == 'PRO' ? 'selected' : ''); ?>>PRO</option>  
				<option value="receptionist" <?php echo e($role->name == 'receptionist' ? 'selected' : ''); ?>>Receptionist</option>
				<option value="accountant" <?php echo e($role->name == 'accountant' ? 'selected' : ''); ?>>Accountant</option>
				<option value="laboratorist" <?php echo e($role->name == 'laboratorist' ? 'selected' : ''); ?>>Laboratorist</option>
				<option value="pharmacist" <?php echo e($role->name == 'pharmacist' ? 'selected' : ''); ?>>Pharmacist</option>
				<option value="nurse" <?php echo e($role->name == 'nurse' ? 'selected' : ''); ?>>Nurse</option>
			  </select>
			</div>--->
			
			<div class="mb-3">
			  <label for="name" class="form-label">Role Name</label>
			  <input class="form-control" type="text" 
				 name="name" value="<?php echo e($role->name); ?>" >
			</div>

            <h5 class="mt-4 mb-3">Assign Permissions</h5>

            <?php
              $rolePermissions = $role->permissions->pluck('id')->toArray();
            ?>

            <?php $__currentLoopData = $permissions->groupBy('module.name'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $moduleName => $modulePermissions): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <div class="card mb-3 shadow-none border">
                <div class="card-header bg-light fw-semibold">
                  <?php echo e($moduleName); ?>

                </div>
                <div class="card-body">
                  <div class="row">
                    <?php $__currentLoopData = $modulePermissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <div class="col-md-4">
                        <div class="form-check mb-2">
                          <input class="form-check-input" type="checkbox" 
                                 name="permissions[]" value="<?php echo e($permission->id); ?>" 
                                 id="perm_<?php echo e($permission->id); ?>"
                                 <?php echo e((in_array($permission->id, old('permissions', $rolePermissions))) ? 'checked' : ''); ?>>
                          <label class="form-check-label" for="perm_<?php echo e($permission->id); ?>">
                            <?php echo e($permission->name); ?>

                          </label>
                        </div>
                      </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </div>
                </div>
              </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <button type="submit" class="btn btn-primary">Update Role</button>
          </form>

        </div>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home3/richcmhu/app.richcarehomeopathy.in/resources/views/admin/roles/edit.blade.php ENDPATH**/ ?>