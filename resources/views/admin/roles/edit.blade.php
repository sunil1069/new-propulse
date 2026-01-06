@extends('admin.layout.vertical', ['title' => 'Edit Role', 'subTitle' => 'Roles'])

@section('css')
    @vite(['node_modules/choices.js/public/assets/styles/choices.min.css'])
@endsection

@section('content')

<div class="row justify-content-center">
    <div class="col-xl-10 col-lg-10">
        <form action="{{ route('admin.roles.update', $role->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Edit Role</h4>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="role-name" class="form-label">Role Name<span style="color:red">*</span></label>
                        <input type="text" id="role-name" name="name" value="{{ old('name', $role->name) }}" class="form-control @error('name') is-invalid @enderror" placeholder="Enter role name">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="guard-name" class="form-label">Guard Name<span style="color:red">*</span></label>
                        <select id="guard-name" name="guard_name" class="form-control @error('guard_name') is-invalid @enderror">
                            <option value="" selected>Select Guard</option>
							<option value="admin"{{ old('guard_name', $role->guard_name) == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="partner"{{ old('guard_name', $role->guard_name) == 'partner' ? 'selected' : '' }}>Partner</option>
                            <option value="customer" {{ old('guard_name', $role->guard_name) == 'customer' ? 'selected' : '' }}>Customer</option>
                            <option value="agent" {{ old('guard_name', $role->guard_name) == 'agent' ? 'selected' : '' }}>Agent</option>
							
					   </select>
                        @error('guard_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>


                    @if (!empty($permissions))
                        
						<div class="col-12">
						<h5>Role Permissions</h5>
						<!-- Permission table -->
						<div class="table-responsive">
						  <table class="table table-flush-spacing">
							<tbody>

							  <tr>
								<td class="text-nowrap fw-medium">Administrator Access <i class="ti ti-info-circle" data-bs-toggle="tooltip" data-bs-placement="top" title="Allows a full access to the system"></i>
								</td>
								<td colspan="4">
								  <div class="form-check">
									<input class="form-check-input"  type="checkbox" id="select-all" onclick="toggle(this);" >
									<label class="form-check-label" for="selectAll">
									  Select All
									</label>
								  </div>                       
								 
								</td>
							 
							   </tr>
							  @foreach($permissions as $Key=> $values)
							  <tr>
								<td class="text-nowrap fw-medium">{{ $Key }} <i class="fa fa-info-circle" data-bs-toggle="tooltip" data-bs-trigger="click" title="This Permission is for {{ $Key }} Management"></i> </td>
								<td class="text-nowrap fw-medium">
									<input class="form-check-input select-all-edit"  type="checkbox" onclick="toggleGroup(this);" data-value="{{$Key}}">
									<label class="form-check-label" for="selectAll">All</label>
								</td>                     
								  @foreach($values as  $value)
									<td>
									  
										<div class="form-check">
										  <input class="form-check-input checkbox" type="checkbox" name="permissions[]" value="{{$value->name}}" 
										  data-group="{{$value->group_name}}" {{ in_array($value->id, $rolePermissions) ? 'checked' : '' }}>
										  <label class="form-check-label" for="userManagementCreate">{{$value->label}}</label>
										</div>
									
									</td>
								  @endforeach
							  </tr>
							  @endforeach
							   
							</tbody>
						  </table>
						</div>
						<!-- Permission table -->
					  </div>
                    @endif
                </div>
            </div>

            <div class="mb-3 rounded">
                <div class="row justify-content-end g-2">
                    <div class="col-lg-3">
                        <button type="submit" class="btn btn-outline-primary w-100">Update Role</button>
                    </div>
                    <div class="col-lg-2">
                        <a href="#" class="btn btn-danger w-100 cancelBtn" >Cancel</a>
                    </div>
                </div>
            </div>

        </form>
    </div>
</div>

@endsection
@section('after-scripts')
<script type="text/javascript">  
         
      function toggle(source) {
        console.log(source);
          var checkboxes = document.querySelectorAll('input[type="checkbox"]');
          for (var i = 0; i < checkboxes.length; i++) {
              if (checkboxes[i] != source)
                checkboxes[i].checked = source.checked;
          }
      } 

    function toggleGroup(source) {
      var group = source.getAttribute('data-value');
      var checkboxes = document.querySelectorAll(`input[type="checkbox"][data-group="${group}"]`);
      for (var i = 0; i < checkboxes.length; i++) {
          if (checkboxes[i] != source) {
              checkboxes[i].checked = source.checked;
          }
      }
    }
                     
    </script>
	@endsection