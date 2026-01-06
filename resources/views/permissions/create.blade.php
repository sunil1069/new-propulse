@extends('layouts.vertical', ['title' => 'Add Permission', 'subTitle' => 'Permissions'])

@section('css')
    @vite(['node_modules/choices.js/public/assets/styles/choices.min.css'])
@endsection

@section('content')


<div class="row justify-content-center">
    <div class="col-xl-8 col-lg-10">
        <form action="{{ route('permissions.store') }}" method="POST">
            @csrf
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Create Permission</h4>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="permission-name" class="form-label">Permission Name<span style="color:red">*</span></label>
                        <input type="text" id="permission-name" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="Enter permission name">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="guard-name" class="form-label">Guard Name<span style="color:red">*</span></label>
                        <select id="guard-name" name="guard_name" class="form-control @error('guard_name') is-invalid @enderror">
                            <option value="" selected>Select Guard</option>
                            <option value="admin">Admin</option>
                            <option value="partner">Partner</option>
                            <option value="customer">Customer</option>
                            <option value="agent">Agent</option>
                        </select>
                        @error('guard_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
					 <div class="mb-3">
                        <label for="label" class="form-label">Label<span style="color:red">*</span></label>
                        <input type="text" id="label" name="label" class="form-control @error('label') is-invalid @enderror" placeholder="Enter Label">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
					 <div class="mb-3">
                        <label for="group_name" class="form-label">Group Name<span style="color:red">*</span></label>
                        <input type="text" id="group_name" name="group_name" class="form-control @error('group_name') is-invalid @enderror" placeholder="Enter group name">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="mb-3 rounded">
                <div class="row justify-content-end g-2">
                    <div class="col-lg-3">
                        <button type="submit" class="btn btn-outline-primary w-100">Create Permission</button>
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
