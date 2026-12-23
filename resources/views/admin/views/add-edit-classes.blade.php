@extends('admin/main-layout')
@section('title' , $pageData['pageTitle'])
@section('content')

@php
	$getUsers = $getCategories = [];
	
	if(isset($pageData['getUsers'])){
		foreach($pageData['getUsers'] as $users){
			$getUsers[$users->id] = '(#'.$users->id.') '.$users->first_name." ".$users->last_name;
		}
	}	
	
	if(isset($pageData['getCategories'])){
		foreach($pageData['getCategories'] as $categories){
			$getCategories[$categories->id] = '(#'.$categories->id.') '.$categories->category_title;
		}
	}
@endphp
<!-- Content Wrapper. Contains page content -->
<div class="main-panel">
    <div class="content-wrapper">
		<div class="col-12 grid-margin stretch-card">
			<div class="card">
				<div class="card-body">
					@include('admin.views.includes.messages')
					
					<h4 class="card-title">{{ (isset($pageData['pageDetails']['id'])) ? 'Edit' : 'Add' }} Class</h4>		
					
					<form method="post" action="{{ route('admin.classes.form.add-update-classes', (isset($pageData['pageDetails']['id']) ? $pageData['pageDetails']['id'] : null)) }}" class="forms-sample material-form needs-validation" enctype="multipart/form-data" novalidate autocomplete="off">
						@csrf						
						<div class="row">
							<div class="col-md-12">
								@include('admin.views.includes.input', [
									'type' => 'text',
									'name' => 'postTitle',
									'isRequired' => 1,
									'isDate' => 0,
									'default' => ((isset($pageData['pageDetails']['title'])) ? $pageData['pageDetails']['title'] : old('postTitle')),
									'label' => 'Title',
									'errorMessage' => 'Please provide page title!',
								])
							</div>					
						</div>
						<div class="row">
							<div class="col-md-6">					
								@include('admin.views.includes.input', [
									'type' => 'text',
									'name' => 'startEndDate',
									'isRequired' => 1,
									'isDate' => 1,
									'default' => ((isset($pageData['pageDetails']['start_end'])) ? $pageData['pageDetails']['start_end'] : old('startEndDate')),
									'label' => 'Start/End Date',
									'errorMessage' => 'Please provide start date!',
								])							
							</div>								
							<div class="col-md-6">					
								<div class="form-group mt-4">
									@include('admin.views.includes.select2', [
										'options' => $getCategories,
										'name' => 'postCategories[]',
										'isMultiple' => 1,
										'additionalClasses' => [],
										'selected' => ((isset($pageData['pageDetails']['categories']) && $pageData['pageDetails']['categories']) ? $pageData['pageDetails']['categories'] : old('postCategories')),
										'default' => ''
									])
									<label for="postCategories" class="control-label post-categories">Please select categories</label>
									<i class="bar"></i>
								</div>							
							</div>				
						</div>						
						<div class="row">
							<div class="col-md-6">					
								<div class="form-group mt-4">
									@include('admin.views.includes.select2', [
										'options' => [
											'publish' => 'Publish',
											'draft' => 'Draft'
										],
										'isMultiple' => 0,
										'name' => 'postStatus',
										'additionalClasses' => [],
										'selected' => ((isset($pageData['pageDetails']['post_status']) && $pageData['pageDetails']['post_status']) ? $pageData['pageDetails']['post_status'] : old('postStatus')),
										'default' => ''
									])
									<i class="bar"></i>
								</div>							
							</div>
							<div class="col-md-6">					
								<div class="form-group mt-4">
									@include('admin.views.includes.select2', [
										'options' => $getUsers,
										'isMultiple' => 0,
										'name' => 'postAuthor',
										'additionalClasses' => [],
										'selected' => ((isset($pageData['pageDetails']['post_author']) && $pageData['pageDetails']['post_author']) ? $pageData['pageDetails']['post_author'] : old('postAuthor')),
										'default' => ''
									])
									<i class="bar"></i>
								</div>							
							</div>							
						</div>	
						<div class="row">	
							<div class="col-md-2">
								@include('admin.views.includes.input', [
									'type' => 'checkbox',
									'options' => [
										1 => 'All Day Event'
									],
									'name' => 'isAllDay',
									'isRequired' => 0,
									'isDate' => 0,
									'columnClasses' => ['col-md-12'],
									'default' => ((isset($pageData['pageDetails']['is_all_day'])) ? $pageData['pageDetails']['is_all_day'] : old('isAllDay')),
									'label' => '',
									'errorMessage' => '',
								])								
							</div>
							<div class="col-md-2">
								@include('admin.views.includes.input', [
									'type' => 'checkbox',
									'options' => [
										1 => 'Webinar?'
									],
									'name' => 'isWebinar',
									'isRequired' => 0,
									'isDate' => 0,
									'columnClasses' => ['col-md-12'],
									'default' => ((isset($pageData['pageDetails']['is_webinar'])) ? $pageData['pageDetails']['is_webinar'] : old('isWebinar')),
									'label' => '',
									'errorMessage' => '',
								])								
							</div>							
							<div class="col-md-2">
								@include('admin.views.includes.input', [
									'type' => 'checkbox',
									'options' => [
										1 => 'Recurring?'
									],
									'name' => 'isRecurring',
									'isRequired' => 0,
									'isDate' => 0,
									'columnClasses' => ['col-md-12'],
									'default' => ((isset($pageData['pageDetails']['is_recurring'])) ? $pageData['pageDetails']['is_recurring'] : old('isRecurring')),
									'label' => '',
									'errorMessage' => '',
								])								
							</div>
							<div class="col-md-6">					
								<div class="form-group">
									<input type="file" name="postThumb" value="{{ old('postThumb') }}" class="file-upload-default">
									<div class="input-group col-xs-12">
										<input type="text" class="form-control file-upload-info" disabled placeholder="Post Thumb">
										<span class="input-group-append">
											<button class="file-upload-browse btn btn-secondary" type="button">Upload</button>
										</span>
									</div>
									@if(isset($pageData['pageDetails']['thumb']))
										<div class="mt-2">
											<img src="{{$pageData['pageDetails']['thumb'] ?? ''}}" alt="image" width="150" />
										</div>	
									@endif
								</div>						
							</div>
						</div>
						<div class="row">
							<div class="col-md-6">					
								@include('admin.views.includes.input', [
									'type' => 'text',
									'name' => 'meetingLink',
									'isRequired' => 0,
									'isDate' => 0,
									'default' => ((isset($pageData['pageDetails']['zoom_meeting_link'])) ? $pageData['pageDetails']['zoom_meeting_link'] : old('meetingLink')),
									'label' => 'Zoom Meeting Link',
									'errorMessage' => 'Please provide zoom meeting link!',
								])							
							</div>		
							<div class="col-md-6">					
								<div class="form-group mt-4">
									@include('admin.views.includes.select2', [
										'options' => [
											'shawn@traderonthestreet.com' => 'shawn@traderonthestreet.com',
											'otto@traderonthestreet.com' => 'otto@traderonthestreet.com',
											'shawn@apiaryfund.com' => 'shawn@apiaryfund.com',
											'george@traderonthestreet.com' => 'george@traderonthestreet.com'
										],
										'isMultiple' => 0,
										'name' => 'zoomAccount',
										'additionalClasses' => [],
										'selected' => ((isset($pageData['pageDetails']['zoom_account']) && $pageData['pageDetails']['zoom_account']) ? $pageData['pageDetails']['zoom_account'] : old('zoomAccount')),
										'default' => 'Please select account'
									])
									<i class="bar"></i>
								</div>							
							</div>								
						</div>
						<div class="row">			
							<div class="col-md-12">			
								@include('admin.views.includes.texteditor', [
									'type' => 'text',
									'name' => 'postContent',
									'isRequired' => 0,
									'default' => ((isset($pageData['pageDetails']['post_content'])) ? $pageData['pageDetails']['post_content'] : old('postContent')),
									'label' => '',
									'errorMessage' => 'Please provide class content!',
								])
							</div>	
						</div>							
						<div class="row">			
							<div class="col-md-12">
								<h2>Captain Details</h2>
								<i class="bar"></i>
							</div>
						</div>
						<div class="row">
							<div class="col-md-6">
								@include('admin.views.includes.input', [
									'type' => 'text',
									'name' => 'userName',
									'isRequired' => 1,
									'isDate' => 0,
									'default' => ((isset($pageData['pageDetails']['user_name'])) ? $pageData['pageDetails']['user_name'] : old('userName')),
									'label' => 'User name',
									'errorMessage' => 'Please provide user name!',
								])								
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<input type="file" name="userThumb" value="{{ old('userThumb') }}" class="file-upload-default">
									<div class="input-group col-xs-12">
										<input type="text" class="form-control file-upload-info user-file-upload-info" disabled placeholder="Captain Thumb">
										<span class="input-group-append user-input-group-append">
											<button class="file-upload-browse btn btn-secondary" type="button">Upload</button>
										</span>
									</div>
									@if(isset($pageData['pageDetails']['user_image']))
										<div class="mt-2">
											<img src="/trading-league/storage/{{$pageData['pageDetails']['user_image']}}" alt="image" width="150" />
										</div>	
									@endif
								</div>							
							</div>
						</div>
						<div class="row">
							<div class="col-md-12">			
								@include('admin.views.includes.texteditor', [
									'type' => 'text',
									'name' => 'userBio',
									'isRequired' => 0,
									'default' => ((isset($pageData['pageDetails']['user_bio'])) ? $pageData['pageDetails']['user_bio'] : old('userBio')),
									'label' => '',
									'errorMessage' => ''
								])
							</div>						
						</div>					
						<div class="row">
							<div class="col-md-12 text-end">
								<button type="submit" class="btn btn-primary">{{ (isset($pageData['pageDetails']['id'])) ? 'Update' : 'Add' }}</button>
							</div>	
						</div>	
					</form>					
				</div>
			</div>
		</div>
	</div>
</div>
@endsection 
  <!-- /.content-wrapper -->
@push('styles')
<link rel="stylesheet" href="{{ asset('admin/dist/assets/css/daterangepicker.css') }}">
<link rel="stylesheet" href="{{ asset('admin/dist/assets/vendors/select2/select2.min.css') }}">
<style>
.form-control.file-upload-info,
.select2-container--default .select2-selection--single{
	height: auto;	
	border-bottom: 0.0625rem solid #dee2e6 !important;
	border-top: 0;
	border-left: 0;
	border-right: 0;
	padding-left: 0px;
}
.select2-container--default .select2-selection--single .select2-selection__rendered{
	padding-left: 0px;
	line-height: 14px;
}
.select2-container--default .select2-results__option--highlighted[aria-selected] {
	background-color: #1F3BB3;
	color: white;
}
.select2-container--default .select2-selection--multiple .select2-selection__choice{
	padding: 7px 8px;
	font-size: 15px;	
}
.form-control.file-upload-info{
	width: 1% !important;
	min-height: 45px;
}
.form-control.file-upload-info.user-file-upload-info{
	min-height: auto;
}
.navbar-date-picker input[type="text"]{
	flex: 0 0 92%;
	text-align: center;
	min-height: 45px;	
}
.user-input-group-append{
	margin-top: -15px;
}
.pointer-events-none{
	pointer-events: none;
}
.material-form .form-group select ~ .control-label.post-categories{
	top: -1.5rem;
}
</style>
@endpush

@push('scripts')
<script src="{{ asset('admin/dist/assets/js/moment.min.js') }}"></script>
<script src="{{ asset('admin/dist/assets/js/daterangepicker.min.js') }}"></script>
<script src="{{ asset('admin/dist/assets/vendors/select2/select2.min.js') }}"></script>
<script src="{{ asset('admin/dist/assets/js/tinymce/js/tinymce/tinymce.min.js') }}" referrerpolicy="origin"></script>
<script type="text/javascript">
	jQuery(document).ready(function(){
		if(jQuery(".select2-basic-single").length) jQuery(".select2-basic-single").select2();
		
		if(jQuery(".file-upload-browse").length){			
			jQuery(".file-upload-browse").on('click', function() {
				var fileObj = $(this).parent().parent().parent().find(".file-upload-default");
				fileObj.trigger("click");
			});		
		}
		
		var formsObj = document.querySelectorAll('.needs-validation')

		Array.prototype.slice.call(formsObj)
			.forEach(function (formObj){
				formObj.addEventListener('submit', function (event){
					if(!formObj.checkValidity()){
						event.preventDefault()
						event.stopPropagation()
					}
					formObj.classList.add('was-validated')
				}, false)
			});
			
		tinymce.init({
			selector: 'textarea.tinymce-editor',
			menubar: false,
			plugins: 'lists link image code',
			toolbar: 'undo redo | formatselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | code',
		});			
	});
</script>
@endpush	