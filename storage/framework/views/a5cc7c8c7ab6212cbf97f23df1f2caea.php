<?php $__env->startSection('content'); ?>
<div class="container-fluid content-inner py-0">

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
        <div class="col-md-12">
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
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Dharmik\Downloads\well-known\resources\views/doctor/dashboard/index.blade.php ENDPATH**/ ?>