@extends('user.layouts.master')
@section('title','Auto Response')
@section('page_css')
    <link href="{{ asset('assets/libs/datatables/dataTables.bootstrap4.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/libs/datatables/responsive.bootstrap4.css') }}" rel="stylesheet" type="text/css" />
    
@endsection
@section ('page')

    <div class="row">
        <div class="col-12">
            <div class="card-box">
                <h4 class="mt-0 header-title">All Auto Response</h4>
                @include('layouts.flash_messages')
				<div class="col-md-12 table-responsive">
					<table id="datatable" class="table table-bordered nowrap">
						<thead>
						<tr>
							<th>#Sr.</th>
							<th>Name</th>
							<th>Body</th>
							<th>Created At</th>
							<th>Action</th>

						</tr>
						</thead>


						<tbody>
							@foreach ($templates as $template)

								<tr>
									<td>{{++$counter }}</td>
									<td>{{$template->name }}</td>
									<td>{{ $template->message }}</td>
									<td> {{ Timezone::convertToLocal($template->created_at,'Y-m-d H:i:s') }}</td>
									<td>
										<a href="{{ route('responder.edit', $template->id) }}" title="Edit">
											<i class="mdi mdi-pencil-box-outline mdi-18px"></i>
										</a> |
										<a href="{{ route('responder.delete', $template->id) }}"
											onclick="return confirm('Are you sure you want to Delete this Auto Response?');" title="Delete">
												<i class="mdi mdi-delete mdi-18px text-danger"></i>
										</a>
									</td>

								</tr>
							@endforeach
						</tbody>

						<thead>
							<tr>
								<th>#Sr.</th>
								<th>Name</th>
								<th>Description</th>
								<th>Created At</th>
								<th>Action</th>

							</tr>
						</thead>
					</table>
				</div>
            </div>
        </div>
    </div> <!-- end row -->

@endsection
@section('page_scripts')
    <script src="{{ asset('assets/libs/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/libs/datatables/dataTables.bootstrap4.js') }}"></script>

    <script src="{{ asset('assets/js/pages/datatables.init.js') }}"></script>

@endsection