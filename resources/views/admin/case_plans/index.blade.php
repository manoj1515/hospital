@extends('layouts.app')
@section('content')

<style>
    .modal-xl {
        max-width: 50% !important;
        width: 50% !important;
    }
</style>

<div class="container-fluid content-inner mt-n5 py-0">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between mb-2">
                    <div class="header-title">
                        <h4>Case Plans</h4>
                    </div>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPlanModal">+ Add Plan</button>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table mt-3">
                            <thead>
                                <tr>
                                    <th>Plan Name</th>
                                    <th>Duration</th>
                                    <th>Charges</th>
                                    <th>Description</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($casePlans as $item)
                                <tr>
                                    <td>{{ $item->plan_name }}</td>
                                    <td>{{ $item->duration }}</td>
                                    <td>₹{{ number_format($item->changes,2) }}</td>
                                    <td>{{ $item->description }}</td>
                                    <td>
                                        <button class="btn btn-info btn-sm" onclick="editPlan({{ $item->id }})">Edit</button>
                                        <form method="POST" action="{{ route('admin.case_plans.destroy', $item->id) }}" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Delete this plan?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Add Case Plan Modal -->
<div class="modal fade" id="addPlanModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <form method="POST" action="{{ route('admin.case_plans.store') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Case Plan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3"><label>Plan Name</label>
                        <input type="text" name="plan_name" class="form-control" required>
                    </div>
                  <div class="mb-3">
						<label for="duration">Duration</label>
						<select name="duration" id="durations" class="form-control" required>
							<option value="">Select Duration</option>
							<option value="1 Month">One Month</option>
							<option value="3 Months">Three Months</option>
							<option value="6 Months">Six Months</option>
							<option value="1 Year">Yearly</option>
						</select>
					</div>
                    <div class="mb-3"><label>Charges</label>
                        <input type="number" name="changes" class="form-control">
                    </div>
                    <div class="mb-3"><label>Description</label>
                        <textarea name="description" class="form-control"></textarea>
                    </div>
                </div>
                <div class="modal-footer"><button type="submit" class="btn btn-primary">Save</button></div>
            </div>
        </form>
    </div>
</div>

<!-- Edit Case Plan Modal -->
<div class="modal fade" id="planEditModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <form id="planEditForm">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" id="plan_id">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Case Plan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3"><label>Plan Name</label>
                        <input type="text" name="plan_name" id="plan_name" class="form-control" required>
                    </div>
                   <div class="mb-3">
					   <div class="mb-3">
						<label for="duration">Duration</label>
						<select name="duration" id="duration" class="form-control" required>
									<option value="">Select Duration</option>
									<option value="1 Month">One Month</option>
									<option value="3 Months">Three Months</option>
									<option value="6 Months">Six Months</option>
									<option value="1 Year">Yearly</option>
									<option value="2 Year">Yearly</option>
									<option value="3 Year">Yearly</option>
									<option value="4 Year">Yearly</option>
									<option value="5 Year">Yearly</option>
						</select>
					</div>
                    <div class="mb-3"><label>Charges</label>
                  <input type="text" id="changes"  name="changes" class="form-control" required>
                    </div>
                    <div class="mb-3"><label>Description</label>
                        <textarea name="description" id="description" class="form-control"></textarea>
                    </div>
                </div>
                <div class="modal-footer"><button onclick="submit_form()" type="button" class="btn btn-success">Update</button></div>
            </div>
        </form>
    </div>
</div>

<script>
    // AJAX edit plan
    function editPlan(id) {
        $.get('/admin/case_plans/' + id + '/edit', function(data) {
			 
            $('#plan_id').val(data.id);
            $('#plan_name').val(data.plan_name);
            $('#duration').val(data.duration);
            $('#changes').val(data.changes);
            $('#description').val(data.description);
            $('#planEditModal').modal('show');
        });
    }
	
	
	function  submit_form()
	{
		let id = $('#plan_id').val();
        let url = '/admin/case_plans/' + id;

        $.ajax({
            url: url,
            type: 'POST',
            data: $('#planEditForm').serialize(),
            success: function() {
                $('#planEditModal').modal('hide');
                location.reload();
            }
        });
		 
	}

    // Submit updated data
     
</script>
@endsection
