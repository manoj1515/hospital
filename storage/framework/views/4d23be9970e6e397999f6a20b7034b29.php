<?php $__env->startSection('content'); ?>
<div class="container-fluid content-inner mt-n5 py-0">
  <div class="row">
    <div class="col-sm-12">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h4 class="card-title mb-0">Roles</h4>
          <a href="<?php echo e(route('admin.roles.create')); ?>" class="btn btn-primary btn-sm">+ Add Role</a>
        </div>

        <?php if(session('success')): ?>
          <div class="alert alert-success m-3">
            <?php echo e(session('success')); ?>

          </div>
        <?php endif; ?>

        <div class="card-body">
          <?php if($roles->count()): ?>
            <table class="table table-striped table-bordered">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Role Name</th>
                 
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <tr>
                    <td><?php echo e($index + 1); ?></td>
                    <td><?php echo e($role->name); ?></td>
               
                    <td>
                      <a href="<?php echo e(route('admin.roles.edit', $role->id)); ?>" class="btn btn-sm btn-warning">Edit</a>

                      <form action="<?php echo e(route('admin.roles.destroy', $role->id)); ?>" method="POST" class="d-inline-block" 
                            onsubmit="return confirm('Are you sure you want to delete this role?');">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                      </form>
                    </td>
                  </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </tbody>
            </table>
          <?php else: ?>
            <p>No roles found.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home3/richcmhu/app.richcarehomeopathy.in/resources/views/admin/roles/index.blade.php ENDPATH**/ ?>