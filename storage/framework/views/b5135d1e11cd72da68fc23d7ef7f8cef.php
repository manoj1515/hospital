<?php $__env->startSection('content'); ?>
<style>
    body {
        background: #fff;
    }

    .invoice-wrapper {
        max-width: 1000px;
        margin: 0 auto;
        padding: 30px 40px;
        font-family: 'Segoe UI', sans-serif;
        color: #000;
    }

    .invoice-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        border-bottom: 2px solid #ccc;
        padding-bottom: 10px;
        margin-bottom: 20px;
    }

    .invoice-header .logo img {
        height: 60px;
    }

    .invoice-header .center {
        text-align: center;
        flex: 1;
    }

    .invoice-header .right {
        text-align: right;
        font-size: 14px;
    }

    .section {
        margin-top: 20px;
    }

    .section-title {
        font-weight: 600;
        font-size: 16px;
        margin-bottom: 10px;
        border-bottom: 1px solid #ccc;
        padding-bottom: 5px;
    }

    .info-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        font-size: 14px;
    }

    .info-grid .item {
        flex: 1;
    }

    label {
        font-weight: 600;
        display: block;
        margin-bottom: 4px;
    }

    input, select {
        width: 100%;
        padding: 6px 8px;
        font-size: 14px;
        border: 1px solid #ccc;
        border-radius: 4px;
    }

    .btn-group {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 25px;
    }

    .btn-sm {
        font-size: 13px;
        padding: 6px 14px;
    }

    @media print {
        .no-print, select, input, .btn-group {
            display: none !important;
        }

        .readonly-print {
            display: block !important;
        }

        .invoice-wrapper {
            padding: 10px 20px;
        }
    }
</style>

<div class="invoice-wrapper" id="invoicePrintArea">

    
    <div class="info-grid mb-4 no-print">
        <div class="item">
            <label>Patient</label>
            <select id="patient_id" required>
                <option value="">-- Select Patient --</option>
                <?php $__currentLoopData = $patients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($pat->id); ?>"><?php echo e($pat->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="item">
            <label>Case</label>
            <select id="case_id" required>
                <option value="">-- Select Case --</option>
            </select>
        </div>
        <div class="item">
            <label>Invoice Date</label>
            <input type="date" value="<?php echo e(date('Y-m-d')); ?>" id="invoice_date">
        </div>
    </div>

    
    <form method="POST" action="<?php echo e(route('admin.invoices.store')); ?>">
        <?php echo csrf_field(); ?>

        
        <input type="hidden" name="patient_id" id="hidden_patient_id">
        <input type="hidden" name="case_id" id="hidden_case_id">
        <input type="hidden" name="invoice_date" id="hidden_invoice_date">

        
        <div class="invoice-header">
            <div class="logo">
                <img src="<?php echo e(asset('assets/images/RCH_Logo.png')); ?>" alt="Logo">
            </div>
            <div class="center">
                
                <div id="hospital_branch">Branch: - <span id="branch_name"></span></div>
                <div><strong>Plan:</strong> <span id="plan_name">-</span> | <strong>Expiry:</strong> <span id="plan_expiry">-</span> | <strong>Balance:</strong> <span id="plan_balance">-</span></div>
            </div>
            <div class="right">
                <div><strong>Case ID:</strong> <span id="case_id_display">-</span></div>
                <div><strong>Date:</strong> <span id="invoice_date_display"><?php echo e(now()->format('d-m-Y')); ?></span></div>
            </div>
        </div>

        
        <div id="caseInfo" class="section" style="display: none;">
            <div class="section-title">Patient Information</div>
            <div class="info-grid">
                <div class="item"><label>Name:</label> <div id="patient_name">-</div></div>
                <div class="item"><label>Phone:</label> <div id="patient_phone">-</div></div>
                <div class="item"><label>Address:</label> <div id="patient_address">-</div></div>
            </div>
        </div>

        
        <div class="section">
            <div class="section-title">Invoice Details</div>
            <div class="info-grid">
                <div class="item no-print">
                    <label>Type</label>
                    <select name="invoice_type" required>
                        <option value="OPD">OPD</option>
                        <option value="Appointment">Appointment</option>
                        <option value="Pharmacy">Pharmacy</option>
                        <option value="Lab">Lab</option>
                        <option value="Draft">Print Only</option>
                    </select>
                </div>

                <div class="item">
                    <label>Total</label>
                    <input type="number" name="total_amount" step="0.01" id="total" class="no-print" required>
                    <div class="readonly-print">₹ <span id="total_text">-</span></div>
                </div>

                <div class="item">
                    <label>Tax</label>
                    <input type="number" name="tax" step="0.01" id="tax" class="no-print" value="0">
                    <div class="readonly-print">₹ <span id="tax_text">-</span></div>
                </div>

                <div class="item">
                    <label>Discount</label>
                    <input type="number" name="discount" step="0.01" id="discount" class="no-print" value="0">
                    <div class="readonly-print">₹ <span id="discount_text">-</span></div>
                </div>

                <div class="item">
                    <label>Grand Total</label>
                    <input type="number" name="grand_total" step="0.01" id="grand_total" class="no-print" readonly>
                    <div class="readonly-print fw-bold fs-5">₹ <span id="grand_total_text">-</span></div>
                </div>
            </div>
        </div>

        <div class="btn-group no-print">
            <button type="submit" class="btn btn-success btn-sm">💾 Save</button>
            <button type="button" class="btn btn-primary btn-sm" onclick="window.print()">🖨️ Print</button>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function syncHiddenFields() {
    $('#hidden_patient_id').val($('#patient_id').val());
    $('#hidden_case_id').val($('#case_id').val());
    $('#hidden_invoice_date').val($('#invoice_date').val());
}

$('#patient_id, #case_id, #invoice_date').on('change', syncHiddenFields);
$('form').on('submit', syncHiddenFields);

$('#patient_id').on('change', function () {
    let pid = $(this).val();
    $('#case_id').empty().append(`<option value="">-- Select Case --</option>`);
    $('#caseInfo').hide();
    if (!pid) return;

    $.get("<?php echo e(url('admin/invoices/get-cases')); ?>/" + pid, function (res) {
        if (res.cases.length > 0) {
            res.cases.forEach(c => {
                $('#case_id').append(`<option value="${c.id}">${c.id}</option>`);
            });
        }
		$("#branch_name").html(res.branch);
		$("#plan_name").html(res.plan_details.name);
		$("#plan_expiry").html(res.plan_details.expiry);
		$("#plan_balance").html(res.plan_details.balance);
    });
});

$('#case_id').on('change', function () {
    let caseId = $(this).val();
    if (!caseId) return $('#caseInfo').hide();

    $.get("<?php echo e(url('admin/invoices/get-case-info')); ?>/" + caseId, function (data) {
        $('#hospital_name').text(data.hospital_name || '-');
        $('#hospital_branch').text('Branch: ' + (data.hospital_branch || '-'));
        $('#plan_name').text(data.plan_name || '-');
        $('#plan_expiry').text(data.plan_expiry || '-');
        $('#case_id_display').text(caseId);
        $('#invoice_date_display').text($('#invoice_date').val() || '<?php echo e(now()->format('d-m-Y')); ?>');
        $('#patient_name').text(data.patient_name || '-');
        $('#patient_phone').text(data.patient_phone || '-');
        $('#patient_address').text(data.patient_address || '-');
        $('#caseInfo').show();
    });
});

function updatePrintValues() {
    $('#total_text').text(parseFloat($('#total').val()).toFixed(2) || '0.00');
    $('#tax_text').text(parseFloat($('#tax').val()).toFixed(2) || '0.00');
    $('#discount_text').text(parseFloat($('#discount').val()).toFixed(2) || '0.00');
    $('#grand_total_text').text(parseFloat($('#grand_total').val()).toFixed(2) || '0.00');
}

$('#total, #tax, #discount').on('input', function () {
    let total = parseFloat($('#total').val()) || 0;
    let tax = parseFloat($('#tax').val()) || 0;
    let discount = parseFloat($('#discount').val()) || 0;
    let grandTotal = (total + tax - discount).toFixed(2);
    $('#grand_total').val(grandTotal);
    updatePrintValues();
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home3/richcmhu/app.richcarehomeopathy.in/resources/views/admin/invoices/create.blade.php ENDPATH**/ ?>