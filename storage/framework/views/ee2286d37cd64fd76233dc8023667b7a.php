<?php $__env->startSection('content'); ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<style>
   .modal-xl {
   max-width: 50% !important;
   width: 50% !important;
   }
   .section-title {
   font-size: 1.15rem;
   font-weight: 600;
   color: var(--bs-primary);
   margin-bottom: 1.2rem;
   padding-bottom: 0.3rem;
   border-bottom: 2px solid var(--bs-primary);
   display: flex;
   align-items: center;
   }
   .section-title i {
   margin-right: 0.5rem;
   font-size: 1.2rem;
   vertical-align: middle;
   }
   .form-label {
   font-weight: 600;
   }
   .form-control::placeholder {
   color: #aaa;
   }
   .card.shadow-lg {
   box-shadow: 0 0.8rem 1.2rem rgba(0, 0, 0, 0.05) !important;
   }
   .card-header.bg-primary {
   background-color: var(--bs-primary) !important;
   border-color: var(--bs-primary);
   }
   .card-header.bg-primary h4 {
   color: white;
   font-weight: 600;
   }
   body {
   background-color: #f8f9fa;
   }
</style>
<div class="container-fluid content-inner mt-n5 py-0">
   <div class="row">
      <div class="col-sm-12">
         <div class="card shadow-lg">
            <div class="card-header d-flex justify-content-between align-items-center">
               <h4 class="card-title"><i class="bi bi-pencil-square me-2"></i> Edit Patient</h4>
               <a href="<?php echo e(route('admin.patient.index')); ?>" class="btn btn-primary">
               <i class="bi bi-list"></i>List of Patients
               </a>
            </div>
            <?php if($errors->any()): ?>
            <div class="alert alert-danger">
               <ul class="mb-0">
                  <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <li><?php echo e($error); ?></li>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
               </ul>
            </div>
            <?php endif; ?>
            <div class="card-body">
               <form action="<?php echo e(route('admin.patient.update', $patient->id)); ?>" method="POST" enctype="multipart/form-data">
                  <?php echo csrf_field(); ?>
                  <?php echo method_field('PUT'); ?>
                  
                  <h5 class="section-title"><i class="bi bi-building"></i> Branch Information</h5>
				  <?php if(request()->has('redirect')): ?>
					<input type="hidden" name="redirect" value="<?php echo e(request()->query('redirect')); ?>">
				  <?php endif; ?>
                  <div class="row mb-3">
                     <div class="col-md-6">
                        <label class="form-label text-secondary">Branch</label>
                        <select name="branch_id" class="form-control" required>
                           <option value="">Select Branch</option>
                           <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                           <option value="<?php echo e($branch->id); ?>" <?php echo e($patient->branch_id == $branch->id ? 'selected' : ''); ?>>
                           <?php echo e($branch->name); ?>

                           </option>
                           <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                     </div>
                  </div>
                  
                  <h5 class="section-title"><i class="bi bi-person"></i> Personal Details</h5>
                  <div class="row mb-3">
                     <div class="col-md-6">
                        <label class="form-label text-secondary">Patient ID <span class="text-danger">*</span></label>
                        <input type="text" name="patient_id" class="form-control" value="<?php echo e($patient->patient_id); ?>" required>
                     </div>
					 
                     <div class="col-md-6">
                        <label class="form-label text-secondary">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="<?php echo e($patient->name); ?>" required>
                     </div>
                     <div class="col-md-6">
                        <label class="form-label text-secondary">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" value="<?php echo e($patient->email); ?>" required>
                     </div>
                  </div>
                  <div class="row mb-3">
                     <div class="col-md-6">
                        <label class="form-label text-secondary">Contact Number</label>
                        <input type="text" name="phone" class="form-control" value="<?php echo e($patient->phone); ?>">
                     </div>
                     <div class="col-md-6">
                        <label class="form-label text-secondary">Date of Birth</label>
                        <input type="date" name="dob" class="form-control" value="<?php echo e($patient->detail->dob); ?>">
                     </div>
                  </div>
                  <div class="row mb-3">
                     <div class="col-md-6">
                        <label class="form-label text-secondary">National ID</label>
                        <input type="text" name="n_id" class="form-control" value="<?php echo e($patient->detail->nationalid); ?>">
                     </div>
                  </div>
                  
                  <h5 class="section-title"><i class="bi bi-heart-pulse"></i> Medical Profile</h5>
                  <div class="row mb-3">
                     <div class="col-md-6">
                        <label class="form-label text-secondary">Gender</label>
                        <select name="gender" class="form-control">
                           <option value="">Select Gender</option>
                           <option value="male" <?php echo e($patient->detail->gender == 'male' ? 'selected' : ''); ?>>Male</option>
                           <option value="female" <?php echo e($patient->detail->gender == 'female' ? 'selected' : ''); ?>>Female</option>
                        </select>
                     </div>
                     <div class="col-md-6">
                        <label class="form-label text-secondary">Blood Group</label>
                        <select name="blood_group" class="form-control">
                           <option value="">Select</option>
                           <?php $__currentLoopData = ['A+','A-','B+','B-','O+','O-','AB+','AB-']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                           <option value="<?php echo e($group); ?>" <?php echo e($patient->detail->blood_group == $group ? 'selected' : ''); ?>><?php echo e($group); ?></option>
                           <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                     </div>
                  </div>
                  <div class="row mb-3">
                     <div class="col-md-6">
                        <label class="form-label text-secondary">Height (cm)</label>
                        <input type="number" name="height" class="form-control" value="<?php echo e($patient->detail->height); ?>">
                     </div>
                     <div class="col-md-6">
                        <label class="form-label text-secondary">Weight (kg)</label>
                        <input type="number" name="weight" class="form-control" value="<?php echo e($patient->detail->weight); ?>">
                     </div>
                  </div>
                  <div class="row mb-3">
                     <div class="col-md-6">
                        <label class="form-label text-secondary">Allergies</label>
                        <textarea name="allergies" class="form-control"><?php echo e($patient->detail->allergies); ?></textarea>
                     </div>
                     <div class="col-md-6">
                        <label class="form-label text-secondary">Medical History</label>
                        <textarea name="medical_history" class="form-control"><?php echo e($patient->detail->medical_history); ?></textarea>
                     </div>
                  </div>
                  
                  <h5 class="section-title"><i class="bi bi-person-badge"></i> Doctor & Plan</h5>
                  <div class="row mb-3">
                     <div class="col-md-6">
                        <label class="form-label text-secondary">Doctor</label>
                        <select name="doctor_id" class="form-control">
                           <option value="">Select Doctor</option>
                           <?php $__currentLoopData = $doctors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                           <option value="<?php echo e($doc->id); ?>" <?php echo e($patient->doctor_id == $doc->id ? 'selected' : ''); ?>><?php echo e($doc->name); ?></option>
                           <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                     </div>
                     <div class="col-md-6">
                        <label class="form-label text-secondary">Case Plan</label>
                        <select name="case_plan_id" class="form-control" id="case_plan_id">
                           <option value="">Select Plan</option>
                           <?php $__currentLoopData = $casePlans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                           <option value="<?php echo e($plan->id); ?>" data-duration="<?php echo e(strtolower($plan->duration)); ?>" <?php echo e($patient->detail->case_plan_id == $plan->id ? 'selected' : ''); ?>>
                           <?php echo e($plan->plan_name); ?>

                           </option>
                           <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                     </div>
                  </div>
                  <div class="row mb-3" id="plan_valid_date_box" style="<?php echo e($patient->detail->plan_valid_until ? '' : 'display:none;'); ?>">
                     <div class="col-md-6">
                        <label class="form-label text-secondary">Valid Until</label>
                        <input type="date" name="plan_valid_until" id="plan_valid_until" class="form-control"
                           value="<?php echo e($patient->detail->plan_valid_until); ?>">
                     </div>
                  </div>
                  
                  <h5 class="section-title"><i class="bi bi-person-vcard"></i> Emergency / Other</h5>
                  <div class="row mb-3">
                     <div class="col-md-6">
                        <label class="form-label text-secondary">Emergency Contact Name</label>
                        <input type="text" name="emergency_contact_person" class="form-control" value="<?php echo e($patient->detail->emergency_contact_person); ?>">
                     </div>
                     <div class="col-md-6">
                        <label class="form-label text-secondary">Emergency Contact Number</label>
                        <input type="text" name="emergency_contact" class="form-control" value="<?php echo e($patient->detail->emergency_contact); ?>">
                     </div>
                     <div class="col-md-6 mt-3">
                        <label class="form-label text-secondary">Alternate Phone</label>
                        <input type="text" name="alternate_phone" class="form-control" value="<?php echo e($patient->detail->alternate_phone); ?>">
                     </div>
                     <div class="col-md-6 mt-3">
                        <label class="form-label text-secondary">Occupation</label>
                        <input type="text" name="occupation" class="form-control" value="<?php echo e($patient->detail->occupation); ?>">
                     </div>
                     <div class="col-md-6 mt-3">
                        <label class="form-label text-secondary">Marital Status</label>
                        <select name="marital_status" class="form-control">
                        <?php $__currentLoopData = ['Single','Married','Divorced','Widowed']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($status); ?>" <?php echo e($patient->detail->marital_status == $status ? 'selected' : ''); ?>>
                        <?php echo e($status); ?>

                        </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                     </div>
                     <div class="col-md-6 mt-3">
                        <label class="form-label text-secondary">Source</label>
                        <select name="referred_by" class="form-control">
                        <?php $__currentLoopData = ['Newspaper','Magazine','Newspaper Article','Magazine Article','Radio','Cinema','Outdoor','Friend']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ref): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($ref); ?>" <?php echo e($patient->detail->referred_by == $ref ? 'selected' : ''); ?>>
                        <?php echo e($ref); ?>

                        </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                     </div>
                     <div class="col-md-12 mt-3">
                        <label class="form-label text-secondary">Address</label>
                        <textarea name="address" class="form-control"><?php echo e($patient->address); ?></textarea>
                     </div>
                  </div>
                  
                  <h5 class="section-title"><i class="bi bi-camera"></i> Profile Image</h5>
                  <div class="mb-3">
                     <img id="preview" src="<?php echo e(asset('storage/app/public/' . $patient->photo)); ?>" width="130" height="130" class="border mb-2 rounded" style="object-fit: cover;" />
                     <br>
                     <label class="btn btn-outline-primary mt-1">
                     Upload Photo <input type="file" name="photo" id="photo" class="d-none" accept="image/*" onchange="previewImage(event)">
                     </label>
                  </div>
                  <div class="mt-4 text-end">
                     <button type="submit" class="btn btn-success">
                     <i class="bi bi-check-circle me-1"></i> Update
                     </button>
                  </div>
               </form>
            </div>
         </div>
      </div>
   </div>
</div>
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
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home3/richcmhu/app.richcarehomeopathy.in/resources/views/admin/patients/edit.blade.php ENDPATH**/ ?>