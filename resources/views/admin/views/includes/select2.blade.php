<select class="select2-basic-single w-100 {{($additionalClasses) ? implode(' ', $additionalClasses) : ''}}" name="{{$name}}" {{$isMultiple ? 'multiple=multiple' : ''}}>
	@if($default)
		<option value="">{{$default}}</option>
	@endif
	
	@if(!empty($options))
		@foreach($options as $value => $label)
			<option value="{{$value}}" {{($value == $selected) ? 'selected="selected"' : ''}}>{{$label}}</option>
		@endforeach
	@endif
</select>
@push('styles')
<style>
.select2-container--default .select2-selection--single{
	min-height: 41px;
}
</style>
@endpush