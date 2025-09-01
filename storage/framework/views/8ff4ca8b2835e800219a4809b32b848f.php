<?php $__env->startSection('content'); ?>
    <div class="conatiner-fluid content-inner mt-n5 py-0">
        <div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title">Add Medicine</h4>
                            </div>
                            <a class="btn btn-primary" href="<?php echo e(route('admin.medicine.index')); ?>">Medicine List</a>
                        </div>
                        <div class="card-body">
                            <form action="<?php echo e(route('admin.medicine.store')); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                               <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="text-secondary mb-1">NAME <span class="text-danger">*</span></label>
                                        <input type="text" name="name" class="form-control" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="text-secondary mb-1">GENERIC NAME <span class="text-danger">*</span></label>
                                        <input type="text" name="generic_name" class="form-control" required>
                                    </div>

                                </div>
                               <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="text-secondary mb-1">CATEGORY <span class="text-danger">*</span></label>
                                        <select name="category_id" class="form-control" required>
                                            <option value="">Select Category</option>
                                            <?php $__currentLoopData = $category; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $categories): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($categories->id); ?>"><?php echo e($categories->name); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="text-secondary mb-1">COMPANY</label>
                                        <input type="text" name="company" class="form-control" required>
                                    </div>
                                </div>
                               <div class="row mb-3">
                                     <div class="col-md-6">
                                        <label class="text-secondary mb-1">PURCHASE PRICE <span class="text-danger">*</span></label>
                                        <input type="text" name="purchase_price" class="form-control" required>
                                    </div>
                                     <div class="col-md-6">
                                        <label class="text-secondary mb-1">SALE PRICE <span class="text-danger">*</span></label>
                                        <input type="text" name="sale_price" class="form-control" required>
                                    </div>
                                    
                                </div>

                               <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="text-secondary mb-1">EFFECTS</label>
                                        <input type="text" name="effects" class="form-control" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="text-secondary mb-1">STORE BOX</label>
                                        <input type="text" name="store_box" class="form-control" required>
                                    </div>
                                </div>
                               <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="text-secondary mb-1">QUANTITY <span class="text-danger">*</span></label>
                                        <input type="text" name="quantity" class="form-control" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="text-secondary mb-1">EXPIRY DATE <span class="text-danger">*</span></label>
                                        <input type="date" name="expiry_date" class="form-control" required>
                                    </div>
                                </div>

                             <div class="row">
                                    <div class="text-end" style="margin-right: 10px;">
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                    </div>
                            </div>
                            </form>
                        </div>
            </div>
        </div>
    </div>
    </div>
    </div>
    
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home3/richcmhu/app.richcarehomeopathy.in/resources/views/admin/medicine/create.blade.php ENDPATH**/ ?>