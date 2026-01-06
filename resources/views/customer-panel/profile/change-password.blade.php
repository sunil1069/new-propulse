@extends('layouts.vertical', ['title' => 'Change Password', 'subTitle' => 'add new password'])

@section('content')


@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row justify-content-center">
    <div class="col-xl-8 col-lg-10">
        <form action="{{ url('customer/change-password') }}" method="POST">
            @csrf
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Change Password</h4>
                </div>
                <div class="card-body">
					<div class="form-group mt-1">
						<label>Current Password</label>
						<input class="form-control" type="password" name="current_password" id="current_password" value="" />
						<input type="hidden" name="user_id" value="{{auth('customer')->user()->id}}" />
							@error('current_password')
								<div class="text-danger">{{ $message }}</div>
                            @enderror
					</div>
					<div class="form-group mt-3">
						<label>New Password</label>
						<input class="form-control" type="password" name="new_password" id="new_password" value="" />
						@error('new_password')
								<div class="text-danger">{{ $message }}</div>
                        @enderror
					</div>
					<div class="form-group mt-3">
						<label>Confirm Password</label>
						<input class="form-control" type="password" name="new_password_confirmation" id="new_password_confirmation" value="" />
						@error('new_password_confirmation')
								<div class="text-danger">{{ $message }}</div>
                        @enderror
					</div>
				</div>

            <div class="mb-3 rounded">
                <div class="row justify-content-end g-2">
                    <div class="col-lg-4">
                        <button type="submit" class="btn btn-outline-primary w-100">Create New Password</button>
                    </div>
                    <div class="col-lg-2">
                        <a href="{{ url('customer/change-password') }}" class="btn btn-danger w-100">Cancel</a>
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