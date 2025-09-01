@extends('layouts.app')

@section('content')
<div class="container-fluid content-inner mt-n5 py-0">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title">Edit Doctor</h4>
                    <a href="{{ route('admin.doctor.index') }}" class="btn btn-sm btn-secondary">Back to List</a>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.doctor.update', $doctor->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-bold text-secondary">NAME</label>
                                <input type="text" id="name" class="form-control" name="name" value="{{ old('name', $doctor->name) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label fw-bold text-secondary">EMAIL</label>
                                <input type="email" id="email" class="form-control" name="email" value="{{ old('email', $doctor->email) }}" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="address" class="form-label fw-bold text-secondary">ADDRESS</label>
                                <input type="text" id="address" class="form-control" name="address" value="{{ old('address', $doctor->address) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label fw-bold text-secondary">PHONE</label>
                                <input type="text" id="phone" class="form-control" name="phone" value="{{ old('phone', $doctor->phone) }}" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="department" class="form-label fw-bold text-secondary">DEPARTMENT</label>
                                <select class="form-control" id="department" name="department" required>
                                    <option value="">Select Department</option>
                                    @foreach ($department as $item)
                                        <option value="{{ $item->id }}" {{ $doctor->department_id == $item->id ? 'selected' : '' }}>
                                            {{ $item->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="services" class="form-label fw-bold text-secondary">SERVICES</label>
                                <select class="form-control" id="services" name="services[]" multiple required>
                                    @foreach ($services as $service)
                                        <option value="{{ $service->id }}" {{ in_array($service->id, $selectedServices) ? 'selected' : '' }}>
            {{ $service->name }}
        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="doctorDesc" class="form-label fw-bold text-secondary">DOCTOR DESCRIPTION</label>
                            <textarea id="doctorDesc" class="form-control" name="description">{{ old('description', $doctor->description) }}</textarea>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="signature" class="form-label fw-bold text-secondary">SIGNATURE</label>
                                <input type="file" class="form-control" id="signature" name="signature">
                                @if ($doctor->sign)
                                    <img src="{{ asset('storage/' . $doctor->sign) }}" class="mt-2" style="max-height: 80px;" alt="Signature">
                                @endif
                            </div>
                            <div class="col-md-6">
                                <label for="photo" class="form-label fw-bold text-secondary">PHOTO</label>
                                <input type="file" class="form-control" id="photo" name="photo">
                                @if ($doctor->photo)
                                    <img src="{{ asset('storage/' . $doctor->photo) }}" class="mt-2" style="max-height: 80px;" alt="Photo">
                                @endif
                            </div>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-success">Update Doctor</button>
                            <a href="{{ route('admin.doctor.index') }}" class="btn btn-danger">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<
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
