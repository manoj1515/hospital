<?php $__env->startSection('content'); ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<div class="conatiner-fluid content-inner mt-n5 py-0">
   <div class="row">
      <div class="col-sm-12">
         <div class="card">
            <div class="card-header d-flex justify-content-between">
               <div class="header-title">
                  <h4 class="card-title">Patient</h4>
               </div>
               <a href="<?php echo e(route('admin.patient.create')); ?>" class="btn btn-primary">
   + Add New Patient
</a>
            </div>


<!-- Modal End -->
            <div class="card-body">
               <div class="table-responsive">
                  <table id="Patients" class="table table-striped" data-toggle="data-table">
                     <thead>
                        <tr>
                            <th>ID</th>
                            <th>Patient ID</th>
                            <th>Name</th>
                            <th>Phone</th>
                            
                            <th>Options</th>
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
 
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function () {
    $('#Patients').DataTable({
        processing: true,
        serverSide: true,
        destroy: true,
        scrollX: true,
        paging: true,
        autoWidth: false,
        responsive: true,
        ajax: "<?php echo e(route('admin.patient.index')); ?>",
        columns: [ 
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'patient_id', name: 'patient_id' },
            { data: 'name', name: 'name' },
            { data: 'phone', name: 'phone' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ]
    });


});

</script>

<script>
$(document).on('click', '.delete-btn', function () {
    let id = $(this).data('id');

    if (confirm("Are you sure you want to delete this patient?")) {
        $.ajax({
            url: "<?php echo e(url('admin/patient/delete')); ?>/" + id,
            type: 'POST',
            data: {
                _method: 'DELETE',
                _token: '<?php echo e(csrf_token()); ?>'
            },
            success: function (response) {
                $('#doctors').DataTable().ajax.reload();
                showToast('Patient deleted successfully!', 'success');
                 window.location.reload();
            },
            error: function (xhr) {
                showToast('Failed to delete patient.', 'danger');
            }
        });
    }
});

function showToast(message, type) {
    const toastEl = document.getElementById('messageToast');
    const toastBody = document.getElementById('toastBody');
    toastBody.textContent = message;
    toastEl.className = 'toast align-items-center text-white bg-' + type + ' border-0';
    const toast = new bootstrap.Toast(toastEl);
    toast.show();
}
$(document).on('click', '.view-btn', function () {
    $('#modalName').text($(this).data('name'));
    $('#modalEmail').text($(this).data('email'));
    $('#modalPhone').text($(this).data('phone'));
    $('#modalAddress').text($(this).data('address'));
    $('#modalDepartment').text($(this).data('department_id'));
    $('#modalDescription').text($(this).data('description'));
    $('#modalPhoto').attr('src', $(this).data('photo'));
    $('#modalSignature').attr('src', $(this).data('signature'));
});

</script>
<script>
  function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function () {
      const preview = document.getElementById('preview');
      preview.src = reader.result;
    };
    reader.readAsDataURL(event.target.files[0]);
  }
</script>
<script>
  // Bootstrap 5 custom validation
  (() => {
    'use strict';
    const forms = document.querySelectorAll('.needs-validation');

    Array.from(forms).forEach(form => {
      form.addEventListener('submit', event => {
        if (!form.checkValidity()) {
          event.preventDefault();
          event.stopPropagation();
        }
        form.classList.add('was-validated');
      }, false);
    });
  })();
</script>

<script>
document.addEventListener('click', function(e) {
    if (e.target.closest('.edit-btn')) {
        const id = e.target.closest('.edit-btn').getAttribute('data-id');
        window.location.href = `/admin/patient/edit/${id}`; 
    }
});
document.addEventListener('click', function(e) {
    if (e.target.closest('.view-btn')) {
        const id = e.target.closest('.view-btn').getAttribute('data-id');
        window.location.href = `/admin/patient/show/${id}`; 
    }
});
</script>

 <?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home3/richcmhu/app.richcarehomeopathy.in/resources/views/admin/patients/patient_list.blade.php ENDPATH**/ ?>