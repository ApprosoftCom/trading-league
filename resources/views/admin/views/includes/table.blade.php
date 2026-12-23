<div class="table-responsive">
	<table class="table table-striped">
		<thead>
			<tr>
				@if(!empty($headers))
					@foreach($headers as $index => $header)
						<th class="{{($index == 0 ? 'text-center' : '')}}">{{$header}}</th>
					@endforeach
				@endif
			</tr>
		</thead>
		<tbody>
			@if(!empty($details))
				@foreach($details as $detail)	
					<tr>
						@foreach($detail as $index => $data)	
							@if($index == 0)
								@php $recordID = isset($data[0]) ? $data[0] : ''; @endphp
								<td class="py-1 text-center">
									<span class="d-block text-center">#{{$recordID}}</span>
									<div class="rounded-circle user-thumb-box mt-2 m-auto">
										<img src="{{$data[1] ?? ''}}" alt="image" />
									</div>
								</td>
							@else
								@if(is_array($data))
									@foreach($data as $row)
										<td>{{$row}}</td>
									@endforeach
								@else	
									<td>{{$data}}</td>	
								@endif
							@endif
						@endforeach
						<td>
							<a href="/admin/{{($type) ? $type : 'users'}}/edit/{{$recordID}}" class="btn btn-primary pt-2 pb-2"><i class="fa fa-edit"></i></a> 
							<a href="/admin/{{($type) ? $type : 'users'}}/delete/{{$recordID}}" rel="{{$recordID}}" class="btn btn-danger btn-icon-text pt-2 pb-2 remove-{{str_replace('/', '-', $type)}}"><i class="fa fa-trash-o"></i></a>
						</td>						
					</tr>
				@endforeach
			@endif		
		</tbody>
	</table>
	<div class="d-flex justify-content-center mt-5">
		{!!$pagination!!}
	</div>
</div>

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
		jQuery(".remove-{{str_replace('/', '-', $type)}}").on("click", function(){
			if(confirm("Are you sure you want to remove this {{str_replace('/', ' ', $type)}} (#"+jQuery(this).attr("rel")+")?")) return true;
			return false;
		});
	});
</script>
@endpush	