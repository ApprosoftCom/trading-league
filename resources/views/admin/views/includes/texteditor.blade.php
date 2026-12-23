<div class="form-group">
	<textarea class="tinymce-editor" name="{{$name}}" id="{{$name}}" {{($isRequired) ? 'required="required"' : ''}}>{{$default}}</textarea>
	@if($label)
	<label for="{{$name}}" class="control-label">{{$label}}</label><i class="bar"></i>
	@endif
	
	@if($errorMessage)
		<div class="invalid-feedback">{{$errorMessage}}</div>
	@endif
</div>