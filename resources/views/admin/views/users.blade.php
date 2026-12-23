@extends('admin/main-layout')
@section('title' , $pageData['pageTitle'])
@section('content')

@php
	$tableData = [];
	if(isset($pageData['getUsers'][0]) && !empty($pageData['getUsers'][0])){
		foreach($pageData['getUsers'] as $getUsers){
			$tableData[] = [
				[$getUsers->id, $getUsers->user_thumb],
				[$getUsers->first_name, $getUsers->last_name, $getUsers->user_email, $getUsers->user_type],
				date("F j, Y H:i:s", strtotime($getUsers->created_at)),
				date("F j, Y H:i:s", strtotime($getUsers->updated_at))
			];
		}
	}
@endphp
<!-- Content Wrapper. Contains page content -->
<div class="main-panel">
    <div class="content-wrapper">
		<div class="row">
			<div class="col-lg-12 grid-margin stretch-card">
				<a href="/admin/users/add" class="btn btn-primary">Add New</a>
			</div>
			<div class="col-lg-12 grid-margin stretch-card">
				<div class="card">
					<div class="card-body">
						<h4 class="card-title">Users</h4>
						@include('admin.views.includes.messages')
						
						@include('admin.views.includes.table', 
							[
								'type' => 'users',
								'headers' => ['ID', 'First Name', 'Last Name', 'Email', 'Type', 'Created At', 'Updated At', 'Edit/Delete'],
								'details' => $tableData,
								'pagination' => $pageData['getUsers']->links('vendor.pagination.bootstrap-4')
							]
						)
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection 
<!-- /.content-wrapper --->