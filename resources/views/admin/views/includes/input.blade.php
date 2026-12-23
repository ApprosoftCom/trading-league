<div class="form-group {{($type == 'radio') ? 'mt-4' : ''}}">									
	@if($type == 'radio' || $type == 'checkbox')
		<div class="row">	
		@if(!empty($options))
			@foreach($options as $value => $label)
				<div class="{{($columnClasses) ? implode(' ', $columnClasses) : ''}}">
					<div class="form-check">
						<label class="form-check-label">
							<input type="{{$type}}" class="form-check-input" name="{{$name}}" id="{{$name}}{{$value}}" value="{{$value}}" {{ ($value == $default) ? 'checked="checked"' : '' }} /> {{$label}} <i class="input-helper"></i>
						</label>
					</div>								
				</div>			
			@endforeach
		@endif	
		</div>	
	@else	
		<input type="{{$type}}" name="{{$name}}" id="{{$name}}" value="{{$default}}" class="{{$isDate ? 'daterangepicker-field' : ''}}" {{($isRequired) ? 'required=required' : ''}} />
		@if($label)
		<label for="{{$name}}" class="control-label">{{$label}}</label>
		@endif
	@endif
	<i class="bar"></i>
	@if($errorMessage)
		<div class="invalid-feedback">{{$errorMessage}}</div>
	@endif		
</div>	