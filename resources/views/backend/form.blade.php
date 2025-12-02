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
				
				<form action="{{ route('backend.store') }}" method="POST" enctype="multipart/form-data">
					@csrf
					<div class="form-group">
						<label for="">Title</label>
						<input name="title" class="form-control" type="text">
					</div>
					<div class="form-group">
						<label for="">Content</label>
						<textarea name="post_content" class="form-control"></textarea>
					</div>
					<div class="form-group">
						<label for="">Image</label>
						<input name="image" class="form-control" type="file">
					</div>
					<div class="form-group">
						<input class="btn btn-primary" type="submit" value="Add Post">
					</div>
				</form>
			</div>
		</div>
	</div>
	

@endsection