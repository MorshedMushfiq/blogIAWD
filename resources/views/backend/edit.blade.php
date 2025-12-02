@extends("backend.layouts.app")

@section("content")

	<a class="btn btn-primary m-5" href="{{ route("backend.index") }}">Back</a>
	<div class="wrap shadow">
		<div class="card">
			<div class="card-body">
				<h2>Sign Up</h2>
				
					@if(session('msg'))
						<p class="alert alert-success">{{ session('msg') }}</p>

					@endif
				
				<form action="{{ route('backend.update', ['id'=> $edit_data->id]) }}" method="POST" enctype="multipart/form-data">
					@csrf
					<div class="form-group">
						<label for="">Title</label>
						<input name="title" class="form-control" type="text" value="{{ $edit_data ->title }}">
					</div>
					<div class="form-group">
						<label for="">Content</label>
						<textarea name="post_content" class="form-control">{{ $edit_data -> content }}</textarea>
					</div>
					<div class="form-group">
						<label for="">Image</label>
						<input name="new_image" class="form-control" type="file">
						<input name="old_image" class="form-control" type="hidden" value="{{ $edit_data -> images }}">
					</div>
					<div class="form-group">
						<input class="btn btn-primary" type="submit" value="Update">
					</div>
				</form>
			</div>
		</div>
	</div>
	

@endsection