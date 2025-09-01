<?php $__env->startSection('content'); ?>
<div class="container-fluid content-inner mt-n5 py-0">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h4 class="card-title">Edit Profile</h4>
                    </div>
                </div>
                <div class="card-body">
                    <form action="<?php echo e(route('admin.profile.update')); ?>" method="POST" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label text-secondary fw-bold">Name</label>
                                <input type="text" id="name" class="form-control" name="name" value="<?php echo e(old('name', $user->name)); ?>" required>
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label text-secondary fw-bold">Email</label>
                                <input type="email" id="email" class="form-control" name="email" value="<?php echo e(old('email', $user->email)); ?>" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="password" class="form-label text-secondary fw-bold">New Password</label>
                                <input type="password" id="password" class="form-control" name="password" placeholder="Leave blank to keep old password">
                            </div>

                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label text-secondary fw-bold">Confirm Password</label>
                                <input type="password" id="password_confirmation" class="form-control" name="password_confirmation">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="phone" class="form-label text-secondary fw-bold">Phone</label>
                                <input type="text" id="phone" class="form-control" name="phone" value="<?php echo e(old('phone', $user->phone)); ?>">
                            </div>

                            <div class="col-md-6">
                                <label for="address" class="form-label text-secondary fw-bold">Address</label>
                                <input type="text" id="address" class="form-control" name="address" value="<?php echo e(old('address', $user->address)); ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label fw-bold text-secondary">About / Description</label>
                            <textarea id="userDesc" class="form-control" name="description"><?php echo e(old('description', $user->description)); ?></textarea>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="signature" class="form-label fw-bold text-secondary">Signature</label>
                                <input type="file" class="form-control" id="signature" name="signature">
                                <?php if($user->signature): ?>
                                    <small>Current: <a href="<?php echo e(asset('storage/profile_photos/' . $user->signature)); ?>" target="_blank">View</a></small>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6">
                                <label for="photo" class="form-label fw-bold text-secondary">Profile Image</label>
                                <input type="file" class="form-control" id="photo" name="photo">
                                <?php if($user->photo): ?>
                                    <small>Current: <a href="<?php echo e(asset('storage/profile_photos/' . $user->photo)); ?>" target="_blank">View</a></small>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary">Update Profile</button>
                            <a href="<?php echo e(url()->previous()); ?>" class="btn btn-secondary">Cancel</a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>


<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
    ClassicEditor
        .create(document.querySelector('#userDesc'))
        .then(editor => {
            editor.ui.view.editable.element.style.height = '300px';
        })
        .catch(error => {
            console.error('CKEditor initialization error:', error);
        });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home3/richcmhu/app.richcarehomeopathy.in/resources/views/admin/users/profile.blade.php ENDPATH**/ ?>