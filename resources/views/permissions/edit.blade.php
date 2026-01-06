@extends('layouts.vertical', ['title' => 'Edit Permission', 'subTitle' => 'Permissions'])

@section('css')
    @vite(['node_modules/choices.js/public/assets/styles/choices.min.css'])
@endsection

@section('content')


<div class="row justify-content-center">
    <div class="col-xl-8 col-lg-10">
        <form action="{{ route('permissions.update', $permission->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Edit Permission</h4>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="permission-name" class="form-label">Permission Name<span style="color:red">*</span></label>
                        <input type="text" id="permission-name" name="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $permission->name) }}" placeholder="Enter permission name">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="guard-name" class="form-label">Guard Name<span style="color:red">*</span></label>
                        <select id="guard-name" name="guard_name" class="form-control @error('guard_name') is-invalid @enderror">
                             <option value="admin"{{ $permission->guard_name === 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="partner"{{ $permission->guard_name === 'partner' ? 'selected' : '' }}>Partner</option>
							<option value="customer" {{ $permission->guard_name === 'customer' ? 'selected' : '' }}>Customer</option>
                            <option value="agent" {{ $permission->guard_name === 'agent' ? 'selected' : '' }}>Agent</option>
                        </select>
                        @error('guard_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
					 <div class="mb-3">
                        <label for="label" class="form-label">Label<span style="color:red">*</span></label>
                        <input type="text" id="label" name="label" class="form-control @error('label') is-invalid @enderror" 
						placeholder="Enter Label" value="{{@$permission->label}}">
                        @error('label')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
					 <div class="mb-3">
                        <label for="group_name" class="form-label">Group Name<span style="color:red">*</span></label>
                        <input type="text" id="group_name" name="group_name" class="form-control @error('group_name') is-invalid @enderror"
						placeholder="Enter group name"  value="{{@$permission->group_name}}" >
                        @error('group_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="mb-3 rounded">
                <div class="row justify-content-end g-2">
                    <div class="col-lg-2">
                        <button type="submit" class="btn btn-outline-primary w-100">Update</button>
                    </div>
                    <div class="col-lg-2">
                        <a href="#" class="btn btn-danger w-100 cancelBtn">Cancel</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection
