<?php $__env->startSection('content'); ?>

<div class="conatiner-fluid content-inner mt-n5 py-0">
  
   <div class="row">
      <div class="col-sm-12">
         <div class="card">
            <div class="card-header d-flex justify-content-between">
               <div class="header-title">
                  <h4 class="card-title">Prescription</h4>
               </div>
               <?php if(session('success')): ?>
                    <div class="alert alert-success"><?php echo e(session('success')); ?></div>
                <?php endif; ?>

                <?php if(session('error')): ?>
                    <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
                <?php endif; ?>

                <a class="btn btn-primary" href="<?php echo e(route('admin.prescription.create')); ?>">+Add Pescription</a>
            </div>


            <div class="card-body">
               <div class="table-responsive">
                  <table id="prescription" class="table table-striped" data-toggle="data-table">
                     <thead>
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Doctor</th>
                            <th>Patient</th>
                            <th>Medicines</th>
                            <th>Actions</th>
                        </tr>
                     </thead>
                     <tbody>

                     </tbody>
                     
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
    let table = $('#prescription').DataTable({
        processing: true,
        serverSide: true,
        destroy: true,
        scrollX: true,
        paging: true,
        autoWidth: false,
        responsive: true,
        ajax: '<?php echo e(route("admin.prescription.index")); ?>',
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'date', name: 'date' },
            { data: 'doctor', name: 'doctor.name' },
            { data: 'patient', name: 'patient.name' },
            { data: 'medicines', name: 'medicines', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ]
    });

    $('#prescription').on('click', '.deleteBtn', function() {
    if (confirm("Are you sure want to delete this prescription ?")) {
        let id = $(this).data('id');
        $.ajax({
            url: "<?php echo e(url('admin/prescription')); ?>/" + id,
            type: 'DELETE',
            data: { _token: '<?php echo e(csrf_token()); ?>' },
            success: function(response) {
                $('#madicine').DataTable().ajax.reload();
                showMessage('success', response.message || 'Deleted successfully.');
            },
            error: function() {
                showMessage('danger', 'Error deleting data.');
            }
        });
    }
 });

});
</script>
 <?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home3/richcmhu/app.richcarehomeopathy.in/resources/views/admin/prescriptions/index.blade.php ENDPATH**/ ?>