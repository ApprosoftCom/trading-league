@extends('admin/main-layout')
@section('title' , $pageData['pageTitle'])
@section('content')

@php
	$tableData = [];
	if(isset($pageData['getCategories'][0]) && !empty($pageData['getCategories'][0])){
		foreach($pageData['getCategories'] as $getCategories){
			$tableData[] = [
				[$getCategories->id, $getCategories->category_thumb],
				[$getCategories->category_title],
				[$getCategories->category_author],
				[$getCategories->category_status],
				[$getCategories->category_type],
				date("F j, Y H:i:s", strtotime($getCategories->created_at)),
				date("F j, Y H:i:s", strtotime($getCategories->updated_at))
			];
		}
	}
@endphp
<!-- Content Wrapper. Contains page content -->
<div class="main-panel">
    <div class="content-wrapper">
		<div class="row">
			<div class="col-lg-12 grid-margin stretch-card">
				<a href="/admin/classes/categories/add" class="btn btn-primary">Add New</a>
			</div>
			<div class="col-lg-12 grid-margin stretch-card">
				<div class="card">
					<div class="card-body">
						<h4 class="card-title">Categories</h4>
						@include('admin.views.includes.messages')
						
						@include('admin.views.includes.table', 
							[
								'type' => 'classes/categories',
								'headers' => ['ID', 'Title', 'Author', 'Status', 'Type', 'Created At', 'Updated At', 'Edit/Delete'],
								'details' => $tableData,
								'pagination' => $pageData['getCategories']->links('vendor.pagination.bootstrap-4')
							]
						)
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection 
<!-- /.content-wrapper -->