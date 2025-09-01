@extends('layouts.app')
@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
<style>
   .form-icon {
   position: absolute;
   left: 12px;
   top: 50%;
   transform: translateY(-50%);
   font-size: 1rem;
   color: #0d6efd;
   }
   .input-icon-group {
   position: relative;
   }
   .input-icon-group .form-control {
   padding-left: 2.2rem;
   }
   .section-title {
   font-size: 1.15rem; font-weight: 600; color: var(--bs-primary);
   margin-bottom: 1.2rem; padding-bottom: 0.3rem;
   }
   .section-title i { margin-right: 0.5rem; }
   .form-label { font-weight: 600; text-transform: uppercase; color: #6c757d; }
   .form-control::placeholder { color: #aaa; }
   body { background-color: #f8f9fa; }
</style>
<div class="container-fluid content-inner mt-n5 py-0">
   <div class="row">
      <div class="col-md-12">
         <div class="card shadow-lg">
            <div class="card-header d-flex justify-content-between align-items-center">
               <h4 class="card-title"><i class="bi bi-plus-circle"></i> Follow up</h4>
               <a  href="{{ route('admin.enquiries.index', ['lead_id' => $lead->id]) }}"  class="btn btn-primary">
               <i class="bi bi-list"></i>   All enquuiry 
               </a>
            </div>
            <div class="card-body">
               <form id="doctorForm" action="{{ route('admin.enquiries.store') }}" method="POST" enctype="multipart/form-data" autocomplete="off">
                  @csrf
				  <input value="{{$lead->id}}" type="hidden"  name="lead_id"  required>
                  <div id="errorMessages" class="alert alert-danger d-none"></div>
                  <h5 class="section-title"> User Information</h5>
                  <div class="row mb-3">
                     <div class="col-md-6">
                        <label for="name" class="form-label">Name</label>
                        <div class="input-icon-group">
                           <i class="bi bi-person form-icon"></i>
                           <input readonly value="{{$lead->name}}" type="text" id="name" name="name" class="form-control" required>
                        </div>
                     </div>
                     <div class="col-md-6">
                        <label for="email" class="form-label">Email</label>
                        <div class="input-icon-group">
                           <i class="bi bi-envelope form-icon"></i>
                           <input value="{{$lead->email}}" type="email" id="email" name="email" class="form-control" required>
                        </div>
                     </div>
                  </div>
                  <div class="row mb-3">
                     <div class="col-md-6">
                        <label for="phone" class="form-label">Contact no</label>
                        <div class="input-icon-group">
                           <i class="bi bi-telephone form-icon"></i>
                           <input  readonly value="{{$lead->phone}}" type="text" id="phone" name="phone" class="form-control" required>
                        </div>
                     </div>
                  </div>
                  <h5 class="section-title"> Follow up details</h5>
                  <div class="row mb-3">
				  
					<div class="col-md-6">
                        <label for="created_by" class="form-label">Attend name</label>
                        <div class="input-icon-group">
                           <i class="bi bi-person form-icon"></i>
                           <input type="text" id="created_by" name="created_by" class="form-control" required>
                        </div>
                     </div>
					 
                     <div class="col-md-6">
                        <label for="department" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required="">
                           <option value="">Status</option>
                           <option value="Pending">Pending</option>
                           <option value="Not Interested">Not Interested</option>
                           <option value="Visit Scheduled">Visit Scheduled</option>
                        </select>
                     </div>
					 
					 <div class="col-md-6">
                        <label for="followup_date" class="form-label">Follow up date</label>
                        <div class="input-icon-group">
                           <i class="bi bi-person form-icon"></i>
                           <input type="date" id="followup_date" name="followup_date" class="form-control" required>
                        </div>
                     </div>
                     
                  </div>
                  
                  <div class="mb-3">
                     <label for="remark" class="form-label">Reivew</label>
                     <textarea id="remark" class="form-control" name="remark"></textarea>
                  </div>
                   
                  <div class="text-end">
                     <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-1"></i> Submit</button>
                     <button type="reset" class="btn btn-danger"><i class="bi bi-x-circle me-1"></i> Cancel</button>
                  </div>
               </form>
            </div>
         </div>
      </div>
   </div>
</div>
@endsection
@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
   ClassicEditor.create(document.querySelector('#doctorDesc')).then(editor => {
       window.doctorEditor = editor;
   }).catch(error => console.error(error));
   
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
                           $services.append(new Option(item.name, item.id));
                       });
                   } else {
                       $services.append(new Option("No services found", ""));
                   }
                   $services.trigger('change');
               },
               error: function () {
                   $services.html('<option value="">Error loading services</option>').trigger('change');
               }
           });
       }
   });
   
   $(function () {
       $('#doctorForm').validate({
           errorClass: 'text-danger',
           submitHandler: function (form) {
               const submitBtn = $(form).find('button[type="submit"]');
               const formData = new FormData(form);
   
               submitBtn.prop('disabled', true);
   
               $.ajax({
                   url: $(form).attr('action'),
                   type: 'POST',
                   data: formData,
                   contentType: false,
                   processData: false,
                   success: function () {
                       toastr.success('Doctor added successfully!');
                       setTimeout(() => window.location.href = "{{ route('admin.enquiries.index') }}", 1500);
                   },
                   error: function (xhr) {
                       let errorHtml = '';
                       if (xhr.status === 422) {
                           const response = xhr.responseJSON;
                           $.each(response.errors, function (key, val) {
                               errorHtml += `<p>${val}</p>`;
                           });
                           $('#errorMessages').removeClass('d-none').html(errorHtml);
                           toastr.error('Validation failed. Please check the form.');
                           $('html, body').animate({ scrollTop: $('#errorMessages').offset().top - 100 }, 600);
                       } else {
                           toastr.error('Unexpected error occurred.');
                       }
                       submitBtn.prop('disabled', false);
                   }
               });
   
               return false;
           }
       });
   });
</script>
@endpush