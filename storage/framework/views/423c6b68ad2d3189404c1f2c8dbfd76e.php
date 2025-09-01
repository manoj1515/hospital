<?php $__env->startSection('content'); ?>
  
<div class="conatiner-fluid content-inner py-0">
   <div class="d-flex justify-content-end mb-3">
      <div class="header-title">
      </div>
      <a href="<?php echo e(route('admin.patient.create')); ?>" class="btn btn-outline-success">+ Add Patient</a>
   </div>
   <div class="row">
      <div class="col-md-12 col-lg-12">
         <div class="row row-cols-1">
            <div class="overflow-hidden d-slider1 ">
               <ul  class="p-0 m-0 mb-2 swiper-wrapper list-inline">
                  <li class="swiper-slide card card-slide" data-aos="fade-up" data-aos-delay="700">
                     <div class="card-body">
                        <div class="progress-widget">
                           <div id="circle-progress-01" class="text-center circle-progress-01 circle-progress circle-progress-primary" data-min-value="0" data-max-value="100" data-value="90" data-type="percent">
                              <svg class="card-slie-arrow icon-24" width="24"  viewBox="0 0 24 24">
                                 <path fill="currentColor" d="M5,17.59L15.59,7H9V5H19V15H17V8.41L6.41,19L5,17.59Z" />
                              </svg>
                           </div>
                           <div class="progress-detail">
                              <p  class="mb-2">Total Appointments</p>
                              <h4 class="counter"><?php echo e($totalAppointments); ?></h4>
                           </div>
                        </div>
                     </div>
                  </li>
                  <li class="swiper-slide card card-slide" data-aos="fade-up" data-aos-delay="900">
                     <div class="card-body">
                        <div class="progress-widget">
                           <div id="circle-progress-03" class="text-center circle-progress-01 circle-progress circle-progress-primary" data-min-value="0" data-max-value="100" data-value="70" data-type="percent">
                              <svg class="card-slie-arrow icon-24" width="24" viewBox="0 0 24 24">
                                 <path fill="currentColor" d="M19,6.41L17.59,5L7,15.59V9H5V19H15V17H8.41L19,6.41Z" />
                              </svg>
                           </div>
                           <div class="progress-detail">
                              <p  class="mb-2">Total Patients</p>
                              <h4 class="counter"><?php echo e($totalPatients); ?></h4>
                           </div>
                        </div>
                     </div>
                  </li>
                  <li class="swiper-slide card card-slide" data-aos="fade-up" data-aos-delay="1100">
                     <div class="card-body">
                        <div class="progress-widget">
                           <div id="circle-progress-05" class="text-center circle-progress-01 circle-progress circle-progress-primary" data-min-value="0" data-max-value="100" data-value="50" data-type="percent">
                              <svg class="card-slie-arrow icon-24" width="24px"  viewBox="0 0 24 24">
                                 <path fill="currentColor" d="M5,17.59L15.59,7H9V5H19V15H17V8.41L6.41,19L5,17.59Z" />
                              </svg>
                           </div>
                           <div class="progress-detail">
                              <p  class="mb-2">Total Case Records</p>
                              <h4 class="counter"><?php echo e($totalCaseRecords); ?></h4>
                           </div>
                        </div>
                     </div>
                  </li>
                  <li class="swiper-slide card card-slide" data-aos="fade-up" data-aos-delay="1100">
                     <div class="card-body">
                        <div class="progress-widget">
                           <div id="circle-progress-04" class="text-center circle-progress-01 circle-progress circle-progress-primary" data-min-value="0" data-max-value="100" data-value="50" data-type="percent">
                              <svg class="card-slie-arrow icon-24" width="24px"  viewBox="0 0 24 24">
                                 <path fill="currentColor" d="M5,17.59L15.59,7H9V5H19V15H17V8.41L6.41,19L5,17.59Z" />
                              </svg>
                           </div>
                           <div class="progress-detail">
                              <p  class="mb-2">Today Income</p>
                              <h4 class="counter"><?php echo e($todayIncome); ?></h4>
                           </div>
                        </div>
                     </div>
                  </li>
               </ul>
            </div>
         </div>
      </div>
	  
      <div class="col-md-12 col-lg-12 my-2">
    <!-- Today's Appointments -->
    <div class="shadow-lg p-2 table mb-4">
        <h5 class="my-2 text-center text-success">Today's Appointments</h5>
        <table class="table table-responsive">
            <thead class="thead-dark">
                <tr>
                    <th scope="col">Sr.</th>
                    <th scope="col">Patient Name</th>
                    <th scope="col">Contact</th>
                    <th scope="col">Appointment Time</th>
                    <th scope="col">Doctor</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $todaysAppointments ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $appointment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <th scope="row"><?php echo e($key + 1); ?></th>
                        <td><?php echo e($appointment->patient->name ?? '-'); ?></td>
                        <td><?php echo e($appointment->patient->phone ?? '-'); ?></td>
                        <td><?php echo e(Carbon::parse($appointment->appointment_date)->format('d M Y h:i A')); ?></td>
                        <td><?php echo e($appointment->doctor->name ?? '-'); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="text-center">No appointments for today.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Upcoming Appointments -->
    <div class="shadow-lg p-2 table">
        <h5 class="my-2 text-center text-primary">Upcoming Appointments</h5>
        <table class="table table-responsive">
            <thead class="thead-dark">
                <tr>
                    <th scope="col">Sr.</th>
                    <th scope="col">Patient Name</th>
                    <th scope="col">Contact</th>
                    <th scope="col">Appointment Time</th>
                    <th scope="col">Doctor</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $upcomingAppointments ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $appointment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <th scope="row"><?php echo e($key + 1); ?></th>
                        <td><?php echo e($appointment->patient->name ?? '-'); ?></td>
                        <td><?php echo e($appointment->patient->phone ?? '-'); ?></td>
                        <td><?php echo e(Carbon::parse($appointment->appointment_date)->format('d M Y h:i A')); ?></td>
                        <td><?php echo e($appointment->doctor->name ?? '-'); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="text-center">No upcoming appointments.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
	  <?php if(isset($monthlyBilling)): ?>
      <div class="row">
  
         <!-- Monthly Billing Chart -->
         <div class="col-md-6">
            <div class="card shadow-sm">
               <div class="card-header bg-primary text-white">
                  Monthly Billing
               </div>
               <div class="card-body">
                  <canvas id="monthlyBillingChart"></canvas>
               </div>
            </div>
         </div>
		 
         <!-- Daily Patients Chart -->
         <!---
			<div class="col-md-6">
            <div class="card shadow-sm">
               <div class="card-header bg-success text-white">
                  Daily Patients
               </div>
               <div class="card-body">
                  <canvas id="dailyPatientsChart"></canvas>
               </div>
            </div>
         </div>
		 --->
		 
      </div>
	  <?php endif; ?>
   </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
	<?php if(isset($monthlyBilling)): ?>
    new Chart(document.getElementById('monthlyBillingChart'), {
        type: 'bar',
        data: {
            labels: <?php echo json_encode(array_keys($monthlyBilling->toArray()), 15, 512) ?>, // Month names
            datasets: [{
                label: 'Monthly Billing (₹)',
                data: <?php echo json_encode(array_values($monthlyBilling->toArray()), 15, 512) ?>, // Amounts
                backgroundColor: 'rgba(54, 162, 235, 0.7)'
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
	
	<?php endif; ?>
	
	<?php if(isset($dailyPatients)): ?>

    // Daily Patients Chart (Already Dynamic)
    new Chart(document.getElementById('dailyPatientsChart'), {
        type: 'bar',
        data: {
            labels: <?php echo json_encode(array_keys($dailyPatients->toArray()), 15, 512) ?>,
            datasets: [{
                label: 'Patients',
                data: <?php echo json_encode(array_values($dailyPatients->toArray()), 15, 512) ?>,
                backgroundColor: 'rgba(255, 99, 132, 0.7)'
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
	
	<?php endif; ?>
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Dharmik\Downloads\well-known\resources\views/receptionist/dashboard/index.blade.php ENDPATH**/ ?>