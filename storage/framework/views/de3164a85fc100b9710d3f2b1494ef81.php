<?php $__env->startSection('content'); ?>
    <div class="conatiner-fluid content-inner mt-n5 py-0">
        <div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title">Edit Case</h4>
                            </div>
                            <a class="btn btn-primary" href="<?php echo e(route('admin.patient.cases.index')); ?>">Cases List</a>
                        </div>
                        <div class="card-body">
                            <form action="<?php echo e(route('admin.patient.cases.update', $case->id)); ?>" method="POST" enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PUT'); ?>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="fw-bold text-secondary mb-1">Date</label>
                                        <input type="date" name="date" value="<?php echo e($case->date); ?>" class="form-control" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="fw-bold text-secondary mb-1">Patient</label>
                                        <select name="patient_id" class="form-control" required>
                                            <option value="">Select patient</option>
                                            <?php $__currentLoopData = $patients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $patient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($patient->id); ?>" <?php echo e($case->patient_id == $patient->id ? 'selected' : ''); ?>><?php echo e($patient->name); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="fw-bold text-secondary mb-1">Title</label>
                                        <input type="text" name="title" value="<?php echo e($case->title); ?>" class="form-control">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="fw-bold text-secondary mb-1">Symptoms</label>
                                        <select name="symptom_id" class="form-control">
                                            <option value="">Select Symptoms</option>
                                            <?php $__currentLoopData = $symptoms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($item->id); ?>" <?php echo e($case->symptom_id == $item->id ? 'selected' : ''); ?>><?php echo e($item->name); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="fw-bold text-secondary mb-1">Diagnosis</label>
                                        <select name="diagnosis_id" class="form-control">
                                            <option value="">Select Diagnosis</option>
                                            <?php $__currentLoopData = $diagnoses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($item->id); ?>" <?php echo e($case->diagnosis_id == $item->id ? 'selected' : ''); ?>><?php echo e($item->disease_name); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>
									
                                    <div class="col-md-6">
                                        <label class="fw-bold text-secondary mb-1">Advice</label>
                                        <select name="advice_id" class="form-control">
                                            <option value="">Select Advice</option>
                                            <?php $__currentLoopData = $advices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($item->id); ?>" <?php echo e($case->advice_id == $item->id ? 'selected' : ''); ?>><?php echo e($item->name); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>
									
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="fw-bold text-secondary mb-1">Treatment</label>
                                        <select name="treatment_id" class="form-control">
                                            <option value="">Select Treatment</option>
                                            <?php $__currentLoopData = $treatments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($item->id); ?>" <?php echo e($case->treatment_id == $item->id ? 'selected' : ''); ?>><?php echo e($item->name); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="fw-bold text-secondary mb-1">History</label>
                                    <textarea name="history" class="form-control" id="doctorDesc"><?php echo e($case->history); ?></textarea>
                                </div>
								
                                <div class="mb-3">
                                    <label class="fw-bold text-secondary mb-1">Upload Image</label>
                                    <input type="file" name="image" class="form-control" id="image">
                                </div>
								
								<?php if($case->image): ?>
									<div class="mb-3">
										<img src="<?php echo e(asset('storage/app/public/'. $case->image)); ?>" height="120px" width="180px"/>
									</div>
								<?php endif; ?>
								
                                <div class="row">
                                    <div class="text-end" style="margin-right: 10px;">
                                        <button type="submit" class="btn btn-primary">Update</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <script>
        let departmentEditor;
        ClassicEditor
            .create(document.querySelector('#doctorDesc'))
            .then(editor => {
                departmentEditor = editor;
                editor.ui.view.editable.element.style.height = '300px';
            })
            .catch(error => {
                console.error('CKEditor initialization error:', error);
            });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home3/richcmhu/app.richcarehomeopathy.in/resources/views/admin/patients/case-records/edit.blade.php ENDPATH**/ ?>