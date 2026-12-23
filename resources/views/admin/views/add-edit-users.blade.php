@extends('admin/main-layout')
@section('title' , $pageData['pageTitle'])
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="main-panel">
    <div class="content-wrapper">
		<div class="col-12 grid-margin stretch-card">
			<div class="card">
				<div class="card-body">
					@include('admin.views.includes.messages')
					
					<h4 class="card-title">{{ (isset($pageData['userDetails']['id'])) ? 'Edit' : 'Add' }} User</h4>		
					
					<form method="post" action="{{ route('admin.users.form.add-update-users', (isset($pageData['userDetails']['id']) ? $pageData['userDetails']['id'] : null)) }}" class="forms-sample material-form needs-validation" enctype="multipart/form-data" novalidate autocomplete="off">
						@csrf
						<div class="row">
							<div class="col-md-6">					
								<div class="form-group">
									@if(isset($pageData['userDetails']['user_name']))
										<input type="text" class="pointer-events-none" id="userName" value="{{ (isset($pageData['userDetails']['user_name'])) ? $pageData['userDetails']['user_name'] : old('userName') }}" autocomplete="off" />
									@else
										<input type="text" name="userName" id="userName" value="{{ (isset($pageData['userDetails']['user_name'])) ? $pageData['userDetails']['user_name'] : old('userName') }}" autocomplete="off" required="required" />
									@endif		
									<label for="userName" class="control-label">User Name</label><i class="bar"></i>
									<div class="invalid-feedback">Please provide username!</div>
								</div>					
							</div>					
							<div class="col-md-6">					
								<div class="form-group">
									<input type="password" name="userPassword" id="userPassword" value="{{ old('userPassword') }}" {{(isset($pageData['userDetails']['user_name'])) ? '' : 'required="required"'}} autocomplete="new-password" />
									<label for="userPassword" class="control-label">Password</label><i class="bar"></i>
									@if(isset($pageData['userDetails']['user_name']))
										<small><em>Leave password field blank if you don't want to update!</em></small>
									@else
										<div class="invalid-feedback">Please provide password!</div>
									@endif	
								</div>							
							</div>
						</div>							
						<div class="row">
							<div class="col-md-6">
								@include('admin.views.includes.input', [
									'type' => 'text',
									'name' => 'firstName',
									'isRequired' => 1,
									'isDate' => 0,
									'default' => ((isset($pageData['userDetails']['first_name'])) ? $pageData['userDetails']['first_name'] : old('firstName')),
									'label' => 'First Name',
									'errorMessage' => 'Please provide first name!',
								])
							</div>					
							<div class="col-md-6">		
								@include('admin.views.includes.input', [
									'type' => 'text',
									'name' => 'lastName',
									'isRequired' => 1,
									'isDate' => 0,
									'default' => ((isset($pageData['userDetails']['last_name'])) ? $pageData['userDetails']['last_name'] : old('lastName')),
									'label' => 'Last Name',
									'errorMessage' => 'Please provide last name!',
								])							
							</div>
						</div>				
						<div class="row">		
							<div class="col-md-6">
								@include('admin.views.includes.input', [
									'type' => 'radio',
									'name' => 'userGender',
									'isRequired' => 1,
									'isDate' => 0,
									'default' => ((isset($pageData['userDetails']['user_gender'])) ? $pageData['userDetails']['user_gender'] : (old('userGender') ? old('userGender') : 'male')),
									'options' => [
										'male' => 'Male', 
										'female' => 'Female' 
									],
									'label' => '',
									'columnClasses' => ['col-md-4'],
									'errorMessage' => '',
								])
							</div>
							<div class="col-md-6">			
								@include('admin.views.includes.input', [
									'type' => 'email',
									'name' => 'userEmail',
									'isRequired' => 1,
									'isDate' => 0,
									'default' => ((isset($pageData['userDetails']['user_email'])) ? $pageData['userDetails']['user_email'] : old('userEmail')),
									'label' => 'Email',
									'errorMessage' => 'Please provide valid email!',
								])					
							</div>							
						</div>	
						<div class="row">
							<div class="col-md-6">			
								@include('admin.views.includes.input', [
									'type' => 'text',
									'name' => 'dashminID',
									'isRequired' => 1,
									'isDate' => 0,
									'default' => ((isset($pageData['userDetails']['dashmin_id'])) ? $pageData['userDetails']['dashmin_id'] : old('dashminID')),
									'label' => 'Dashmin ID',
									'errorMessage' => 'Please provide dashmin ID!',
								])		
							</div>					
							<div class="col-md-6">					
								@include('admin.views.includes.input', [
									'type' => 'text',
									'name' => 'userPhone',
									'isRequired' => 1,
									'isDate' => 0,
									'default' => ((isset($pageData['userDetails']['user_phone'])) ? $pageData['userDetails']['user_phone'] : old('userPhone')),
									'label' => 'Phone',
									'errorMessage' => 'Please provide phone number!',
								])					
							</div>
						</div>							
						<div class="row">
							<div class="col-md-6">	
								@include('admin.views.includes.input', [
									'type' => 'text',
									'name' => 'userAddress',
									'isRequired' => 0,
									'isDate' => 0,
									'default' => ((isset($pageData['userDetails']['user_address'])) ? $pageData['userDetails']['user_address'] : old('userAddress')),
									'label' => 'Address',
									'errorMessage' => '',
								])				
							</div>					
							<div class="col-md-6">				
								@include('admin.views.includes.input', [
									'type' => 'text',
									'name' => 'userCity',
									'isRequired' => 0,
									'isDate' => 0,
									'default' => ((isset($pageData['userDetails']['user_city'])) ? $pageData['userDetails']['user_city'] : old('userCity')),
									'label' => 'City',
									'errorMessage' => '',
								])			
							</div>
						</div>
						<div class="row">
							<div class="col-md-6">					
								@include('admin.views.includes.input', [
									'type' => 'text',
									'name' => 'userState',
									'isRequired' => 0,
									'isDate' => 0,
									'default' => ((isset($pageData['userDetails']['user_state'])) ? $pageData['userDetails']['user_state'] : old('userState')),
									'label' => 'State',
									'errorMessage' => '',
								])				
							</div>					
							<div class="col-md-6">		
								@include('admin.views.includes.input', [
									'type' => 'text',
									'name' => 'userCountry',
									'isRequired' => 0,
									'isDate' => 0,
									'default' => ((isset($pageData['userDetails']['user_country'])) ? $pageData['userDetails']['user_country'] : old('userCountry')),
									'label' => 'Country',
									'errorMessage' => '',
								])							
							</div>
						</div>
						<div class="row">			
							<div class="col-md-6">					
								<div class="form-group">
									<input type="file" name="userThumb" value="{{ old('userThumb') }}" class="file-upload-default">
									<div class="input-group col-xs-12">
										<input type="text" class="form-control file-upload-info" disabled placeholder="User Avatar">
										<span class="input-group-append">
											<button class="file-upload-browse btn btn-secondary" type="button">Upload</button>
										</span>
									</div>
									@if(isset($pageData['userDetails']['user_thumb']))
										<div class="mt-2">
											<img src="{{$pageData['userDetails']['user_thumb'] ?? ''}}" alt="image" width="150" />
										</div>	
									@endif
								</div>						
							</div>						
							<div class="col-md-6">					
								<div class="form-group mt-4">
									@include('admin.views.includes.select2', [
										'options' => [
											'subscriber' => 'Subscriber',
											'administrator' => 'Administrator'
										],
										'isMultiple' => 0,
										'name' => 'userType',
										'additionalClasses' => [],
										'selected' => ((isset($pageData['userDetails']['user_type']) && $pageData['userDetails']['user_type']) ? $pageData['userDetails']['user_type'] : old('userType')),
										'default' => 'Please select user type'
									])
									<i class="bar"></i>
								</div>							
							</div>
						</div>
						<div class="row">
							<div class="col-md-12 text-end">
								<button type="submit" class="btn btn-primary">{{ (isset($pageData['userDetails']['user_name'])) ? 'Update' : 'Add' }}</button>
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
.form-control.file-upload-info{
	width: 1% !important;
}
.input-group-append{
	margin-top: -15px;
}
.pointer-events-none{
	pointer-events: none;
}
</style>
@endpush

@push('scripts')
<script src="{{ asset('admin/dist/assets/vendors/select2/select2.min.js') }}"></script>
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
	});
</script>
@endpush	