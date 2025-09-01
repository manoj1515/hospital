<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<?php $__env->startSection('content'); ?>
<div class="conatiner-fluid content-inner mt-n5 py-0">
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert" style="position: fixed; top: 20px; right: 20px; z-index: 9999;">
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h4 class="card-title">Cases Report List</h4>
                    </div>
                    <a href="<?php echo e(route('admin.patient.cases.addcases')); ?>" class="btn btn-primary">Add New Cases</a>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table id="caseTable" class="table table-striped" data-toggle="data-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Case ID</th>
                                    <th>Date</th>
                                    <th>Patient</th>
                                    <th>Doctor</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(function() {
    let table = $('#caseTable').DataTable({
        processing: true,
        serverSide: true,
        destroy: true,
        scrollX: true,
        paging: true,
        autoWidth: false,
        responsive: true,
        ajax: '<?php echo e(route("admin.patient.cases.report")); ?>',
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'id', name: 'id' },
            { data: 'date', name: 'date' },
            { data: 'patient', name: 'patient' },
            { data: 'doctor', name: 'doctor' },
            { data: 'action', orderable: false, searchable: false }
        ]
    });

    $('#caseTable').on('click', '.deleteBtn', function() {
        if (confirm("Are you sure?")) {
            let id = $(this).data('id');
            $.ajax({
                url: "<?php echo e(url('admin/patient/cases')); ?>/" + id,
                type: 'DELETE',
                data: { _token: '<?php echo e(csrf_token()); ?>' },
                success: function(response) {
                    $('#caseTable').DataTable().ajax.reload();
                    alert(response.message || 'Deleted successfully.');
                },
                error: function() {
                    alert('Error deleting data.');
                }
            });
        }
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home3/richcmhu/app.richcarehomeopathy.in/resources/views/admin/patients/case-records/listreport.blade.php ENDPATH**/ ?>