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
                    <form action="<?php echo e(route('admin.patient.cases.storecasedata')); ?>" method="POST">
                        <?php echo csrf_field(); ?>

                        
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
                                            data-marital="<?php echo e($patient->marital_status); ?>">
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
                                        <option value="<?php echo e($doctor->id); ?>"><?php echo e($doctor->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="fw-bold text-secondary mb-1">Date</label>
                                <input type="date" name="date" class="form-control" required>
                            </div>
                        </div>

                        
                        <div id="patientDetails" style="display:none; border:1px solid #ccc; padding:15px; border-radius:8px; margin-bottom: 20px;">
    <h6 class="fw-bold text-primary">Patient Details</h6>
    <div class="row mb-2">
        <div class="col-md-4">
            <label class="text-secondary">Name</label>
            <input type="text" class="form-control" id="patient_name" name="patient_detail[name]">
        </div>
        <div class="col-md-4">
            <label class="text-secondary">Phone</label>
            <input type="text" class="form-control" id="patient_phone" name="patient_detail[phone]">
        </div>
        <div class="col-md-4">
            <label class="text-secondary">Age</label>
            <input type="text" class="form-control" id="patient_age" name="patient_detail[age]">
        </div>
    </div>
    <div class="row mb-2">
        <div class="col-md-4">
            <label class="text-secondary">Alternate Phone</label>
            <input type="text" class="form-control" id="patient_altphone" name="patient_detail[altphone]">
        </div>
        <div class="col-md-4">
            <label class="text-secondary">Occupation</label>
            <input type="text" class="form-control" id="patient_occupation" name="patient_detail[occupation]">
        </div>
        <div class="col-md-4">
            <label class="text-secondary">Marital Status</label>
            <input type="text" class="form-control" id="patient_marital" name="patient_detail[marital]">
        </div>
    </div>
    <div class="mb-2">
        <label class="text-secondary">Address</label>
        <input type="text" class="form-control" id="patient_address" name="patient_detail[address]">
    </div>
</div>


                        
                        <div id="caseDetailsLayout" style="display: none; margin-top: 30px; border: 1px solid #ccc; padding: 15px; border-radius: 8px;">
                            <h5 class="fw-bold text-primary text-center mb-3">CASE DETAILS</h5>

                           
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h5 class="fw-bold text-primary mb-0">Presenting Complaints</h5>
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="addDiagnosisInvestigationRow()">Add More</button>
                            </div>
                            <div id="diagnosisInvestigationRows">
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
                            </div>

                            <div class="mb-3">
                                <label class="fw-bold">Past History with Treatment History</label>
                                <textarea name="past_treatment_history" class="form-control" rows="4"></textarea>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="fw-bold text-primary">Menstrual History</label>
                                    <textarea name="menstrual_history" class="form-control" rows="3"></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="fw-bold text-primary">Obstetric History</label>
                                    <textarea name="obstetric_history" class="form-control" rows="3"></textarea>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="fw-bold text-primary">Family History</label>
                                <div class="row mb-2">
                                    <div class="col-md-4">
                                        <label>F:</label>
                                        <input type="text" name="fh_f" class="form-control">
                                    </div>
                                    <div class="col-md-4">
                                        <label>B:</label>
                                        <input type="text" name="fh_b" class="form-control">
                                    </div>
                                    <div class="col-md-4">
                                        <label>Paternal Side:</label>
                                        <input type="text" name="fh_paternal" class="form-control">
                                    </div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-md-4">
                                        <label>M:</label>
                                        <input type="text" name="fh_m" class="form-control">
                                    </div>
                                    <div class="col-md-4">
                                        <label>S:</label>
                                        <input type="text" name="fh_s" class="form-control">
                                    </div>
                                    <div class="col-md-4">
                                        <label>Maternal Side:</label>
                                        <input type="text" name="fh_maternal" class="form-control">
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="fw-bold text-primary">Physical Appearance</label>
                                    <textarea name="physical_appearance" class="form-control mb-2" rows="2" placeholder="Built & Nourishment"></textarea>
                                    <input type="text" name="bp" class="form-control mb-2" placeholder="B.P.">
                                    <input type="text" name="weight" class="form-control mb-2" placeholder="Weight">
                                    <input type="text" name="height" class="form-control mb-2" placeholder="Height">
                                    <input type="text" name="temp" class="form-control mb-2" placeholder="Temp">
                                </div>
                                <div class="col-md-6">
                                    <label class="fw-bold text-primary">General Physical Examination</label>
                                    <textarea name="general_physical_exam" class="form-control mb-3" rows="3" placeholder="General Physical Examination"></textarea>
                                    <label class="fw-bold text-primary">Local Examination</label>
                                    <textarea name="local_exam" class="form-control" rows="3" placeholder="Local Examination"></textarea>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="fw-bold text-primary">Differential Diagnosis of Remedies</label>
                                <div id="differentialDiagnosisContainer">
                                    <div class="row mb-2">
                                        <div class="col-md-11">
                                            <input type="text" name="remedies[]" class="form-control" placeholder="Remedy">
                                        </div>
                                        <div class="col-md-1 text-end">
                                            <button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)">×</button>
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="addRemedyRow()">Add Remedy</button>
                            </div>
<div class="mb-3">
    <label class="fw-bold text-primary">Doctor Comments</label>
    <textarea name="doctor_comments" class="form-control" rows="5" placeholder="Enter doctor's comments here..."></textarea>
</div>
                            <div class="text-end mt-4">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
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
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home3/richcmhu/app.richcarehomeopathy.in/resources/views/admin/patients/case-records/createreport.blade.php ENDPATH**/ ?>