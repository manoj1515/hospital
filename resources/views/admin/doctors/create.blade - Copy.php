@extends('layouts.app')

@section('content')
<div class="container-fluid content-inner mt-n5 py-0">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h4 class="card-title">Add Doctor</h4>
                    </div>
                </div>
				@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Whoops!</strong> Please fix the following errors:<br>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
                <div class="card-body">
                   <form action="{{ route('admin.doctor.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label required text-secondary fw-bold">NAME</label>
                                <input type="text" id="name" class="form-control" name="name" required>
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label required text-secondary fw-bold">EMAIL</label>
                                <input type="email" id="email" class="form-control" name="email" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="password" class="form-label required text-secondary fw-bold">PASSWORD</label>
                                <input type="password" id="password" class="form-control" name="password" required>
                            </div>

                            <div class="col-md-6">
                                <label for="address" class="form-label required text-secondary fw-bold">ADDRESS</label>
                                <input type="text" id="address" class="form-control" name="address" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="phone" class="form-label required text-secondary fw-bold">PHONE</label>
                                <input type="number" id="phone" class="form-control" name="phone" required>
                            </div>

                            <div class="col-md-6">
                                <label for="department" class="form-label fw-bold text-secondary">Branch</label>
                                <select class="form-select" id="department" name="department" required>
                                    <option value="">Select Branch</option>
                                    @foreach ($department as $item)
                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="services" class="form-label fw-bold text-secondary">SERVICES</label>
                                <select class="form-select" id="services" name="services[]" multiple required style="width: 100%;">
                                    <option value="">Select Service</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label fw-bold text-secondary">DOCTOR DESCRIPTION</label>
                            <textarea id="doctorDesc" class="form-control" name="description"></textarea>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="signature" class="form-label fw-bold text-secondary">SIGNATURE <span class="text-danger">*</span></label>
                                <input type="file" class="form-control" id="signature" name="signature" required>
                            </div>

                            <div class="col-md-6">
                                <label for="photo" class="form-label fw-bold text-secondary">IMAGE</label>
                                <input type="file" class="form-control" id="photo" name="photo">
                            </div>
                        </div>

                        <div class="row mb-5">
                            <div class="text-end" style="margin-right: 10px;">
                                <button type="submit" class="btn btn-primary">Submit</button>
                                <button type="reset" class="btn btn-danger">Cancel</button>
                            </div>
                        </div>
                    </form>
                </div> <!-- card-body -->
            </div> <!-- card -->
        </div> <!-- col -->
    </div> <!-- row -->
</div> <!-- container -->
@endsection

@push('scripts')
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Select2 CSS/JS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- CKEditor -->
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

<script>
let departmentEditor;


ClassicEditor
    .create(document.querySelector('#doctorDesc'))
    .then(editor => {
        departmentEditor = editor;
        editor.ui.view.editable.element.style.height = '300px';
    })
    .catch(error => {
        console.error('CKEditor initialization error:', error);
    });

$(document).ready(function () {
    
    $('#services').select2({
        placeholder: "Select Service",
        allowClear: true,
        width: '100%'
    });

    
    $('#department').on('change', function () {
        const deptId = $(this).val();
        const $services = $('#services');

        $services.html('<option value="">Loading...</option>').trigger('change');

        if (deptId) {
            $.ajax({
                url: "{{ route('admin.doctor.doctor.get.services') }}",
                method: "GET",
                data: { department_id: deptId },
                success: function (response) {
                    $services.empty();
                    if (response.length) {
                        $.each(response, function (i, item) {
                            const option = new Option(item.name, item.id, false, false);
                            $services.append(option);
                        });
                    } else {
                        $services.append(new Option("No services found", "", false, false));
                    }
                    $services.trigger('change');
                },
                error: function () {
                    $services.html('<option value="">Error loading services</option>').trigger('change');
                }
            });
        } else {
            $services.html('<option value="">Select Department First</option>').trigger('change');
        }
    });
});
</script>
@endpush
