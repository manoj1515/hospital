<?php $__env->startSection('content'); ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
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

    .section-title {
        font-size: 1.15rem; font-weight: 600; color: var(--bs-primary);
        margin-bottom: 1.2rem; padding-bottom: 0.3rem;
      
    }
    .section-title i { margin-right: 0.5rem; }
    .form-label { font-weight: 600; text-transform: uppercase; color: #6c757d; }
    .form-control::placeholder { color: #aaa; }
    body { background-color: #f8f9fa; }
</style>

<div class="container-fluid content-inner mt-n5 py-0">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-lg">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title"><i class="bi bi-plus-circle"></i> Add Doctor</h4>
                  
					<a href="<?php echo e(route('admin.doctor.index')); ?>" class="btn btn-primary">
    <i class="bi bi-list"></i>   List of Doctors
</a>
                </div>

                <div class="card-body">
                    <form id="doctorForm" action="<?php echo e(route('admin.doctor.store')); ?>" method="POST" enctype="multipart/form-data" autocomplete="off">
                        <?php echo csrf_field(); ?>
                        <div id="errorMessages" class="alert alert-danger d-none"></div>

                        <h5 class="section-title"><i class="bi bi-person-circle"></i> Basic Information</h5>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Name</label>
                                <div class="input-icon-group">
                                    <i class="bi bi-person form-icon"></i>
                                    <input type="text" id="name" name="name" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <div class="input-icon-group">
                                    <i class="bi bi-envelope form-icon"></i>
                                    <input type="email" id="email" name="email" class="form-control" required>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-icon-group">
                                    <i class="bi bi-lock form-icon"></i>
                                    <input type="password" id="password" name="password" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="address" class="form-label">Address</label>
                                <div class="input-icon-group">
                                    <i class="bi bi-geo-alt form-icon"></i>
                                    <textarea id="address" name="address" class="form-control" rows="3" required style="padding-left: 2.2rem;"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Phone</label>
                                <div class="input-icon-group">
                                    <i class="bi bi-telephone form-icon"></i>
                                    <input type="text" id="phone" name="phone" class="form-control" required>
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
                                        <option value="<?php echo e($item->id); ?>"><?php echo e($item->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="col-md-6" style="display:none">
                                <label for="services" class="form-label">Services</label>
                                <select class="form-select" id="services" name="services[]" multiple  style="width: 100%;">
                                    <option value="">Select Service</option>
                                </select>
                            </div>
                        </div>

                        <h5 class="section-title"><i class="bi bi-journal-text"></i> Description</h5>
                        <div class="mb-3">
                            <label for="description" class="form-label">Doctor Description</label>
                            <textarea id="doctorDesc" class="form-control" name="description"></textarea>
                        </div>

                        <h5 class="section-title"><i class="bi bi-pencil-square"></i> Signature & Image</h5>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="signature" class="form-label">Signature</label>
                                <input type="file" class="form-control" id="signature" name="signature" required>
                            </div>
                            <div class="col-md-6">
                                <label for="photo" class="form-label">Image</label>
                                <input type="file" class="form-control" id="photo" name="photo">
                            </div>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-1"></i> Submit</button>
                            <button type="reset" class="btn btn-danger"><i class="bi bi-x-circle me-1"></i> Cancel</button>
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
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
ClassicEditor.create(document.querySelector('#doctorDesc')).then(editor => {
    window.doctorEditor = editor;
}).catch(error => console.error(error));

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
                        $services.append(new Option(item.name, item.id));
                    });
                } else {
                    $services.append(new Option("No services found", ""));
                }
                $services.trigger('change');
            },
            error: function () {
                $services.html('<option value="">Error loading services</option>').trigger('change');
            }
        });
    }
});

$(function () {
    $('#doctorForm').validate({
        errorClass: 'text-danger',
        submitHandler: function (form) {
            const submitBtn = $(form).find('button[type="submit"]');
            const formData = new FormData(form);

            submitBtn.prop('disabled', true);

            $.ajax({
                url: $(form).attr('action'),
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function () {
                    toastr.success('Doctor added successfully!');
                    setTimeout(() => window.location.href = "<?php echo e(route('admin.doctor.index')); ?>", 1500);
                },
                error: function (xhr) {
                    let errorHtml = '';
                    if (xhr.status === 422) {
                        const response = xhr.responseJSON;
                        $.each(response.errors, function (key, val) {
                            errorHtml += `<p>${val}</p>`;
                        });
                        $('#errorMessages').removeClass('d-none').html(errorHtml);
                        toastr.error('Validation failed. Please check the form.');
                        $('html, body').animate({ scrollTop: $('#errorMessages').offset().top - 100 }, 600);
                    } else {
                        toastr.error('Unexpected error occurred.');
                    }
                    submitBtn.prop('disabled', false);
                }
            });

            return false;
        }
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home3/richcmhu/app.richcarehomeopathy.in/resources/views/admin/doctors/create.blade.php ENDPATH**/ ?>