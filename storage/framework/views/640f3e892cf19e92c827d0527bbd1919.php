<?php $__env->startSection('content'); ?>

<style>
    .modal-xl {
        max-width: 80% !important;
        width: 80% !important;
    }
</style>

<div class="container-fluid content-inner mt-n5 py-0">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between mb-2">
                    <div class="header-title">
                        <h4><?php echo e($title); ?></h4>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="invoiceTable" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
									<th>Action</th>
                                    <th>Name</th>
									<th>Contact no</th>
                                    <th>Email</th>
                                    <th>Created</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- View Invoice Modal -->
<div class="modal fade" id="viewInvoiceModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Invoice Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="invoiceDetail">
                <div class="text-center">Loading...</div>
            </div>
        </div>
    </div>
</div>






<?php
	$hospitalId = auth()->user()->hospital_id;
	$doctors = \App\Models\User::where('role', 'doctor')
	->where('hospital_id', $hospitalId)
	->when(auth()->user()->role === 'receptionist', function ($query) {
		$query->where('branch_id', auth()->user()->branch_id);
	})
	->get();
?>

<!-- Modal -->
<div class="modal fade" id="appointmentModal" tabindex="-1" aria-labelledby="appointmentModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="appointmentModalLabel">Create Appointment  <span id="patientInfo"></span></h5>
        <button type="button" class="btn-close" aria-label="Close" onclick="closeModal('appointmentModal')"></button>
      </div>

      <div class="modal-body">
        <div class="conatiner-fluid content-inner mt-n5 py-0">
          <div>
            <div class="row">
              <div class="col-md-12">
                <div class="card">
                  <hr style="color: blue;">
                  <div class="card-body">
                    <form action="<?php echo e(route('admin.appointments.customCreate')); ?>" method="POST">
                      <?php echo csrf_field(); ?>
					  <input type="hidden" id="leadID" name="lead_id" />
                      <h5 class="mt-4"><i class="fas fa-calendar-check"></i> APPOINTMENT DETAILS</h5>
                      <div style="height: 1px; background-color: hsl(120, 80%, 46%); margin: 20px 0;"></div>
                      <div class="card p-3">
                        <div class="row">
                          <div class="col-md-6 mb-3">
                            <label for="doctor_id" class="form-label fw-bold">Select Doctor <span class="text-danger">*</span></label>
                            <select name="doctor_id" id="doctor_id" class="form-select" required>
                              <option value="">-- Select Doctor --</option>
							  <?php $__currentLoopData = $doctors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doctor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
								<option value="<?php echo e($doctor->id); ?>"><?php echo e($doctor->name); ?></option>
							  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
							  
                            </select>
                          </div>

                          <div class="col-md-6 mb-3">
                            <label for="visit_type" class="form-label fw-bold">Visit Type <span class="text-danger">*</span></label>
                            <select name="visit_type" id="visit_type" class="form-select" required>
                              <option value="">-- Select Visit Type --</option>
                            </select>
                          </div>
                        </div>

                        <div class="row mb-3">
                          <div class="col-md-6">
                            <label for="appointment_date" class="form-label fw-bold">Appointment Date <span class="text-danger">*</span></label>
                            <input type="date" name="appointment_date" id="appointment_date" class="form-control" required>
                          </div>

                          <div class="col-md-6">
                            <label for="time_slot" class="form-label">Available Time Slots <span class="text-danger">*</span></label>
                            <select class="form-select" id="time_slot" name="time_slot" required>
                              <option value="">-- Select Time Slot --</option>
                            </select>
                          </div>
                        </div>
                      </div>

                      <h5 class="mt-4"><i class="fas fa-calendar-check"></i> PAYMENT DETAILS</h5>
                      <div style="height: 1px; background-color: hsl(14, 80%, 46%); margin: 20px 0;"></div>
                      <div class="card p-3">
                        <div class="row mb-3">
                          <div class="col-md-6">
                            <label for="visit_charge" class="form-label fw-bold">Visit Charges</label>
                            <input type="text" name="visit_charges" class="form-control" id="visit_charge" readonly>
                          </div>

                          <div class="col-md-6">
                            <label for="discount" class="form-label fw-bold">Discount</label>
                            <input type="number" name="discount" id="discount" class="form-control" value="0" min="0">
                          </div>
                        </div>
                        <div class="row mb-3">
                          <div class="col-md-6">
                            <label for="total_amount" class="form-label fw-bold">Total Amount</label>
                            <input type="text" name="total_amount" class="form-control" id="total_amount" readonly>
                          </div>
                        </div>
						
						<div class="mb-3">
							<label for="notes" class="form-label fw-bold">Status</label>
							 <select name="status" id="status" class="form-control form-control-lg shadow-sm">
								<option value="Pending Confirmation">Pending Confirmation</option>
								<option value="Confirmed">Confirmed</option>
								<option value="Treated">Treated</option>
								<option value="Cancelled">Cancelled</option>
							 </select>
						</div>
						
						<div class="mb-3">
							<label for="notes" class="form-label fw-bold">Additional Notes</label>
							<textarea name="notes" class="form-control form-control-lg shadow-sm" rows="3" placeholder="Additional details..."></textarea>
						</div>
                      </div>
                      <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Book Appointment
                      </button>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
	  
    </div>
  </div>
</div>

<script>
  // Bootstrap 5 show/hide by ID
  function openModal(id){
    const el = document.getElementById(id);
    const modal = bootstrap.Modal.getOrCreateInstance(el);
    modal.show();
  }
  function closeModal(id){
    const el = document.getElementById(id);
    const modal = bootstrap.Modal.getOrCreateInstance(el);
    modal.hide();
  }

  // Optional: toggle payment sections
  document.addEventListener('DOMContentLoaded', function () {
    const payNow = document.getElementById('pay_now');
    const modeDiv = document.getElementById('payment_mode_div');
    const cardFields = document.getElementById('card_fields');
    const paymentMode = document.getElementById('payment_mode');

    if (payNow) {
      payNow.addEventListener('change', () => {
        modeDiv.style.display = payNow.checked ? '' : 'none';
        cardFields.style.display = (payNow.checked && paymentMode.value === 'card') ? '' : 'none';
      });
    }
    if (paymentMode) {
      paymentMode.addEventListener('change', () => {
        cardFields.style.display = (paymentMode.value === 'card' && (payNow && payNow.checked)) ? '' : 'none';
      });
    }
  });
</script>







<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>



function openPop(pass){
	$("#leadID").val(pass.getAttribute("data-id"));
	$("#appointmentModal").modal("show");
	$("#patientInfo").html("<code>("+pass.getAttribute("data-name")+" - "+pass.getAttribute("data-mobile")+")</code>");
	
}


$(document).ready(function () {
    $('#invoiceTable').DataTable({
		processing: true,
		serverSide: true,
		ajax: "<?php echo e($route); ?>",
		columns: [
			{ data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
			{ data: 'action', name: 'action', orderable: false, searchable: false },
			{ data: 'name', name: 'name' },
			{ data: 'phone', name: 'phone' },
			{ data: 'email', name: 'email' },
			{ data: 'created_at', name: 'created_at' }
			
		]
	});

    $(document).on('click', '.view-invoice', function () {
        let id = $(this).data('id');
        $('#invoiceDetail').html('<div class="text-center">Loading...</div>');
        $('#viewInvoiceModal').modal('show');

        $.get("<?php echo e(url('admin/invoices/show')); ?>/" + id, function (data) {
            let html = `<h5>Invoice #${data.invoice_number}</h5>
                <p><strong>Patient:</strong> ${data.patient.name}</p>
                <p><strong>Type:</strong> ${data.invoice_type}</p>
                <p><strong>Date:</strong> ${data.invoice_date}</p>
                <p><strong>Total:</strong> ₹${data.total_amount}</p>
                <p><strong>Tax:</strong> ₹${data.tax}</p>
                <p><strong>Discount:</strong> ₹${data.discount}</p>
                <p><strong>Grand Total:</strong> ₹${data.grand_total}</p>
                <hr>
                <h6>Items:</h6>
                <ul>`;
            if (Array.isArray(data.items)) {
                data.items.forEach((item, index) => {
                    html += `<li><strong>${item.item_name ?? 'Item'}</strong>: ₹${item.amount ?? 0}<br/><small>${item.description ?? ''}</small></li>`;
                });
            } else {
                html += `<li>No items listed.</li>`;
            }
            html += '</ul>';
            $('#invoiceDetail').html(html);
        });
    });
});
</script>





<script>
   const BASE_URL = "<?php echo e(url('/')); ?>";
    document.getElementById('doctor_id').addEventListener('change', function () {
        const doctorId = this.value;
        const visitTypeSelect = document.getElementById('visit_type');
        visitTypeSelect.innerHTML = '<option value="">Loading...</option>';

        if (!doctorId) {
            visitTypeSelect.innerHTML = '<option value="">-- Select Visit Type --</option>';
            return;
        }

        fetch(`${BASE_URL}/admin/get-visit-types/${doctorId}`)
            .then(response => response.json())
            .then(data => {
                visitTypeSelect.innerHTML = '<option value="">-- Select Visit Type --</option>';
                if (data.visit_types.length > 0) {
                    data.visit_types.forEach(vt => {
                        const option = document.createElement('option');
                        option.value = vt.id;
                        option.textContent = vt.visit_description;
                        visitTypeSelect.appendChild(option);
                    });
                } else {
                    visitTypeSelect.innerHTML = '<option value="">No Visit Types Found</option>';
                }
            })
            .catch(error => {
                visitTypeSelect.innerHTML = '<option value="">Error loading visit types</option>';
                console.error('Error:', error);
            });
    });

document.getElementById('visit_type').addEventListener('change', function () {
    const doctorId = document.getElementById('doctor_id').value;
    const visitTypeId = this.value;
    const visitChargeInput = document.getElementById('visit_charge');
    const totalAmountInput = document.getElementById('total_amount');
    visitChargeInput.value = 'Loading...';

    if (doctorId && visitTypeId) {
        fetch(`${BASE_URL}/admin/get-visit-charge/${doctorId}/${visitTypeId}`)
            .then(res => res.json())
            .then(data => {
                visitChargeInput.value = data.visit_charges ? `${data.visit_charges}` : 'N/A';
                totalAmountInput.value = data.visit_charges ? `${data.visit_charges}` : 'N/A';
            });
    } else {
        visitChargeInput.value = '';
        totalAmountInput.value = '';
    }
});

    
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const visitChargeInput = document.getElementById('visit_charge');
    const discountInput = document.getElementById('discount');
    const totalAmountInput = document.getElementById('total_amount');

    function calculateTotal() {
        const charge = parseFloat(visitChargeInput.value) || 0;
        const discount = parseFloat(discountInput.value) || 0;
        const total = Math.max(charge - discount, 0);
        totalAmountInput.value = total.toFixed(2);
    }

    function setVisitChargeAndTotal(charge) {
        visitChargeInput.value = charge;
        discountInput.value = 0;
        totalAmountInput.value = charge.toFixed(2);
    }

    discountInput.addEventListener('input', calculateTotal);
    visitChargeInput.addEventListener('input', calculateTotal);

    window.setVisitChargeFromApi = function(charge) {
        setVisitChargeAndTotal(charge);
    };
});
</script>



<script>
document.getElementById('appointment_date').addEventListener('change', function () {
    const date = this.value;
    const doctorId = document.getElementById('doctor_id').value;
    const timeslot = document.getElementById('time_slot');
    timeslot.innerHTML = '<option value="">Loading...</option>';
    if (!doctorId || !date) return;

    fetch(`${BASE_URL}/admin/schedule/slots?doctor_id=${doctorId}&date=${date}`)
        .then(response => response.json())
        .then(data => {
            const timeSlotDropdown = document.getElementById('time_slot');
            timeSlotDropdown.innerHTML = '<option value="">-- Select Time Slot --</option>';
            data.slots.forEach(slot => {
                const option = document.createElement('option');
                option.value = slot;
                option.textContent = slot;
                timeSlotDropdown.appendChild(option);
            });
        });
});
</script>

<script>
    const payNowCheckbox = document.getElementById('pay_now');
    const paymentModeDiv = document.getElementById('payment_mode_div');
    const paymentModeSelect = document.getElementById('payment_mode');
    const cardFields = document.getElementById('card_fields');

    payNowCheckbox.addEventListener('change', function () {
        paymentModeDiv.style.display = this.checked ? 'block' : 'none';
        if (!this.checked) {
            cardFields.style.display = 'none';
            paymentModeSelect.value = '';
        }
    });

    paymentModeSelect.addEventListener('change', function () {
        cardFields.style.display = this.value === 'card' ? 'block' : 'none';
    });
</script>


<?php $__env->stopPush(); ?>
 
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home3/richcmhu/app.richcarehomeopathy.in/resources/views/admin/leads/index.blade.php ENDPATH**/ ?>