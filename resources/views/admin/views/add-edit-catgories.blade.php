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
		foreach($pageData['getCategories'] as $category){
			$getCategories[$category->id] = '(#'.$category->id.') '.$category->category_title;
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
					
					<h4 class="card-title">{{ (isset($pageData['categoryDetails']['id'])) ? 'Edit' : 'Add' }} Class Category</h4>		
					
					<form method="post" action="{{ route('admin.categories.form.add-update-categories', (isset($pageData['categoryDetails']['id']) ? $pageData['categoryDetails']['id'] : null)) }}" class="forms-sample material-form needs-validation" enctype="multipart/form-data" novalidate autocomplete="off">
						@csrf
						<input type="hidden" value="classes" name="categoryType"	/>
						<div class="row">
							<div class="col-md-12">
								@include('admin.views.includes.input', [
									'type' => 'text',
									'name' => 'categoryTitle',
									'isRequired' => 1,
									'isDate' => 0,
									'default' => ((isset($pageData['categoryDetails']['category_title'])) ? $pageData['categoryDetails']['category_title'] : old('categoryTitle')),
									'label' => 'Title',
									'errorMessage' => 'Please provide category title!',
								])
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
										'name' => 'categoryStatus',
										'additionalClasses' => [],
										'selected' => ((isset($pageData['categoryDetails']['category_status']) && $pageData['categoryDetails']['category_status']) ? $pageData['categoryDetails']['category_status'] : old('categoryStatus')),
										'default' => ''
									])
									<i class="bar"></i>
								</div>							
							</div>
							<div class="col-md-6">					
								<div class="form-group mt-4">
									@include('admin.views.includes.select2', [
										'options' => $getCategories,
										'isMultiple' => 0,
										'name' => 'categoryParent',
										'additionalClasses' => [],
										'selected' => ((isset($pageData['categoryDetails']['category_parent']) && $pageData['categoryDetails']['category_parent']) ? $pageData['categoryDetails']['category_parent'] : old('categoryParent')),
										'default' => 'Please select parent'
									])
									<i class="bar"></i>
								</div>							
							</div>								
						</div>	
						<div class="row">			
							<div class="col-md-6">					
								<div class="form-group">
									<input type="file" name="categoryThumb" value="{{ old('categoryThumb') }}" class="file-upload-default">
									<div class="input-group col-xs-12">
										<input type="text" class="form-control file-upload-info" disabled placeholder="Category Thumb">
										<span class="input-group-append">
											<button class="file-upload-browse btn btn-secondary" type="button">Upload</button>
										</span>
									</div>
									@if(isset($pageData['categoryDetails']['category_thumb']))
										<div class="mt-2">
											<img src="{{$pageData['categoryDetails']['category_thumb'] ?? ''}}" alt="image" width="150" />
										</div>	
									@endif
								</div>						
							</div>						
							<div class="col-md-6">					
								<div class="form-group mt-4">
									@include('admin.views.includes.select2', [
										'options' => $getUsers,
										'isMultiple' => 0,
										'name' => 'categoryAuthor',
										'additionalClasses' => [],
										'selected' => ((isset($pageData['categoryDetails']['category_author']) && $pageData['categoryDetails']['category_author']) ? $pageData['categoryDetails']['category_author'] : old('categoryAuthor')),
										'default' => ''
									])
									<i class="bar"></i>
								</div>							
							</div>
						</div>
						<div class="row">			
							<div class="col-md-12">					
								@include('admin.views.includes.texteditor', [
									'type' => 'text',
									'name' => 'categoryContent',
									'isRequired' => 0,
									'default' => ((isset($pageData['categoryDetails']['category_content'])) ? $pageData['categoryDetails']['category_content'] : old('categoryContent')),
									'label' => '',
									'errorMessage' => 'Please provide category content!',
								])
							</div>	
						</div>						
						<div class="row">
							<div class="col-md-12 text-end">
								<button type="submit" class="btn btn-primary">{{ (isset($pageData['categoryDetails']['id'])) ? 'Update' : 'Add' }}</button>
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