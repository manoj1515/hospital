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
                        <h4>Invoices</h4>
                    </div>
                    <a href="<?php echo e(route('admin.invoices.create')); ?>" class="btn btn-primary">+ Add Invoice</a>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table id="invoiceTable" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Action</th>
                                    <th>Patient</th>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Total (₹)</th>
                                    <th>Tax (₹)</th>
                                    <th>Discount (₹)</th>
                                    <th>Grand Total (₹)</th>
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

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
$(document).ready(function () {
    $('#invoiceTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "<?php echo e(route('admin.invoices.index')); ?>",
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
            { data: 'patient_name', name: 'patient.name' },
            { data: 'invoice_date', name: 'invoice_date' },
            { data: 'invoice_type', name: 'invoice_type' },
            { data: 'total_amount', name: 'total_amount' },
            { data: 'tax', name: 'tax' },
            { data: 'discount', name: 'discount' },
            { data: 'grand_total', name: 'grand_total' },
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
function printReceipt(uri) {
	var url = "<?php echo e(route('download.pdf')); ?>";
	//window.location.href=url+"?invoice_id="+uri;
    const popupWindow = window.open(url+"?invoice_id="+uri, '_blank', 'width=800,height=600');
    popupWindow.onload = function() {
        popupWindow.print();
    };
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home3/richcmhu/app.richcarehomeopathy.in/resources/views/admin/invoices/index.blade.php ENDPATH**/ ?>