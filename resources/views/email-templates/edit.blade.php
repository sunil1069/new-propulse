@extends('layouts.vertical', ['title' => 'Edit Email Template', 'subTitle' => 'Template'])

@section('css')
    @vite(['node_modules/choices.js/public/assets/styles/choices.min.css'])
@endsection

@section('content')
<style>
div#cke_notifications_area_body {
    display: none;
}
#cke_notifications_area_body_edit{
    display: none;
}
</style>

    <div class="row">
	
        <div class="col-xl-12 col-lg-12 ">
            <form action="{{ route('email-templates.update',$emailTemplate->id) }}" method="POST"  enctype="multipart/form-data">
			@csrf               
            @method('PUT')
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Edit Email Template</h4>
                </div>
                <div class="card-body">
                    
                    <div class="row">
                        <div class="col-lg-6">
                            
                                <div class="mb-3">
                                    <label for="template_name" class="form-label">Template Name<span style="color:red">*</span></label>
                                    <input type="text" id="template_name" name="template_name"
									class="form-control @if($errors->has('template_name')) is-invalid @endif" value="{{$emailTemplate->template_name}}">
										 @if($errors->has('template_name'))
                                        <div class="invalid-feedback">
										{{ $errors->first('template_name') }}
											</div>
										@endif
                                </div>
                            
                        </div>
                        <div class="col-lg-6">
                          
                                <div class="mb-3">
                                    <label for="email_slug" class="form-label">Email Slug<span style="color:red">*</span></label>
                                    <input type="text" id="email_slug" name="email_slug"
									class="form-control @if($errors->has('email_slug')) is-invalid @endif" value="{{$emailTemplate->email_slug}}">
										@if($errors->has('email_slug'))
                                        <div class="invalid-feedback">
										{{ $errors->first('email_slug') }}
											</div>
										@endif
                                </div>
                            
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                           
                                <div class="mb-3">
                                    <label for="subject" class="form-label">Subject<span style="color:red">*</span></label>
                                   <input type="text" id="subject" name="subject"
									class="form-control @if($errors->has('subject')) is-invalid @endif" value="{{$emailTemplate->subject}}">
									@if($errors->has('subject'))
									<div class="invalid-feedback">
									{{ $errors->first('subject') }}
										</div>
									@endif
								</div>
                            
                        </div>
                    </div>
                   <div class="row">
                        <div class="col-lg-12">
                           
                                <div class="mb-3">
                                    <label for="body" class="form-label">Body<span style="color:red">*</span></label>
                                    <textarea class="form-control @if($errors->has('body')) is-invalid @endif"
									id="body" name="body" rows="3" value="{{$emailTemplate->body}}">{{$emailTemplate->body}}</textarea>
									@if($errors->has('body'))
									<div class="invalid-feedback">
									{{ $errors->first('body') }}
										</div>
									@endif
								</div>
                            
                        </div>
                    </div>
					<div class="row">
                        <div class="col-lg-12">
                           
                                <div class="mb-3">
                                    <label for="variables" class="form-label">Variables<span style="color:red">*</span></label>
                                    <textarea class="form-control @if($errors->has('variables')) is-invalid @endif" id="variables" 
									name="variables" rows="3" value="{{$emailTemplate->variables}}">{{$emailTemplate->variables}}</textarea>
									@if($errors->has('variables'))
									<div class="invalid-feedback">
									{{ $errors->first('variables') }}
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
                        <button type="submit" class="btn btn-outline-primary w-100">Save</button>
                    </div>
                    <div class="col-lg-2">
                        <a href="#!" class="btn btn-danger w-100 cancelBtn">Cancel</a>
                    </div>
                </div>
            </div>

        </form>
        </div>
    </div>

@endsection
@section('after-scripts')
<script src="//cdn.ckeditor.com/4.18.0/standard/ckeditor.js"></script>
<script>
CKEDITOR.replace('body', {
  allowedContent: true, // Allow all HTML and CSS
  extraAllowedContent: '*(*);*{*}' // Allow inline styles and classes
});
</script>
@endsection



