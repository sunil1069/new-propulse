@extends('layouts.vertical', ['title' => 'Add Article', 'subTitle' => 'Real Estate'])

@section('css')
    @vite(['node_modules/choices.js/public/assets/styles/choices.min.css'])
@endsection

@section('content')
<style>
div#cke_notifications_area_content {
    display: none;
}
</style>
<link rel="stylesheet" href="{{asset('css/imgsection.css')}}" />

    <div class="row">
		
        <div class="col-xl-12 col-lg-8 ">
            <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data">
            @csrf            
			<div class="row">
            <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
					<h4 class="card-title">Add Article Photo</h4>
                </div>
                <div class="card-body">
                    
							<div class="message text-center p-4 border rounded bg-light">
								<i class="ri-upload-cloud-2-line fs-48 text-primary"></i>
								<h3 class="mt-4">Drop your images here, or <span class="text-primary" style="cursor:pointer;">click to browse</span></h3>
								<span class="text-muted fs-13">1600 x 1200 (4:3) recommended. PNG, JPG and GIF files are allowed</span>
								<input type="file" name="image" id="image-input" hidden accept=".png,.jpg" class="@if($errors->has('image')) is-invalid @endif">
							</div>
							<ul class="list-unstyled mt-4" id="img-preview"></ul>
							@if($errors->has('image'))
								<div class="invalid-feedback">{{ $errors->first('image') }}</div>
							@endif
						
							
						
                </div>
            </div>
            </div>
			<div class="col-lg-6">
			 <div class="card">
                <div class="card-header">
					<h4 class="card-title">Add Article Thumbnail</h4>
                </div>
                <div class="card-body">
                    
						
							<div class="message2 text-center p-4 border rounded bg-light">
								<i class="ri-upload-cloud-2-line fs-48 text-primary"></i>
								<h3 class="mt-4">Drop your images here, or <span class="text-primary" style="cursor:pointer;">click to browse</span></h3>
								<span class="text-muted fs-13">1600 x 1200 (4:3) recommended. PNG, JPG and GIF files are allowed</span>
								<input type="file" name="thumbnail" id="image-input2" hidden accept=".png,.jpg" class="@if($errors->has('thumbnail')) is-invalid @endif">
							</div>
							<ul class="list-unstyled mt-4" id="img-preview2"></ul>
							@if($errors->has('thumbnail'))
								<div class="invalid-feedback">{{ $errors->first('thumbnail') }}</div>
							@endif
						
                </div>
            </div>
            </div>
            </div>
			
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Article Information</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-6">
                           
                                <div class="mb-3">
                                    <label for="title" class="form-label">Title<span class="starRequired">*</span></label>
                                    <input type="text" id="title" name="title" class="form-control @if($errors->has('title')) is-invalid @endif" 
									placeholder="" value="{{old('title')}}">
									
                                    @if($errors->has('full_name'))
                                        <div class="invalid-feedback">
                                    {{ $errors->first('full_name') }}
                                        </div>
                                    @endif
                                </div>

                            
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
								<label for="category" class="form-label">Category</label>
								<select class="form-control" id="category"name="category">
									<option value="">Choose a category</option>
									@foreach($propertyTypes as $type)
										<option value="{{$type->id}}">{{$type->name}}</option>
									@endforeach
								</select>
								@if($errors->has('category'))
									<div class="invalid-feedback">{{ $errors->first('category') }}</div>
								@endif 
							</div>
                        </div>
                    </div>
					<div class="row">
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label for="content" class="form-label">Content</label>
                                <textarea id="content" name="content" class="form-control @if($errors->has('content')) is-invalid @endif"
                                        placeholder="" >{{old('content')}}</textarea>
										@if($errors->has('content'))
                                        <div class="invalid-feedback">
										{{ $errors->first('content') }}
                                        </div>
										@endif
							</div>
                        </div>
                    </div>
                    
						
                       
                    </div>
                    </div>

            <div class="mb-3 rounded">
                <div class="row justify-content-end g-2">
                    <div class="col-lg-2">
                        <button type="submit" class="btn btn-outline-primary w-100">Create Article</button>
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
@section('after-scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="//cdn.ckeditor.com/4.18.0/standard/ckeditor.js"></script>
<script>

	  $(document).ready(function () {
        // Trigger file input on click
        $(".message span").on("click", function () {
            $("#image-input").click();
        });

        // Preview images
        $("#image-input").on("change", function (e) {
            let files = e.target.files;
            $("#img-preview").empty(); // clear previous

            Array.from(files).forEach((file, index) => {
                if (!file.type.startsWith("image/")) return;

                let reader = new FileReader();
                reader.onload = function (event) {
                    let preview = `
                        <li class="preview-box" data-index="${index}">
                            <img src="${event.target.result}" alt="${file.name}">
                            <div class="preview-info">
                                <h5>${file.name}</h5>
                                <p>${(file.size / 1024).toFixed(1)} KB</p>
                            </div>
                            <button type="button" class="btn btn-sm btn-danger btn-delete">Delete</button>
                        </li>
                    `;
                    $("#img-preview").append(preview);
                };
                reader.readAsDataURL(file);
            });
        });

        // Remove image preview on delete click
        $("#img-preview").on("click", ".btn-delete", function () {
            $(this).closest("li").remove();
        });
    });
 $(document).ready(function () {
        // Trigger file input on click
        $(".message2 span").on("click", function () {
            $("#image-input2").click();
        });

        // Preview images
        $("#image-input2").on("change", function (e) {
            let files = e.target.files;
            $("#img-preview2").empty(); // clear previous

            Array.from(files).forEach((file, index) => {
                if (!file.type.startsWith("image/")) return;

                let reader = new FileReader();
                reader.onload = function (event) {
                    let preview = `
                        <li class="preview-box" data-index="${index}">
                            <img src="${event.target.result}" alt="${file.name}">
                            <div class="preview-info">
                                <h5>${file.name}</h5>
                                <p>${(file.size / 1024).toFixed(1)} KB</p>
                            </div>
                            <button type="button" class="btn btn-sm btn-danger btn-delete">Delete</button>
                        </li>
                    `;
                    $("#img-preview2").append(preview);
                };
                reader.readAsDataURL(file);
            });
        });

        // Remove image preview on delete click
        $("#img-preview2").on("click", ".btn-delete", function () {
            $(this).closest("li").remove();
        });
    });
	CKEDITOR.replace('content', {
  allowedContent: true, 
  extraAllowedContent: '*(*);*{*}'
});
	</script>
@endsection