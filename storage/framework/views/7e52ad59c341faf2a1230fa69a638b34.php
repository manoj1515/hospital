<?php $__env->startSection('content'); ?>

<div class="conatiner-fluid content-inner mt-n5 py-0">

    <div class="position-fixed top-0 end-0 p-3" style="z-index: 1055">
        <div id="messageToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body" id="toastBody"></div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between mb-2">
                    <div class="header-title">
                        <h4>Branches</h4>
                    </div>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBranchModal">
                        <i class="bi bi-plus-lg"></i> Add New Branch
                    </button>
                </div>

                <!-- Modal -->
                <div class="modal fade" id="addBranchModal" tabindex="-1" aria-labelledby="addBranchModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form id="addBranchForm" action="<?php echo e(route('admin.branch.store')); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <div class="modal-header">
                                    <h5 class="modal-title" id="addBranchModalLabel">Add New Branch</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Branch Name <span style="color:red;">*</span></label>
                                        <input type="text" class="form-control" name="name" id="branchName" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Description <span style="color:red;">*</span></label>
                                        <textarea name="description" class="form-control" id="branchDesc"></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Address</label>
                                        <input type="text" class="form-control" name="address" id="branchAddress">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Latitude</label>
                                        <input type="text" class="form-control" name="latitude" id="branchLatitude">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Longitude</label>
                                        <input type="text" class="form-control" name="longitude" id="branchLongitude">
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-primary">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Table -->
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mt-5" id="branchTable">
                            <thead class="table-primary text-center">
                                <tr>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th>Address</th>
                                    <th>Latitude</th>
                                    <th>Longitude</th>
                                    <th>Options</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>


<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
    let branchEditor;
    ClassicEditor
        .create(document.querySelector('#branchDesc'))
        .then(editor => {
            branchEditor = editor;
        })
        .catch(error => {
            console.error('CKEditor init error:', error);
        });
</script>


<?php if(session('success') || session('error')): ?>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const toastEl = document.getElementById('messageToast');
        const toastBody = document.getElementById('toastBody');

        <?php if(session('success')): ?>
        toastBody.textContent = "<?php echo e(session('success')); ?>";
        toastEl.classList.remove('bg-danger');
        toastEl.classList.add('bg-success');
        <?php elseif(session('error')): ?>
        toastBody.textContent = "<?php echo e(session('error')); ?>";
        toastEl.classList.remove('bg-success');
        toastEl.classList.add('bg-danger');
        <?php endif; ?>

        const toast = new bootstrap.Toast(toastEl);
        toast.show();
    });
</script>
<?php endif; ?>


<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
    $(document).ready(function () {
        $('#branchTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "<?php echo e(route('admin.branch.index')); ?>",
            columns: [
                { data: 'name', name: 'name' },
                {
                    data: 'description',
                    name: 'description',
                    render: function(data, type, row) {
                        if (type === 'display' && data) {
                            const div = document.createElement("div");
                            div.innerHTML = data;
                            return div.textContent || div.innerText || "";
                        }
                        return data;
                    }
                },
                { data: 'address', name: 'address' },
                { data: 'latitude', name: 'latitude' },
                { data: 'longitude', name: 'longitude' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ]
        });
    });

    // Edit Branch
    $(document).on('click', '.edit-btn', function () {
        const id = $(this).data('id');
        $('#branchName').val($(this).data('name'));
        $('#branchAddress').val($(this).data('address'));
        $('#branchLatitude').val($(this).data('latitude'));
        $('#branchLongitude').val($(this).data('longitude'));

        if (branchEditor) {
            branchEditor.setData($(this).data('description'));
        }

        $('#addBranchModalLabel').text('Edit Branch');
        $('#addBranchForm button[type="submit"]').text('Update Branch');
        $('#addBranchForm').attr('action', "<?php echo e(url('/admin/branch')); ?>/" + id);

        if ($('#addBranchForm input[name="_method"]').length === 0) {
            $('#addBranchForm').append('<input type="hidden" name="_method" value="PUT">');
        } else {
            $('#addBranchForm input[name="_method"]').val('PUT');
        }

        $('#addBranchModal').modal('show');
    });

    // Reset Modal on Close
    $('#addBranchModal').on('hidden.bs.modal', function () {
        $('#addBranchModalLabel').text('Add New Branch');
        $('#addBranchForm button[type="submit"]').text('Save');
        $('#addBranchForm').attr('action', "<?php echo e(route('admin.branch.store')); ?>");
        $('#addBranchForm input[name="_method"]').remove();
        $('#addBranchForm')[0].reset();
        if (branchEditor) {
            branchEditor.setData('');
        }
    });

    // Delete
    $(document).on('click', '.delete-btn', function () {
        const id = $(this).data('id');

        if (confirm("Are you sure you want to delete this branch?")) {
            $.ajax({
                url: "<?php echo e(url('admin/branch')); ?>/" + id,
                type: 'POST',
                data: {
                    _method: 'DELETE',
                    _token: '<?php echo e(csrf_token()); ?>'
                },
                success: function () {
                    $('#branchTable').DataTable().ajax.reload();
                    showToast('Branch deleted successfully!', 'success');
                },
                error: function () {
                    showToast('Failed to delete branch.', 'danger');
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
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home3/richcmhu/app.richcarehomeopathy.in/resources/views/admin/branch/index.blade.php ENDPATH**/ ?>