<?php $__env->startSection('content'); ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>
    .modal-xl { max-width: 50% !important; width: 50% !important; }
    .section-title {
        font-size: 1.15rem; font-weight: 600; color: var(--bs-primary);
        margin-bottom: 1.2rem; padding-bottom: 0.3rem;
        border-bottom: 2px solid var(--bs-primary); display: flex; align-items: center;
    }
    .section-title i { margin-right: 0.5rem; }
    .form-label { font-weight: 600; }
    .form-control::placeholder { color: #aaa; }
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
        <div class="col-sm-12">
            <div class="card shadow-lg">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title"><i class="bi bi-person-lines-fill me-2"></i>Patient Form</h4>
	<a href="<?php echo e(route('admin.patient.index')); ?>" class="btn btn-primary">
    <i class="bi bi-list"></i>List of Patients
</a>
       
                </div>

                <div class="card-body">
			
                
                <?php if($errors->any()): ?>
                    <div class="alert alert-danger">
                        <strong>There were some errors with your input:</strong>
                        <ul class="mb-0 mt-2">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                
                <?php if(session('success')): ?>
                    <div class="alert alert-success"><?php echo e(session('success')); ?></div>
                <?php endif; ?>

                <?php if(session('error')): ?>
                    <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
                <?php endif; ?>

                <form name="patientForm" id="patientForm" action="<?php echo e(route('admin.patient.store')); ?>" method="POST" enctype="multipart/form-data" autocomplete="off">
                    <?php echo csrf_field(); ?>
 <div id="errorMessages" class="alert alert-danger d-none"></div> <!-- Error display section -->
                    
                    <h5 class="section-title"><i class="bi bi-building"></i> Branch Information</h5>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-secondary">Branch</label>
                            <select name="branch_id" class="form-control" required>
                                <option value="">Select Branch</option>
                                <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($branch->id); ?>" <?php echo e(old('branch_id') == $branch->id ? 'selected' : ''); ?>>
                                        <?php echo e($branch->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>

                    
                    <h5 class="section-title"><i class="bi bi-person-circle"></i> Personal Details</h5>
                    <div class="row mb-3">
					
                        <div class="col-md-6">
                            <label class="form-label">Patient ID</label>
                            <input type="text" name="patient_id" class="form-control" value="" >
                        </div>
						
                        <div class="col-md-6">
                            <label class="form-label">Name *</label>
                            <input type="text" name="name" class="form-control" value="" >
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email </label>
                            <input type="email" name="email" class="form-control" value="" >
                        </div>
                       
                        <div class="col-md-6 mt-3">
                            <label class="form-label">Phone *</label>
                            <input type="text" name="phone" class="form-control" value="<?php echo e(old('phone')); ?>">
                        </div>
                        <div class="col-md-6 mt-3">
                            <label class="form-label">DOB</label>
                            <input type="date" name="dob" class="form-control" value="<?php echo e(old('dob')); ?>">
                        </div>
                        <div class="col-md-6 mt-3">
                            <label class="form-label">National ID</label>
                            <input type="text" name="n_id" class="form-control" value="<?php echo e(old('n_id')); ?>">
                        </div>
                    </div>

                    
                    <h5 class="section-title"><i class="bi bi-heart-pulse-fill"></i> Medical Profile</h5>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Gender</label>
                            <select name="gender" class="form-control">
                                <option value="">Select Gender</option>
                                <option value="male" <?php echo e(old('gender') == 'male' ? 'selected' : ''); ?>>Male</option>
                                <option value="female" <?php echo e(old('gender') == 'female' ? 'selected' : ''); ?>>Female</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Blood Group</label>
                            <select name="blood_group" class="form-control">
                                <option value="">Select</option>
                                <?php $__currentLoopData = ['A+','A-','B+','B-','O+','O-','AB+','AB-']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($group); ?>" <?php echo e(old('blood_group') == $group ? 'selected' : ''); ?>><?php echo e($group); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-6 mt-3">
                            <label class="form-label">Height (cm)</label>
                            <input type="number" name="height" class="form-control" value="<?php echo e(old('height')); ?>">
                        </div>
                        <div class="col-md-6 mt-3">
                            <label class="form-label">Weight (kg)</label>
                            <input type="number" name="weight" class="form-control" value="<?php echo e(old('weight')); ?>">
                        </div>
                        <div class="col-md-6 mt-3">
                            <label class="form-label">Allergies</label>
                            <textarea name="allergies" class="form-control"><?php echo e(old('allergies')); ?></textarea>
                        </div>
                        <div class="col-md-6 mt-3">
                            <label class="form-label">Medical History</label>
                            <textarea name="medical_history" class="form-control"><?php echo e(old('medical_history')); ?></textarea>
                        </div>
                    </div>

                    
                    <!-- <h5 class="section-title"><i class="bi bi-person-badge"></i> Doctor & Plan</h5>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Doctor</label>
                            <select name="doctor_id" class="form-control">
                                <option value="">Select Doctor</option>
                                <?php $__currentLoopData = $doctors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($doc->id); ?>" <?php echo e(old('doctor_id') == $doc->id ? 'selected' : ''); ?>><?php echo e($doc->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Case Plan</label>
                            <select name="case_plan_id" class="form-control" id="case_plan_id">
                                <option value="">Select Plan</option>
                                <?php $__currentLoopData = $casePlans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($plan->id); ?>" data-duration="<?php echo e(strtolower($plan->duration)); ?>" <?php echo e(old('case_plan_id') == $plan->id ? 'selected' : ''); ?>>
                                        <?php echo e($plan->plan_name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-6 mt-3" id="plan_valid_date_box" style="<?php echo e(old('plan_valid_until') ? '' : 'display:none;'); ?>">
                            <label class="form-label">Valid Until</label>
                            <input type="date" name="plan_valid_until" id="plan_valid_until" class="form-control" value="<?php echo e(old('plan_valid_until')); ?>">
                        </div>
                    </div> -->

                    
                    <h5 class="section-title"><i class="bi bi-person-vcard"></i> Emergency / Other</h5>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Emergency Contact Name</label>
                            <input type="text" name="emergency_contact_person" class="form-control" value="<?php echo e(old('emergency_contact_person')); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Emergency Contact Number</label>
                            <input type="text" name="emergency_contact" class="form-control" value="<?php echo e(old('emergency_contact')); ?>">
                        </div>
                        <div class="col-md-6 mt-3">
                            <label class="form-label">Alternate Phone</label>
                            <input type="text" name="alternate_phone" class="form-control" value="<?php echo e(old('alternate_phone')); ?>">
                        </div>
                        <div class="col-md-6 mt-3">
                            <label class="form-label">Occupation</label>
                            <input type="text" name="occupation" class="form-control" value="<?php echo e(old('occupation')); ?>">
                        </div>
                        <div class="col-md-6 mt-3">
                            <label class="form-label">Marital Status</label>
                            <select name="marital_status" class="form-control">
                                <option value="">Select</option>
                                <?php $__currentLoopData = ['Single','Married','Divorced','Widowed']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($status); ?>" <?php echo e(old('marital_status') == $status ? 'selected' : ''); ?>><?php echo e($status); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-6 mt-3">
                            <label class="form-label">Source</label>
                            <select name="referred_by" class="form-control">
                                <option value="">Select Source</option>
                                <?php $__currentLoopData = ['Newspaper','Magazine','Newspaper Article','Magazine Article','Radio','Cinema','Outdoor','Friend']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $source): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($source); ?>" <?php echo e(old('referred_by') == $source ? 'selected' : ''); ?>><?php echo e($source); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-12 mt-3">
                            <label class="form-label">Address</label>
                            <textarea name="address" class="form-control"><?php echo e(old('address')); ?></textarea>
                        </div>
                    </div>

                    
                    <h5 class="section-title"><i class="bi bi-camera"></i> Profile Image</h5>
                    <div class="mb-3">
                        <img id="preview" src="<?php echo e(asset('default-image.jpeg')); ?>" width="130" height="130" class="border mb-2 rounded" style="object-fit: cover;" />
                        <br>
                        <label class="btn btn-outline-primary mt-1">
                            <i class="bi bi-upload"></i> Upload Photo
                            <input type="file" name="photo" id="photo" class="d-none" accept="image/*" onchange="previewImage(event)">
                        </label>
                    </div>

                    <div class="mt-4 text-end">
					   <button type="submit" class="btn btn-primary">Create </button>
                       
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</div><script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {
    $('#patientForm').on('submit', function (e) {
        e.preventDefault();

        $('#errorMessages').addClass('d-none').html('');
        const submitBtn = $(this).find('button[type="submit"]');
        submitBtn.prop('disabled', true);

        const formData = new FormData(this);

        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,

            success: function (response) {
                alert('Patient created successfully!');
                window.location.href = "<?php echo e(route('admin.patient.index')); ?>";
            },

            error: function (xhr) {
                let errorHtml = '';

                if (xhr.status === 422) {
                    const response = xhr.responseJSON;

                    if (response.errors) {
                        $.each(response.errors, function (key, val) {
                            errorHtml += `<p>${val}</p>`;
                        });
                    } else if (response.error) {
                        errorHtml += `<p>${response.error}</p>`;
                    }
                } else {
                    errorHtml = '<p>Something went wrong. Please try again.</p>';
                }

                $('#errorMessages').removeClass('d-none').html(errorHtml);
                submitBtn.prop('disabled', false);
            }
        });
    });
});
</script>


<script>
function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function () {
        document.getElementById('preview').src = reader.result;
    };
    reader.readAsDataURL(event.target.files[0]);
}

document.getElementById('case_plan_id').addEventListener('change', function () {
    const selected = this.options[this.selectedIndex];
    const duration = selected.getAttribute('data-duration');
    const input = document.getElementById('plan_valid_until');
    const box = document.getElementById('plan_valid_date_box');

    if (this.value && duration) {
        const today = new Date();
        if (duration === 'one month') today.setMonth(today.getMonth() + 1);
        else if (duration === '3 months') today.setMonth(today.getMonth() + 3);
        else if (duration === '6 months') today.setMonth(today.getMonth() + 6);
        else if (duration.includes('year')) today.setFullYear(today.getFullYear() + 1);

        input.value = today.toISOString().split('T')[0];
        box.style.display = 'block';
    } else {
        input.value = '';
        box.style.display = 'none';
    }
});



</script>


<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Dharmik\Downloads\well-known\resources\views/admin/patients/create.blade.php ENDPATH**/ ?>