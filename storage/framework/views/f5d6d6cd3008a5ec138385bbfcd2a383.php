<?php $__env->startSection('content'); ?>
<div class="container-fluid content-inner py-0">
     <div class="row">
        <div class="col-md-12 mb-3 d-flex justify-content-end">
            <?php if(auth()->user()->role === 'doctor'): ?>
                <a href="<?php echo e(route('doctor.dashboard.export')); ?>" class="btn btn-success">
                    Export Excel Data
                </a>
            <?php endif; ?>
        </div>

    <div class="row">
        <!-- Today Appointments -->
        <div class="col-md-12">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    Today's Appointments
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Patient</th>
                                <th>Doctor</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = ($todayAppointments ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $appointment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><?php echo e($key+1); ?></td>
                                    <td>
                                        <?php echo e($appointment->patient->name ?? 'N/A'); ?> <br>
                                        <small><?php echo e($appointment->patient->phone ?? ''); ?></small>
                                    </td>
                                    <td><?php echo e($appointment->doctor->name ?? 'N/A'); ?></td>
                                    <td><?php echo e(\Carbon\Carbon::parse($appointment->appointment_date)->format('d M Y')); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted">No appointments today</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Upcoming Appointments -->
        <!-- <div class="col-md-12">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-success text-white">
                    Upcoming Appointments
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Patient</th>
                                <th>Doctor</th>
                                <th>Date</th>
                                <th>Feedback / Reason</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = ($upcomingAppointments ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $appointment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><?php echo e($key+1); ?></td>
                                    <td>
                                        <?php echo e($appointment->patient->name ?? 'N/A'); ?> <br>
                                        <small><?php echo e($appointment->patient->phone ?? ''); ?></small>
                                    </td>
                                    <td><?php echo e($appointment->doctor->name ?? 'N/A'); ?></td>
                                    <td><?php echo e(\Carbon\Carbon::parse($appointment->appointment_date)->format('d M Y')); ?></td>
                                    <td>
                                        <input type="text" name="feedback[<?php echo e($appointment->id); ?>]"
                                               class="form-control"
                                               placeholder="Enter reason if not visiting">
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted">No upcoming appointments</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div> -->
        <!-- Upcoming Appointments -->
<div class="col-md-12">
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-success text-white">
            Upcoming Appointments
        </div>
        <div class="card-body table-responsive">

            <?php if(session('success')): ?>
                <div class="alert alert-success"><?php echo e(session('success')); ?></div>
            <?php endif; ?>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Date</th>
                        <th>Future Date</th>
                        <th>Feedback / Reason</th>
                         <th>Action</th>
                         <th>Postpone</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = ($upcomingAppointments ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $appointment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($key+1); ?></td>
                            <td>
                                <?php echo e($appointment->patient->name ?? 'N/A'); ?> <br>
                                <small><?php echo e($appointment->patient->phone ?? ''); ?></small>
                            </td>
                            <td><?php echo e($appointment->doctor->name ?? 'N/A'); ?></td>
                            <td><?php echo e(\Carbon\Carbon::parse($appointment->appointment_date)->format('d M Y')); ?>

                               
                            </td>
                        <td><!-- Postpone Form (date + button inline) -->
                            <form action="<?php echo e(route('appointments.postpone')); ?>" method="POST" class="d-flex align-items-center">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="appointment_id" value="<?php echo e($appointment->id); ?>">
                                <input type="date" name="new_date" class="form-control form-control-sm me-2" required>
                                <button type="submit" class="btn btn-sm btn-success">Future Date</button>
                            </form></td>

                            <td>
                                <form action="<?php echo e(route('appointments.feedback')); ?>" method="POST" class="d-flex">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="appointment_id" value="<?php echo e($appointment->id); ?>">
                                    <input type="text"
                                           name="feedback"
                                           class="form-control me-2"
                                           value="<?php echo e($appointment->feedback ?? ''); ?>"
                                           placeholder="Enter reason...">
                                    <button type="submit" class="btn btn-sm btn-primary">Save</button>
                                </form>
                               
                                
                            </td>
                            <td>
                                <?php echo e($appointment->feedback ?? '-'); ?>

                            </td>
                            <td>
                                <!-- Delete/Postpone button -->
                                <form action="<?php echo e(route('appointments.delete')); ?>" method="POST" onsubmit="return confirm('Are you sure you want to postpond this appointment?');">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="appointment_id" value="<?php echo e($appointment->id); ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">postpond</button>
                                </form>
                            </td>

                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">No upcoming appointments</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\manoj\work\well-known\resources\views/doctor/dashboard/index.blade.php ENDPATH**/ ?>