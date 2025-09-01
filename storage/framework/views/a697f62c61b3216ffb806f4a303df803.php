<form id="editUserForm" action="<?php echo e(route('admin.users.updateStaff', $user->id)); ?>" method="POST" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>

    <!-- Modal Header -->
    <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-person-circle"></i> Edit User Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>

    <!-- Modal Body -->
    <div class="modal-body">
        <!-- Name & Email Section -->
        <div class="row mb-4">
            <div class="col-md-6">
                <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="name" value="<?php echo e($user->name); ?>" required>
            </div>
            <div class="col-md-6">
                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                <input type="email" class="form-control" name="email" value="<?php echo e($user->email); ?>" required>
            </div>
        </div>

        <!-- Password Section -->
        <div class="row mb-4">
            <div class="col-md-6">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" name="password" placeholder="Leave blank to keep the same">
            </div>
            <div class="col-md-6">
                <label for="password_confirmation" class="form-label">Confirm Password</label>
                <input type="password" class="form-control" name="password_confirmation" placeholder="Leave blank to keep the same">
            </div>
        </div>

        <!-- Phone & Address Section -->
        <div class="row mb-4">
            <div class="col-md-6">
                <label for="phone" class="form-label">Phone <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="phone" value="<?php echo e($user->phone); ?>" required>
            </div>
            <div class="col-md-6">
                <label for="address" class="form-label">Address <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="address" value="<?php echo e($user->address); ?>" required>
            </div>
        </div>

        <!-- Role Selection Section -->
        <div class="mb-4">
            <label for="role" class="form-label">Role <span class="text-danger">*</span></label>
            <select name="role" class="form-select" required>
                <option value="">Select Role</option>
                <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($role->id); ?>" <?php if($role->id == $user->role_id): ?> selected <?php endif; ?>><?php echo e($role->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
<select name="department" id="department" class="form-select">
    <option value="">Select Branch</option>
    <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <option value="<?php echo e($branch->id); ?>" <?php echo e($user->branch_id == $branch->id ? 'selected' : ''); ?>>
            <?php echo e($branch->name); ?>

        </option>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</select>
    </div>

    <!-- Modal Footer -->
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary" id="editUserForms" >Update User</button>
    </div>
</form>
<style>/* Custom Styling for Form */
.form-control {
    border-radius: 10px;
    border-color: #ccc;
}

.form-select {
    border-radius: 10px;
    border-color: #ccc;
}

.modal-body {
    background-color: #f9f9f9;
    padding: 20px;
}

.modal-header {
    background-color: #007bff;
    color: #fff;
    border-top-left-radius: 10px;
    border-top-right-radius: 10px;
}

.modal-footer {
    border-bottom-left-radius: 10px;
    border-bottom-right-radius: 10px;
}



.modal-title {
    font-weight: bold;
    font-size: 1.5rem;
}
</style><?php /**PATH /home3/richcmhu/app.richcarehomeopathy.in/resources/views/admin/users/edit-modal.blade.php ENDPATH**/ ?>