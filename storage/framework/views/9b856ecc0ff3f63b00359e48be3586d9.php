<?php $__env->startSection('content'); ?>
<div class="conatiner-fluid content-inner mt-n5 py-0">
    <div class="row">
        <div class="col-md-12">
            <div class="card">

                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h4 class="card-title">Add Cases</h4>
                    </div>
                    <a class="btn btn-primary" href="<?php echo e(route('admin.patient.cases.report')); ?>">Cases Report List </a>
                </div>

                <div class="card-body">
                    <form action="<?php echo e(route('admin.patient.cases.updatecasedata', $case->id)); ?>" method="POST">
                        <?php echo csrf_field(); ?>

                        
                       <form action="<?php echo e(route('admin.patient.cases.update', $case->id)); ?>" method="POST">
					<?php echo csrf_field(); ?>
					<?php echo method_field('PUT'); ?>
					<div class="row mb-3">
						
						<div class="col-md-4">
							<label class="fw-bold text-secondary mb-1">Select Patient</label>
							<select name="patient_id" class="form-control" id="patientSelect" required>
								<option value="">-- Select Patient --</option>
								<?php $__currentLoopData = $patients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $patient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
									<option value="<?php echo e($patient->id); ?>"
										data-name="<?php echo e($patient->name); ?>"
										data-phone="<?php echo e($patient->phone); ?>"
										data-age="<?php echo e($patient->age); ?>"
										data-altphone="<?php echo e($patient->alternate_phone); ?>"
										data-occupation="<?php echo e($patient->occupation); ?>"
										data-address="<?php echo e($patient->address); ?>"
										data-marital="<?php echo e($patient->marital_status); ?>"
										<?php echo e($case->patient_id == $patient->id ? 'selected' : ''); ?>>
										<?php echo e($patient->name); ?>

									</option>
								<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
							</select>
						</div>

						
						<div class="col-md-4">
							<label class="fw-bold text-secondary mb-1">Select Doctor</label>
							<select name="doctor_id" class="form-control" required>
								<option value="">-- Select Doctor --</option>
								<?php $__currentLoopData = $doctors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doctor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
									<option value="<?php echo e($doctor->id); ?>" <?php echo e($case->doctor_id == $doctor->id ? 'selected' : ''); ?>>
										<?php echo e($doctor->name); ?>

									</option>
								<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
							</select>
						</div>

						
						<div class="col-md-4">
							<label class="fw-bold text-secondary mb-1">Date</label>
							<input type="date" name="date" class="form-control" value="<?php echo e($case->date); ?>" required>
						</div>
					</div>

                   
						<div id="patientDetails" style="border:1px solid #ccc; padding:15px; border-radius:8px; margin-bottom: 20px;">
							<h6 class="fw-bold text-primary">Patient Details</h6>
							<div class="row mb-2">
								<div class="col-md-4">
									<label class="text-secondary">Name</label>
									<input type="text" class="form-control" id="patient_name" name="patient_detail[name]" value="<?php echo e($case->patient_detail['name'] ?? ''); ?>">
								</div>
								<div class="col-md-4">
									<label class="text-secondary">Phone</label>
									<input type="text" class="form-control" id="patient_phone" name="patient_detail[phone]" value="<?php echo e($case->patient_detail['phone'] ?? ''); ?>">
								</div>
								<div class="col-md-4">
									<label class="text-secondary">Age</label>
									<input type="text" class="form-control" id="patient_age" name="patient_detail[age]" value="<?php echo e($case->patient_detail['age'] ?? ''); ?>">
								</div>
							</div>
							<div class="row mb-2">
								<div class="col-md-4">
									<label class="text-secondary">Alternate Phone</label>
									<input type="text" class="form-control" id="patient_altphone" name="patient_detail[altphone]" value="<?php echo e($case->patient_detail['altphone'] ?? ''); ?>">
								</div>
								<div class="col-md-4">
									<label class="text-secondary">Occupation</label>
									<input type="text" class="form-control" id="patient_occupation" name="patient_detail[occupation]" value="<?php echo e($case->patient_detail['occupation'] ?? ''); ?>">
								</div>
								<div class="col-md-4">
									<label class="text-secondary">Marital Status</label>
									<input type="text" class="form-control" id="patient_marital" name="patient_detail[marital]" value="<?php echo e($case->patient_detail['marital'] ?? ''); ?>">
								</div>
							</div>
							<div class="mb-2">
								<label class="text-secondary">Address</label>
								<input type="text" class="form-control" id="patient_address" name="patient_detail[address]" value="<?php echo e($case->patient_detail['address'] ?? ''); ?>">
							</div>
						</div>



                        
                        <div id="caseDetailsLayout" style="display: block; margin-top: 30px; border: 1px solid #ccc; padding: 15px; border-radius: 8px;">
                            <h5 class="fw-bold text-primary text-center mb-3">CASE DETAILS</h5>

                           
			<div class="d-flex justify-content-between align-items-center mb-2 mt-4">
				<h5 class="fw-bold text-primary mb-0">Presenting Complaints</h5>
				<button type="button" class="btn btn-sm btn-outline-primary" onclick="addDiagnosisInvestigationRow()">Add More</button>
			</div>

			<div id="diagnosisInvestigationRows">
			<?php
				$diagInvs = [];

				if (is_array($case->diagnosis_and_investigations)) {
					$diagInvs = $case->diagnosis_and_investigations;
				} elseif (is_string($case->diagnosis_and_investigations)) {
					$diagInvs = json_decode($case->diagnosis_and_investigations, true) ?? [];
				}
			?>

			<?php $__empty_1 = true; $__currentLoopData = $diagInvs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
				<div class="row g-2 align-items-end mb-2">
					<div class="col-md-5">
						<label>Diagnosis</label>
						<input type="text" name="diagnosis_list[]" class="form-control" value="<?php echo e($item['diagnosis'] ?? ''); ?>">
					</div>
					<div class="col-md-5">
						<label>Investigation</label>
						<input type="text" name="investigations[]" class="form-control" value="<?php echo e($item['investigation'] ?? ''); ?>">
					</div>
					<div class="col-md-2">
						<button type="button" class="btn btn-danger" onclick="removeDiagnosisRow(this)">Remove</button>
					</div>
				</div>
			<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
				
				<div class="row g-2 align-items-end mb-2">
					<div class="col-md-5">
						<label>Diagnosis</label>
						<input type="text" name="diagnosis_list[]" class="form-control">
					</div>
					<div class="col-md-5">
						<label>Investigation</label>
						<input type="text" name="investigations[]" class="form-control">
					</div>
					<div class="col-md-2">
						<button type="button" class="btn btn-danger" onclick="removeDiagnosisRow(this)">Remove</button>
					</div>
				</div>
			<?php endif; ?>

			</div>

									  
			<div class="mb-3">
				<label class="fw-bold">Past History with Treatment History</label>
				<textarea name="past_treatment_history" class="form-control" rows="4"><?php echo e(old('past_treatment_history', $case->past_treatment_history)); ?></textarea>
			</div>

			
			<div class="row mb-3">
				<div class="col-md-6">
					<label class="fw-bold text-primary">Menstrual History</label>
					<textarea name="menstrual_history" class="form-control" rows="3"><?php echo e(old('menstrual_history', $case->menstrual_history)); ?></textarea>
				</div>
				<div class="col-md-6">
					<label class="fw-bold text-primary">Obstetric History</label>
					<textarea name="obstetric_history" class="form-control" rows="3"><?php echo e(old('obstetric_history', $case->obstetric_history)); ?></textarea>
				</div>
			</div>

									   
			<div class="mb-3">
				<label class="fw-bold text-primary">Family History</label>
				<div class="row mb-2">
					<div class="col-md-4">
						<label>F:</label>
						<input type="text" name="fh_f" class="form-control" value="<?php echo e(old('fh_f', $case->fh_f)); ?>">
					</div>
					<div class="col-md-4">
						<label>B:</label>
						<input type="text" name="fh_b" class="form-control" value="<?php echo e(old('fh_b', $case->fh_b)); ?>">
					</div>
					<div class="col-md-4">
						<label>Paternal Side:</label>
						<input type="text" name="fh_paternal" class="form-control" value="<?php echo e(old('fh_paternal', $case->fh_paternal)); ?>">
					</div>
				</div>
				<div class="row mb-2">
					<div class="col-md-4">
						<label>M:</label>
						<input type="text" name="fh_m" class="form-control" value="<?php echo e(old('fh_m', $case->fh_m)); ?>">
					</div>
					<div class="col-md-4">
						<label>S:</label>
						<input type="text" name="fh_s" class="form-control" value="<?php echo e(old('fh_s', $case->fh_s)); ?>">
					</div>
					<div class="col-md-4">
						<label>Maternal Side:</label>
						<input type="text" name="fh_maternal" class="form-control" value="<?php echo e(old('fh_maternal', $case->fh_maternal)); ?>">
					</div>
				</div>
			</div>


										
			<div class="row mb-3">
				<div class="col-md-6">
					<label class="fw-bold text-primary">Physical Appearance</label>
					<textarea name="physical_appearance" class="form-control mb-2" rows="2" placeholder="Built & Nourishment"><?php echo e(old('physical_appearance', $case->physical_appearance)); ?></textarea>
					<input type="text" name="bp" class="form-control mb-2" placeholder="B.P." value="<?php echo e(old('bp', $case->vitals['bp'] ?? '')); ?>">
					<input type="text" name="weight" class="form-control mb-2" placeholder="Weight" value="<?php echo e(old('weight', $case->vitals['weight'] ?? '')); ?>">
					<input type="text" name="height" class="form-control mb-2" placeholder="Height" value="<?php echo e(old('height', $case->vitals['height'] ?? '')); ?>">
					<input type="text" name="temp" class="form-control mb-2" placeholder="Temp" value="<?php echo e(old('temp', $case->vitals['temp'] ?? '')); ?>">
				</div>

				<div class="col-md-6">
					<label class="fw-bold text-primary">General Physical Examination</label>
					<textarea name="general_physical_exam" class="form-control mb-3" rows="3" placeholder="General Physical Examination"><?php echo e(old('general_physical_exam', $case->general_physical_exam)); ?></textarea>

					<label class="fw-bold text-primary">Local Examination</label>
					<textarea name="local_exam" class="form-control" rows="3" placeholder="Local Examination"><?php echo e(old('local_exam', $case->local_exam)); ?></textarea>
				</div>
			</div>


									   
			<div class="mb-3">
				<label class="fw-bold text-primary">Differential Diagnosis of Remedies</label>
				<div id="differentialDiagnosisContainer">
				   <?php
				$remedies = is_string($case->remedies)
					? json_decode($case->remedies, true)
					: ($case->remedies ?? []);
			?>
					<?php if(!empty($remedies)): ?>
						<?php $__currentLoopData = $remedies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $remedy): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
							<div class="row mb-2">
								<div class="col-md-11">
									<input type="text" name="remedies[]" class="form-control" value="<?php echo e($remedy); ?>" placeholder="Remedy">
								</div>
								<div class="col-md-1 text-end">
									<button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)">×</button>
								</div>
							</div>
						<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
					<?php else: ?>
						<div class="row mb-2">
							<div class="col-md-11">
								<input type="text" name="remedies[]" class="form-control" placeholder="Remedy">
							</div>
							<div class="col-md-1 text-end">
								<button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)">×</button>
							</div>
						</div>
					<?php endif; ?>
				</div>
				<button type="button" class="btn btn-sm btn-outline-primary" onclick="addRemedyRow()">Add Remedy</button>
				
				
				
			</div>




            
			<div class="row mb-3">
				<div class="col-12">
					<label class="fw-bold text-primary">PHYSICAL GENERALS</label>
				</div>

				<div class="col-md-6">
					<div class="mb-2">
						<label>Appetite:</label>
						<input type="text" name="appetite" class="form-control" value="<?php echo e(old('appetite', $case->appetite ?? '')); ?>">
					</div>
					<div class="mb-2">
						<label>Hunger:</label>
						<input type="text" name="hunger" class="form-control" value="<?php echo e(old('hunger', $case->hunger ?? '')); ?>">
					</div>
					<div class="mb-2">
						<label>Thermals / Tolerance to Heat or Cold:</label>
						<input type="text" name="thermals" class="form-control" value="<?php echo e(old('thermals', $case->thermals ?? '')); ?>">
					</div>
					<div class="mb-2">
						<label>Thirst:</label>
						<input type="text" name="thirst" class="form-control" value="<?php echo e(old('thirst', $case->thirst ?? '')); ?>">
					</div>
					<div class="mb-2">
						<label>Cravings:</label>
						<input type="text" name="cravings" class="form-control" value="<?php echo e(old('cravings', $case->cravings ?? '')); ?>">
					</div>
					<div class="mb-2">
						<label>Aversions:</label>
						<input type="text" name="aversions" class="form-control" value="<?php echo e(old('aversions', $case->aversions ?? '')); ?>">
					</div>
					<div class="mb-2">
						<label>Bladder:</label>
						<input type="text" name="bladder" class="form-control" value="<?php echo e(old('bladder', $case->bladder ?? '')); ?>">
					</div>
					<div class="mb-2">
						<label>Bowels:</label>
						<input type="text" name="bowels" class="form-control" value="<?php echo e(old('bowels', $case->bowels ?? '')); ?>">
					</div>
					<div class="mb-2">
						<label>Perspiration:</label>
						<input type="text" name="perspiration" class="form-control" value="<?php echo e(old('perspiration', $case->perspiration ?? '')); ?>">
					</div>
					<div class="mb-2">
						<label>Sleep:</label>
						<input type="text" name="sleep" class="form-control" value="<?php echo e(old('sleep', $case->sleep ?? '')); ?>">
					</div>
					<div class="mb-2">
						<label>Sleep Position:</label>
						<input type="text" name="sleep_position" class="form-control" value="<?php echo e(old('sleep_position', $case->sleep_position ?? '')); ?>">
					</div>
					<div class="mb-2">
						<label>Dreams:</label>
						<input type="text" name="dreams" class="form-control" value="<?php echo e(old('dreams', $case->dreams ?? '')); ?>">
					</div>
				</div>

				<div class="col-md-6">
					<div class="mb-2">
						<label>Sensitivity to Light, Smell, Noise etc.:</label>
						<input type="text" name="sensitivity" class="form-control" value="<?php echo e(old('sensitivity', $case->sensitivity ?? '')); ?>">
					</div>
					<div class="mb-2">
						<label>Tongue:</label>
						<input type="text" name="tongue" class="form-control" value="<?php echo e(old('tongue', $case->tongue ?? '')); ?>">
					</div>
					<div class="mb-2">
						<label>Sun Aggravation:</label>
						<input type="text" name="sun_aggravation" class="form-control" value="<?php echo e(old('sun_aggravation', $case->sun_aggravation ?? '')); ?>">
					</div>
				</div>
			</div>
			
			
			
			
			<div class="row mb-3">
				<div class="col-12">
					<label class="fw-bold text-primary">MENTAL GENERALS / DISPOSITION</label>
				</div>

				<div class="col-md-6">
					<div class="mb-2">
						<label>Will:</label>
						<input type="text" name="will" class="form-control" value="<?php echo e(old('will', $case->will ?? '')); ?>">
					</div>
					<div class="mb-2">
						<label>Intellect:</label>
						<input type="text" name="intellect" class="form-control" value="<?php echo e(old('intellect', $case->intellect ?? '')); ?>">
					</div>
					<div class="mb-2">
						<label>Morals:</label>
						<input type="text" name="morals" class="form-control" value="<?php echo e(old('morals', $case->morals ?? '')); ?>">
					</div>
				</div>

				<div class="col-md-6">
					<div class="mb-2">
						<label>Speed / Reaction:</label>
						<input type="text" name="speed_reaction" class="form-control" value="<?php echo e(old('speed_reaction', $case->speed_reaction ?? '')); ?>">
					</div>
					<div class="mb-2">
						<label>Fears:</label>
						<input type="text" name="fears" class="form-control" value="<?php echo e(old('fears', $case->fears ?? '')); ?>">
					</div>
				</div>
			</div>
			
			
			
			
			
			<div class="row mb-3">
				<div class="col-12">
					<label class="fw-bold text-primary">PRO Comment</label>
				</div>

				<div class="col-md-12">
					<div class="mb-2">
						<input type="text" name="bro_code" class="form-control" value="<?php echo e(old('bro_code', $case->bro_code ?? '')); ?>">
					</div>
				</div>
			</div>
			




<div class="mb-3">
    <label class="fw-bold text-primary">Doctor Comments</label>
    <textarea name="doctor_comments" class="form-control" rows="5" placeholder="Enter doctor's comments here..."><?php echo e(old('doctor_comments', $case->doctor_comments)); ?></textarea>
</div><div class="text-end mt-4">
                                <button type="submit" class="btn btn-primary">Update</button>
                            </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('patientSelect').addEventListener('change', function () {
        const selected = this.options[this.selectedIndex];
        const patientId = this.value;

        if (patientId) {
            document.getElementById('patientDetails').style.display = 'block';
            document.getElementById('caseDetailsLayout').style.display = 'block';

            document.getElementById('patient_name').value = selected.getAttribute('data-name');
            document.getElementById('patient_phone').value = selected.getAttribute('data-phone');
            document.getElementById('patient_age').value = selected.getAttribute('data-age');
            document.getElementById('patient_altphone').value = selected.getAttribute('data-altphone');
            document.getElementById('patient_occupation').value = selected.getAttribute('data-occupation');
            document.getElementById('patient_address').value = selected.getAttribute('data-address');
            document.getElementById('patient_marital').value = selected.getAttribute('data-marital');
        } else {
            document.getElementById('patientDetails').style.display = 'none';
            document.getElementById('caseDetailsLayout').style.display = 'none';
        }
    });

    function addDiagnosisInvestigationRow() {
        const container = document.getElementById('diagnosisInvestigationContainer');
        const row = document.createElement('div');
        row.className = 'row mb-2';
        row.innerHTML = `
            <div class="col-md-6">
                <textarea name="diagnosis_list[]" class="form-control" rows="1" placeholder="Diagnosis"></textarea>
            </div>
            <div class="col-md-6">
                <textarea name="investigations[]" class="form-control" rows="1" placeholder="Investigation"></textarea>
            </div>
        `;
        container.appendChild(row);
    }

    function addRemedyRow() {
        const container = document.getElementById('differentialDiagnosisContainer');
        const currentCount = container.querySelectorAll('.row').length;
        if (currentCount < 10) {
            const row = document.createElement('div');
            row.className = 'row mb-2';
            row.innerHTML = `
                <div class="col-md-11">
                    <input type="text" name="remedies[]" class="form-control" placeholder="Remedy">
                </div>
                <div class="col-md-1 text-end">
                    <button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)">×</button>
                </div>
            `;
            container.appendChild(row);
        }
    }

    function removeRow(button) {
        const row = button.closest('.row');
        row.remove();
    }
	
	   function addDiagnosisInvestigationRow() {
        const container = document.getElementById('diagnosisInvestigationRows');
        if (container.children.length >= 10) return;

        const row = document.createElement('div');
        row.className = 'row g-2 align-items-end mb-2';
        row.innerHTML = `
            <div class="col-md-5">
                <input type="text" name="diagnosis_list[]" class="form-control" placeholder="Diagnosis">
            </div>
            <div class="col-md-5">
                <input type="text" name="investigations[]" class="form-control" placeholder="Investigation">
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger" onclick="removeDiagnosisRow(this)">Remove</button>
            </div>
        `;
        container.appendChild(row);
    }

    function removeDiagnosisRow(button) {
        const container = document.getElementById('diagnosisInvestigationRows');
        if (container.children.length > 1) {
            button.closest('.row').remove();
        }
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home3/richcmhu/app.richcarehomeopathy.in/resources/views/admin/patients/case-records/editreport.blade.php ENDPATH**/ ?>