@extends("backend.layouts.app")

@section("content")
	

	<a class="btn btn-primary m-5" href="{{ route("backend.create") }}">Add new Post</a>
	<a class="btn btn-danger m-5" href="{{ route("backend.index") }}">Back</a>
	<a class="btn btn-success m-5" href="{{ route("front.page.index") }}">Go to Main URL</a>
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
					@if($trash_data->isEmpty())
						<tr>
							<td colspan="5" class="text-center">No trash or deleted data found.</td>
						</tr>
					@else
						
						@foreach ($trash_data as $posts)
				
						<tr>
							<td>1</td>
							<td>{{ $posts->title }}</td>
							<td>{{ $posts->content }}</td>
							<td><img src="{{ asset('uploads/posts/' . $posts->images)}}" alt=""></td>
							<td>
								
								<a class="btn btn-sm btn-warning" href="{{ route('back.restore.post', ['id'=> $posts->id  ]) }}">Restore</a>
								<a class="btn btn-sm btn-danger" href="{{ route('back.delete.post', ['id'=> $posts->id  ])  }}">Delete Permanently</a>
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
	






