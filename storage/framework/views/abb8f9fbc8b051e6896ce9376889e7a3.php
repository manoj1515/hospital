<?php $__env->startSection('content'); ?>
<div class="container-fluid content-inner mt-n5 py-0">
  <div class="row">
    <div class="col-sm-12">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h4 class="card-title mb-0">Create New Service</h4>
          <a href="<?php echo e(route('admin.services.index')); ?>" class="btn btn-secondary btn-sm">Back to Services</a>
        </div>

        <div class="card-body">

          <?php if(session('success')): ?>
            <div class="alert alert-success mb-3">
              <?php echo e(session('success')); ?>

            </div>
          <?php endif; ?>

          <?php if($errors->any()): ?>
            <div class="alert alert-danger mb-3">
              <ul class="mb-0">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </ul>
            </div>
          <?php endif; ?>

          <form id="serviceForm" action="<?php echo e(route('admin.services.store')); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Service Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control" value="<?php echo e(old('name')); ?>" required>
              </div>

              <div class="col-md-6 mb-3">
                <label class="form-label">Image</label>
                <input type="file" name="image" class="form-control">
              </div>

              <div class="col-md-6 mb-3">
                <label class="form-label">Department <span class="text-danger">*</span></label>
                <select name="department_id" class="form-select" required>
                  <option value="">-- Select Department --</option>
                  <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($dept->id); ?>" <?php echo e(old('department_id') == $dept->id ? 'selected' : ''); ?>><?php echo e($dept->name); ?></option>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
              </div>

              <div class="col-md-6 mb-3">
                <label class="form-label">Service Duration (minutes)</label>
                <input type="number" name="service_duration" class="form-control" min="1" value="<?php echo e(old('service_duration')); ?>">
              </div>

              <div class="col-md-6 mb-3">
                <label class="form-label">Price (&#8377;) <span class="text-danger">*</span></label>
                <input type="number" step="0.01" name="default_price" class="form-control" min="0" value="<?php echo e(old('default_price')); ?>" required>
              </div>

              <div class="col-md-6 mb-3">
                <label class="form-label">Service Type <span class="text-danger">*</span></label>
                <select name="service_type" class="form-select" required>
                  <option value="">-- Select Type --</option>
                  <option value="online" <?php echo e(old('service_type') == 'online' ? 'selected' : ''); ?>>Online</option>
                  <option value="inclinic" <?php echo e(old('service_type') == 'inclinic' ? 'selected' : ''); ?>>In-clinic</option>
                </select>
              </div>

              <div class="col-md-6 mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                  <option value="active" <?php echo e(old('status') == 'active' ? 'selected' : ''); ?>>Active</option>
                  <option value="inactive" <?php echo e(old('status') == 'inactive' ? 'selected' : ''); ?>>Inactive</option>
                </select>
              </div>

              <div class="col-md-12 mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3"><?php echo e(old('description')); ?></textarea>
              </div>

              <div class="col-md-12 mb-3 form-check">
                <input type="checkbox" name="has_discount" class="form-check-input" id="hasDiscount" <?php echo e(old('has_discount') ? 'checked' : ''); ?>>
                <label class="form-check-label" for="hasDiscount">Has Discount?</label>
              </div>

              <div id="discountFields" class="row" style="display: none;">
                <div class="col-md-6 mb-3">
                  <label class="form-label">Discount Type</label>
                  <select name="discount_type" id="discount_type" class="form-select">
                    <option value="">-- Select Type --</option>
                    <option value="fixed" <?php echo e(old('discount_type') == 'fixed' ? 'selected' : ''); ?>>Fixed</option>
                    <option value="percent" <?php echo e(old('discount_type') == 'percent' ? 'selected' : ''); ?>>Percent</option>
                  </select>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Discount Value</label>
                  <input name="discount_value" id="discount_value" type="number" step="0.01" class="form-control" min="0" value="<?php echo e(old('discount_value')); ?>">
                </div>
              </div>

              <div class="col-12 text-end">
                <button type="submit" class="btn btn-primary">Create Service</button>
              </div>
            </div>
          </form>

        </div>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>



<!-- jQuery and jQuery Validation -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.19.5/jquery.validate.min.js"></script>

<script>
$(document).ready(function () { 
  // Function to show/hide and enable/disable discount fields
  function toggleDiscountFields() {
    const isDiscountChecked = $('#hasDiscount').is(':checked');
    const discountSection = $('#discountFields');

    if (isDiscountChecked) {
      discountSection.show();
      $('#discount_type').prop('disabled', false);
      $('#discount_value').prop('disabled', false);
    } else {
      discountSection.hide();
      $('#discount_type').prop('disabled', true).val('');
      $('#discount_value').prop('disabled', true).val('');
    }
  }

  // Run once on load and on checkbox toggle
  toggleDiscountFields();
  $('#hasDiscount').on('change', toggleDiscountFields);

  // Initialize jQuery validation
  $('#serviceForm').validate({
    ignore: [], // Validate hidden fields if visible
    rules: {
      name: { required: true },
      department_id: { required: true },
      default_price: { required: true, number: true, min: 0 },
      service_type: { required: true },
      discount_type: {
        required: {
          depends: function () {
            return $('#hasDiscount').is(':checked');
          }
        }
      },
      discount_value: {
        required: {
          depends: function () {
            return $('#hasDiscount').is(':checked');
          }
        },
        number: true,
        min: 0
      }
    },
    messages: {
      name: "Please enter service name",
      department_id: "Please select a department",
      default_price: "Please enter a valid price",
      service_type: "Please select service type",
      discount_type: "Select discount type",
      discount_value: "Enter valid discount value"
    },
    errorElement: 'div',
    errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      element.closest('.mb-3').append(error);
    },
    highlight: function (element) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element) {
      $(element).removeClass('is-invalid');
    }
  });
});
</script>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home3/richcmhu/app.richcarehomeopathy.in/resources/views/admin/services/create.blade.php ENDPATH**/ ?>