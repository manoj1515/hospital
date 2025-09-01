<?php $__env->startSection('content'); ?>

<div class="conatiner-fluid content-inner mt-n5 py-0">
   <div class="row">
      <div class="col-sm-12">
         <div class="card">
		 
			<?php if(session('success')): ?>
				<div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
					<?php echo e(session('success')); ?>

					<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
				</div>
				<?php
					session()->forget('success');
				?>
			<?php endif; ?>

            <div class="card-header d-flex justify-content-between">
			
               <div class="header-title">
                  <h4 class="card-title">User List</h4>
               </div>
               <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
                   + Add New User
               </button>
            </div>

            <div class="card-body">
                <table id="userTable" class="table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Role</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                </table>
            </div>
         </div>
      </div>
   </div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" style="width:800px">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          <i class="bi bi-person-circle me-2"></i> Add New User
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <form id="addUserForm" action="<?php echo e(route('admin.users.storeStaff')); ?>" method="POST" autocomplete="off">
          <?php echo csrf_field(); ?>
          <div id="errorMessages" class="alert alert-danger d-none"></div> <!-- Error display section -->

          <div class="row mb-3">
            <div class="col-md-6">
              <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="name" required autocomplete="off">
            </div>
            <div class="col-md-6">
              <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
              <input type="email" class="form-control" name="email" required autocomplete="off">
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
              <input type="password" class="form-control" name="password" required autocomplete="new-password">
            </div>
            <div class="col-md-6">
              <label for="password_confirmation" class="form-label">Confirm Password <span class="text-danger">*</span></label>
              <input type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <label for="phone" class="form-label">Phone <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="phone" required autocomplete="off">
            </div>
            <div class="col-md-6">
              <label for="address" class="form-label">Address <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="address" required autocomplete="off">
            </div>
          </div>

          <div class="mb-3">
            <label for="role" class="form-label">Role <span class="text-danger">*</span></label>
            <select name="role" class="form-select" required>
              <option value="">Select Role</option>
              <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($role->id); ?>"><?php echo e($role->name); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
          </div> <div class="mb-3">
            <label for="role" class="form-label">Branch <span class="text-danger">*</span></label>
            <select name="department" class="form-select" required>
              <option value="">Select Branch</option>
              <?php $__currentLoopData = $department; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($item->id); ?>"><?php echo e($item->name); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
          </div>

      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Save User</button>
      </div>
    </form>
    </div>
  </div>
</div>


<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" style="width:800px">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editUserModalTitle">Edit User</h5>
				
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div> </div> </div> </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        let alertBox = document.getElementById('success-alert');
        if (alertBox) {
            setTimeout(() => {
                let bsAlert = new bootstrap.Alert(alertBox);
                bsAlert.close();
            }, 3000);
        }
    });
</script>

<script>const BASE_URL = "<?php echo e(url('/')); ?>";



$(document).on('click', '.edit-btn', function() {
    var userId = $(this).data('id');  // Get user ID

    $.ajax({
        url: BASE_URL + '/admin/users/' + userId + '/fetchUserDataForEdit',  
        type: 'GET',
        success: function(response) {
            // Check if the response is successful
            if (response.success) {
                // Populate the modal with the fetched HTML content
                $('#editUserModal .modal-content').html(response.html);

                // Show the modal
                $('#editUserModal').modal('show');
            } else {
                // Show an error message if fetching the data fails
                alert('Failed to fetch user data for editing.');
            }
        },
        error: function(xhr, status, error) {
            console.log("AJAX Error: ", status, error);
            alert('An error occurred while fetching user data.');
        }
    });
});


$('#editUserForm').on('submit', function(event) {
    event.preventDefault();
    var formData = new FormData(this);

    $.ajax({
        url: $(this).attr('action'),
        method: 'PUT',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            if (response.success) {
                alert('User updated successfully!');
                $('#editUserModal').modal('hide');
                location.reload();
            } else {
                alert('Error: ' + response.message);
            }
        },
        error: function(xhr, status, error) {
            alert('There was an error with your request.');
        }
    });

    return false;
});


$(document).ready(function () {
    const table = $('#userTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '<?php echo e(route("admin.users.index")); ?>',
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'name', name: 'name' },
            { data: 'email', name: 'email' },
            { data: 'phone', name: 'phone' },
       { data: 'role.name', name: 'role.name' }, 
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ]
    });

    // Delete user
    $(document).on('click', '.delete-btn', function () {
        const id = $(this).data('id');
        if (confirm("Are you sure you want to delete this user?")) {
            $.ajax({
                url: `${BASE_URL}/admin/users/${id}`,
                type: 'DELETE',
                data: {
                    _token: '<?php echo e(csrf_token()); ?>'
                },
                success: function (res) {
                    if (res.success) {
                        table.ajax.reload();
                        alert('User deleted successfully.');
                    } else {
                        alert('Failed to delete user.');
                    }
                },
                error: function (xhr) {
                    alert('Server error: ' + (xhr.responseJSON?.message || 'Unknown error'));
                }
            });
        }
    });
});



$(document).ready(function() {
    
    $('#addUserForm').on('submit', function(event) {
        event.preventDefault();  
        
 
        $('#errorMessages').addClass('d-none').html('');

       
        var submitButton = $(this).find('button[type="submit"]');
        submitButton.prop('disabled', true);  

      
        var formData = new FormData(this);

      
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
               
                if(response.success) {
                    $('#addUserModal').modal('hide');
                    location.reload();  
                }
            },
            error: function(xhr) {
             
                if (xhr.status === 422) {
                    var errors = xhr.responseJSON.errors;
                    var errorHtml = '';
                    $.each(errors, function(key, value) {
                        errorHtml += `<p>${value}</p>`;  // Append each error
                    });
                    $('#errorMessages').removeClass('d-none').html(errorHtml);  // Show errors
                } else {
                    $('#errorMessages').removeClass('d-none').html('<p>An error occurred. Please try again.</p>');
                }

                submitButton.prop('disabled', false);  // Re-enable the submit button
            }
        });
    });
});

</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home3/richcmhu/app.richcarehomeopathy.in/resources/views/admin/users/index.blade.php ENDPATH**/ ?>