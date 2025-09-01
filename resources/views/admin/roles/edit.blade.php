@extends('layouts.app')

@section('content')
<div class="container-fluid content-inner mt-n5 py-0">
  <div class="row">
    <div class="col-sm-12">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h4 class="card-title mb-0">Edit Role - {{ $role->name }}</h4>
          <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary btn-sm">Back to Roles</a>
        </div>
        <div class="card-body">

          @if ($errors->any())
            <div class="alert alert-danger mb-3">
              <ul class="mb-0">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <form action="{{ route('admin.roles.update', $role->id) }}" method="POST">
		  
            @csrf
            @method('PUT')

			<!---<div class="mb-3">
			  <label for="role" class="form-label">Role Name</label>
			  <select name="name" id="name" class="form-control" required>
				<option value="" disabled>Select a Role</option>
				<option value="PRO" {{ $role->name == 'PRO' ? 'selected' : '' }}>PRO</option>  
				<option value="receptionist" {{ $role->name == 'receptionist' ? 'selected' : '' }}>Receptionist</option>
				<option value="accountant" {{ $role->name == 'accountant' ? 'selected' : '' }}>Accountant</option>
				<option value="laboratorist" {{ $role->name == 'laboratorist' ? 'selected' : '' }}>Laboratorist</option>
				<option value="pharmacist" {{ $role->name == 'pharmacist' ? 'selected' : '' }}>Pharmacist</option>
				<option value="nurse" {{ $role->name == 'nurse' ? 'selected' : '' }}>Nurse</option>
			  </select>
			</div>--->
			
			<div class="mb-3">
			  <label for="name" class="form-label">Role Name</label>
			  <input class="form-control" type="text" 
				 name="name" value="{{ $role->name }}" >
			</div>

            <h5 class="mt-4 mb-3">Assign Permissions</h5>

            @php
              $rolePermissions = $role->permissions->pluck('id')->toArray();
            @endphp

            @foreach($permissions->groupBy('module.name') as $moduleName => $modulePermissions)
              <div class="card mb-3 shadow-none border">
                <div class="card-header bg-light fw-semibold">
                  {{ $moduleName }}
                </div>
                <div class="card-body">
                  <div class="row">
                    @foreach($modulePermissions as $permission)
                      <div class="col-md-4">
                        <div class="form-check mb-2">
                          <input class="form-check-input" type="checkbox" 
                                 name="permissions[]" value="{{ $permission->id }}" 
                                 id="perm_{{ $permission->id }}"
                                 {{ (in_array($permission->id, old('permissions', $rolePermissions))) ? 'checked' : '' }}>
                          <label class="form-check-label" for="perm_{{ $permission->id }}">
                            {{ $permission->name }}
                          </label>
                        </div>
                      </div>
                    @endforeach
                  </div>
                </div>
              </div>
            @endforeach

            <button type="submit" class="btn btn-primary">Update Role</button>
          </form>

        </div>
      </div>
    </div>
  </div>
</div>
@endsection
