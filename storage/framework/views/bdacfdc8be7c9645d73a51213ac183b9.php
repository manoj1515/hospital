<?php $__env->startSection('content'); ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<style>
    .form-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 1rem;
        color: #0d6efd;
    }

    .input-icon-group {
        position: relative;
    }

    .input-icon-group .form-control {
        padding-left: 2.2rem;
    }

    .modal-xl { max-width: 50% !important; width: 50% !important; }
    .section-title {
        font-size: 1.15rem; font-weight: 600; color: var(--bs-primary);
        margin-bottom: 1.2rem; padding-bottom: 0.3rem;
        border-bottom: 2px solid var(--bs-primary); display: flex; align-items: center;
    }
    .section-title i { margin-right: 0.5rem; }
    .card.shadow-lg { box-shadow: 0 0.8rem 1.2rem rgba(0, 0, 0, 0.05) !important; }
    .card-header.bg-primary {
        background-color: var(--bs-primary) !important;
        border-color: var(--bs-primary);
    }
    .card-header.bg-primary h4 {
        color: white; font-weight: 600;
    }
    body { background-color: #f8f9fa; }
</style>

<div class="container-fluid content-inner mt-n5 py-0">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-lg">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title"><i class="bi bi-pencil-square me-2"></i> Edit Doctor</h4>
					<a href="<?php echo e(route('admin.doctor.index')); ?>" class="btn btn-primary">
						<i class="bi bi-list"></i>   List of Doctors
					</a>
                </div>
                <div class="card-body">
                    <form id="doctorEditForm" action="<?php echo e(route('admin.doctor.update', $doctor->id)); ?>" method="POST" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>

                        <h5 class="section-title"><i class="bi bi-person-circle"></i> Basic Information</h5>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Name</label>
                                <div class="input-icon-group">
                                    <i class="bi bi-person form-icon"></i>
                                    <input type="text" id="name" class="form-control" name="name" value="<?php echo e(old('name', $doctor->name)); ?>" required>
                                </div>
                            </div>
							<div class="col-md-6">
                                <label for="phone" class="form-label">Phone</label>
                                <div class="input-icon-group">
                                    <i class="bi bi-telephone form-icon"></i>
                                    <input type="text" id="phone" class="form-control" name="phone" value="<?php echo e(old('phone', $doctor->phone)); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <div class="input-icon-group">
                                    <i class="bi bi-envelope form-icon"></i>
                                    <input type="email" id="email" class="form-control" name="email" value="<?php echo e(old('email', $doctor->email)); ?>" required>
                                </div>
                            </div>
							    <div class="col-md-6">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-icon-group">
                                    <i class="bi bi-lock form-icon"></i>
                                    <input type="password" id="password" name="password" class="form-control" required>
                                </div>
                            </div>
							
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-8">
                                <label for="address" class="form-label">Address</label>
                                <div class="input-icon-group">
                                    <i class="bi bi-geo-alt form-icon"></i>
                                    <textarea id="address" class="form-control" name="address" rows="3" required style="padding-left: 2.2rem;"><?php echo e(old('address', $doctor->address)); ?></textarea>
                                </div>
                            </div>
                            
                        </div>

                        <h5 class="section-title"><i class="bi bi-gear-fill"></i> Branch</h5>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="department" class="form-label">Branch</label>
                                <select class="form-select" id="department" name="department" required>
                                    <option value="">Select Branch</option>
                                    <?php $__currentLoopData = $department; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($item->id); ?>" <?php echo e($doctor->branch_id == $item->id ? 'selected' : ''); ?>><?php echo e($item->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="col-md-6" style="display:none">
                                <label for="services" class="form-label">Services</label>
                                <select class="form-select" id="services" name="services[]" multiple  style="width: 100%;">
                                    <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($service->id); ?>" <?php echo e(in_array($service->id, $selectedServices) ? 'selected' : ''); ?>><?php echo e($service->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </div>

                        <h5 class="section-title"><i class="bi bi-journal-text"></i> Description</h5>
                        <div class="mb-3">
                            <label for="doctorDesc" class="form-label">Doctor Description</label>
                            <textarea id="doctorDesc" class="form-control" name="description"><?php echo e(old('description', $doctor->description)); ?></textarea>
                        </div>

                        <h5 class="section-title"><i class="bi bi-pencil-square"></i> Signature & Image</h5>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="signature" class="form-label">Signature</label>
                                <input type="file" class="form-control" id="signature" name="signature">
                                <?php if($doctor->sign): ?>
                                    <img src="<?php echo e(asset('storage/app/public/' . $doctor->sign)); ?>" class="mt-2" style="max-height: 80px;" alt="Signature">
                                <?php endif; ?>
                            </div>
                            <div class="col-md-6">
                                <label for="photo" class="form-label">Photo</label>
                                <input type="file" class="form-control" id="photo" name="photo">
                                <?php if($doctor->photo): ?>
                                    <img src="<?php echo e(asset('storage/app/public/' . $doctor->photo)); ?>" class="mt-2" style="max-height: 80px;" alt="Photo">
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="text-end">
                                <button type="submit" class="btn btn-success"><i class="bi bi-check-circle me-1"></i> Update</button>
                                <a href="<?php echo e(route('admin.doctor.index')); ?>" class="btn btn-danger"><i class="bi bi-x-circle me-1"></i> Cancel</a>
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

<script>
let departmentEditor;
ClassicEditor.create(document.querySelector('#doctorDesc')).then(editor => {
    departmentEditor = editor;
    editor.ui.view.editable.element.style.height = '300px';
}).catch(error => {
    console.error('CKEditor initialization error:', error);
});

$(document).ready(function () {
    $('#services').select2({
        placeholder: "Select Service",
        allowClear: true,
        width: '100%'
    });

    $('#department').on('change', function () {
        const deptId = $(this).val();
        const $services = $('#services');

        $services.html('<option value="">Loading...</option>').trigger('change');

        if (deptId) {
            $.ajax({
                url: "<?php echo e(route('admin.doctor.doctor.get.services')); ?>",
                method: "GET",
                data: { department_id: deptId },
                success: function (response) {
                    $services.empty();
                    if (response.length) {
                        $.each(response, function (i, item) {
                            const option = new Option(item.name, item.id, false, false);
                            $services.append(option);
                        });
                    } else {
                        $services.append(new Option("No services found", "", false, false));
                    }
                    $services.trigger('change');
                },
                error: function () {
                    $services.html('<option value="">Error loading services</option>').trigger('change');
                }
            });
        } else {
            $services.html('<option value="">Select Department First</option>').trigger('change');
        }
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home3/richcmhu/app.richcarehomeopathy.in/resources/views/admin/doctors/edit.blade.php ENDPATH**/ ?>