@extends('admin/main-layout')
@section('title' , $pageData['pageTitle'])
@section('content')

@php
	$tableData = [];
	if(isset($pageData['getClasses'][0]) && !empty($pageData['getClasses'][0])){
		foreach($pageData['getClasses'] as $getClasses){
			$tableData[] = [
				[$getClasses->id, $getClasses->thumb],
				[$getClasses->title, $getClasses->start_date],
				date("F j, Y H:i:s", strtotime($getClasses->created_at)),
				date("F j, Y H:i:s", strtotime($getClasses->updated_at))
			];
		}
	}
@endphp
<!-- Content Wrapper. Contains page content -->
<div class="main-panel">
    <div class="content-wrapper">
		<div class="row">
			<div class="col-lg-12 grid-margin stretch-card">
				<a href="/admin/classes/add" class="btn btn-primary">Add New</a>
			</div>
			<div class="col-lg-12 grid-margin stretch-card">
				<div class="card">
					<div class="card-body">
						<h4 class="card-title">Classes</h4>
						@include('admin.views.includes.messages')
						
						@include('admin.views.includes.table', 
							[
								'type' => 'classes',
								'headers' => ['ID', 'Title', 'Start', 'Created At', 'Updated At', 'Edit/Delete'],
								'details' => $tableData,
								'pagination' => $pageData['getClasses']->links('vendor.pagination.bootstrap-4')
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
  
@push('styles')
<style>
.user-thumb-box{
	width: 36px;
	height: 36px;
	line-height: 30px;
	border: 1px solid #ddd;	
}
</style>
@endpush	
 
@push('scripts')
<script type="text/javascript">
	jQuery(document).ready(function(){
		jQuery(".remove-user").on("click", function(){
			if(confirm("Are you sure you want to remove this user (#"+jQuery(this).attr("rel")+")?")) return true;
			return false;
		});
	});
</script>
@endpush	