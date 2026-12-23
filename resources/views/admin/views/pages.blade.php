@extends('admin/main-layout')
@section('title' , $pageData['pageTitle'])
@section('content')

@php
	$tableData = [];
	if(isset($pageData['getPages'][0]) && !empty($pageData['getPages'][0])){
		foreach($pageData['getPages'] as $getPages){
			$tableData[] = [
				[$getPages->id, $getPages->post_thumb],
				[$getPages->post_title],
				[$getPages->post_author],
				[$getPages->post_status],
				date("F j, Y H:i:s", strtotime($getPages->created_at)),
				date("F j, Y H:i:s", strtotime($getPages->updated_at))
			];
		}
	}
@endphp
<!-- Content Wrapper. Contains page content -->
<div class="main-panel">
    <div class="content-wrapper">
		<div class="row">
			<div class="col-lg-12 grid-margin stretch-card">
				<a href="/admin/pages/add" class="btn btn-primary">Add New</a>
			</div>
			<div class="col-lg-12 grid-margin stretch-card">
				<div class="card">
					<div class="card-body">
						<h4 class="card-title">Pages</h4>
						@include('admin.views.includes.messages')
						
						@include('admin.views.includes.table', 
							[
								'type' => 'pages',
								'headers' => ['ID', 'Title', 'Author', 'Status', 'Created At', 'Updated At', 'Edit/Delete'],
								'details' => $tableData,
								'pagination' => $pageData['getPages']->links('vendor.pagination.bootstrap-4')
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