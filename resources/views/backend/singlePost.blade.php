@extends("backend.layouts.app")

@section("content")
	

	<a class="btn btn-primary m-5" href="{{ route("backend.index") }}">Home</a>
	<div class="wrap-table shadow">
		<div class="card">
			<div class="card-body">
				<h2>All Data</h2>
				<table class="table table-striped">
					<thead>
						<tr>
						
							<th>Title</th>
							<th>Content</th>
							<th>Photo</th>
							
						</tr>
					</thead>
					<tbody>
					
					
						<tr>
						
							<td>{{ $single_post->title }}</td>
							<td>{{ $single_post->content }}</td>
							<td><img src="{{ asset('uploads/posts/' . $single_post->images)}}" alt=""></td>
							
						</tr>
						

			

					</tbody>
				</table>
			</div>
		</div>
	</div>

	@endsection
	






