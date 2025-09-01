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
<?php
	$case_plans = DB::table("case_plans")->get();
?>
<div class="container-fluid content-inner mt-n5 py-0">
   <div class="row">
      <div class="col-md-12">
         <div class="card shadow-lg">
            <div class="card-header d-flex justify-content-between align-items-center">
               <h4 class="card-title"><i class="bi bi-plus-circle"></i> Edit lead</h4>
                
            </div>
            <div class="card-body">
               <form id="doctorForm" action="<?php echo e(route('admin.leads.update',$lead->id)); ?>" method="POST" enctype="multipart/form-data" autocomplete="off">
                  <?php echo csrf_field(); ?>
				   <?php echo method_field('PUT'); ?>
				  <input value="<?php echo e($lead->id); ?>" type="hidden"  name="lead_id"  required>
                  <div id="errorMessages" class="alert alert-danger d-none"></div>
                  <h5 class="section-title"> User Information</h5>
                  <div class="row mb-3">
                     <div class="col-md-6">
                        <label for="name" class="form-label">Name</label>
                        <div class="input-icon-group">
                           <i class="bi bi-person form-icon"></i>
                           <input readonly value="<?php echo e($lead->name); ?>" type="text" id="name" name="name" class="form-control" required>
                        </div>
                     </div>
                     <div class="col-md-6">
                        <label for="email" class="form-label">Email</label>
                        <div class="input-icon-group">
                           <i class="bi bi-envelope form-icon"></i>
                           <input value="<?php echo e($lead->email); ?>" type="email" id="email" name="email" class="form-control" required>
                        </div>
                     </div>
                  </div>
                  <div class="row mb-3">
                     <div class="col-md-6">
                        <label for="phone" class="form-label">Contact no</label>
                        <div class="input-icon-group">
                           <i class="bi bi-telephone form-icon"></i>
                           <input  readonly value="<?php echo e($lead->phone); ?>" type="text" id="phone" name="phone" class="form-control" required>
                        </div>
                     </div>
                  </div>
				  
				  <div class="row mb-3">
                     <div class="col-md-6">
                        <label for="" class="form-label">Gender</label>
                        <div class="input-icon-group">
                           <select class="form-control" name="gender" required>
								<option value="">---Select---</option>
								<option <?php echo e($lead->gender == "male" ? "selected":""); ?> value="male">Male</option>
								<option <?php echo e($lead->gender == "female" ? "selected":""); ?>  value="female">Female</option>
						   </select>
                        </div>
                     </div>
                     <div class="col-md-6">
                        <label for="" class="form-label">City</label>
                        <div class="input-icon-group">
                           <input value="<?php echo e($lead->city); ?>" type="text" id="city" name="city" class="form-control" required>
                        </div>
                     </div>
                     <div class="col-md-6">
                        <label for="" class="form-label">Pincode</label>
                        <div class="input-icon-group">
                           <input value="<?php echo e($lead->pincode); ?>" type="number" id="pincode" name="pincode" class="form-control" required>
                        </div>
                     </div>
                  </div>
				  
				  
				  <div class="row mb-3">
                     <div class="col-md-6">
                        <label for="" class="form-label">Occupation</label>
                        <div class="input-icon-group">
                           <input value="<?php echo e($lead->occupation); ?>" type="text" id="occupation" name="occupation" class="form-control" required>
                        </div>
                     </div>
                     <div class="col-md-6">
                        <label for="" class="form-label">Date of Birth</label>
                        <div class="input-icon-group">
                           <input value="<?php echo e($lead->dob); ?>" type="date" id="dob" name="dob" class="form-control" required>
                        </div>
                     </div>
					 
                     <div class="col-md-6">
                        <label for="" class="form-label">Marital Status</label>
                        <div class="input-icon-group">
                           <select class="form-control" name="marital_status" required>
								<option value="">---Select---</option>
								<option <?php echo e($lead->marital_status == "married" ? "selected":""); ?> value="married">Married</option>
								<option <?php echo e($lead->marital_status == "unmarried" ? "selected":""); ?> value="unmarried">Unmarried</option>
						   </select>
                        </div>
                     </div>
                  </div>
				  
				  <div class="row mb-3">
                     <div class="col-md-12">
                        <label for="" class="form-label">Type Of Plan</label>
                        <div class="input-icon-group">
                           <select class="form-control" name="plan_id" required>
								<option value="">---Select---</option>
								<?php $__currentLoopData = $case_plans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $case_plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
									<option <?php echo e($lead->plan_id == $case_plan->id ? "selected":""); ?> value="<?php echo e($case_plan->id); ?>"><?php echo e($case_plan->plan_name); ?></option>
								<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
						   </select>
                        </div>
                     </div>
                  </div>
				  
				  
                  <h5 class="section-title"> Follow up details</h5>
                  <div class="row mb-3">
					<div class="col-md-6">
                        <label for="created_by" class="form-label">Source</label>
                        <div class="input-icon-group">
                            <select id="source" name="source" class="form-control">
								<option value="Facebook" <?php echo e($lead->source == 'Facebook' ? '':''); ?>>Facebook</option>
								<option value="Instagram" <?php echo e($lead->source == 'Instagram' ? '':''); ?>>Instagram</option>
								<option value="Website" <?php echo e($lead->source == 'Website' ? '':''); ?>>Website</option>
						    </select>
                        </div>
                     </div>

					 
					 <div class="col-md-6">
                        <label for="followup_date" class="form-label">Comments</label>
                        <div class="input-icon-group">
                           <i class="bi bi-person form-icon"></i>
                           <input value="<?php echo e($lead->comments); ?>" type="text" id="comments" name="comments" class="form-control" required>
                        </div>
                     </div>
                     
                  </div>
				  
				  
				  
				  
                  
                  <!---<div class="mb-3">
                     <label for="remark" class="form-label">Reivew</label>
                     <textarea id="remark" class="form-control" name="remark"><?php echo e($lead->remark); ?></textarea>
                  </div>--->
				  
				  
                  <div class="mb-3">
                     <label for="notes" class="form-label">Notes</label>
                     <textarea id="notes" class="form-control" name="notes"><?php echo e($lead->notes); ?></textarea>
                  </div>
                   
                  <div class="text-end">
                     <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-1"></i> Update</button>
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
   
   
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home3/richcmhu/app.richcarehomeopathy.in/resources/views/admin/leads/edit.blade.php ENDPATH**/ ?>