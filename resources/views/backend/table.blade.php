@extends("backend.layouts.app")

@section("content")
	

	<a class="btn btn-primary m-5" href="{{ route("backend.create") }}">Add new Post</a>
	<a class="btn btn-danger m-5" href="{{ route("back.trash.page") }}">Trash {{ $trash_post_collections }}</a>
	<a class="btn btn-success m-5" href="{{ route("front.page.index") }}">Go to Main URL</a>
	<div class="container">
		<form action="{{ route('back.search.post') }}" method="POST">
			@csrf
		<div class="form-group">
			<input class="form-control w-50" type="text" name="search" placeholder="Search here post">
		</div>
		<div class="form-group">
			<input class="btn btn-primary" type="submit" value="Search">
		</div>
		
	</form>
	</div>
	<div class="wrap-table shadow">
		@if(session('msg'))

			{{ session('msg') }}

		@endif		
		<div class="card">
			<div class="card-body">
				<h2>All Data</h2>
				<table class="table table-striped">
					<thead>
						<tr>
							<th>#</th>
							<th>Title</th>
							<th>Content</th>
							<th>Photo</th>
							<th>Action</th>
						</tr>
					</thead>
					<tbody>
					@if($post_data->isEmpty())
						<tr>
							<td colspan="5" class="text-center text-danger">No data found.</td>
						</tr>

					@else
						
						@foreach ($post_data as $posts)
						<tr>
							<td>1</td>
							<td>{{ $posts->title }}</td>
							<td>{{ $posts->content }}</td>
							<td><img src="{{ asset('uploads/posts/' . $posts->images)}}" alt=""></td>
							<td>
								<a class="btn btn-sm btn-info" href="{{ route('back.single.post', ['id'=> $posts->id  ])  }}">View</a>
								<a class="btn btn-sm btn-warning" href="{{ route('back.edit.post', ['id'=> $posts->id  ]) }}">Edit</a>
								<a class="btn btn-sm btn-danger" href="{{ route('back.trash.post', ['id'=> $posts->id  ])  }}">Delete</a>
							</td>
						</tr>
						

						@endforeach

					@endif	

					</tbody>
				</table>
			</div>
		</div>
	</div>

	@endsection
	






