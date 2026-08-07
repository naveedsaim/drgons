@extends('admin.layouts.master')
@section('title','Users')
@section('page_css')
    <link href="{{ asset('assets/libs/datatables/dataTables.bootstrap4.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/libs/datatables/responsive.bootstrap4.css') }}" rel="stylesheet" type="text/css" />
    
@endsection
@section ('page')

    <div class="row">
        <div class="col-12">
            <div class="card-box">
                <h4 class="mt-0 header-title">All Users</h4>
                @include('layouts.flash_messages')
				<div class="col-md-12 table-responsive">
                <table id="datatable" class="table table-bordered nowrap">
                    <thead>
                        <tr>
                            <th>#Sr.</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone Number</th>
                            <th>Created At</th>
                            <th>Action</th>
                            
                        </tr>
                    </thead>


                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td>{{++$counter }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->number }}</td>
                                <td> {{ $user->created_at }}</td>
                                <td>
                                    <a class="success p-0" data-original-title="Login to This Account" title="Login to This Account"
                                        href="{{ route('user.login' , $user->id )}}">
                                        <i class="mdi mdi-login mdi-18px"></i>
                                    </a>
                                    |
                                    <a href="{{ route('user.edit', $user->id) }}" title="Edit">
                                        <i class="mdi mdi-pencil-box-outline mdi-18px"></i>
                                    </a> |
                                    <a href="{{ route('user.delete', $user->id) }}"
                                            onclick="return confirm('Are you sure you want to Delete this User?');" title="Delete">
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
                            <th>Email</th>
                            <th>Phone Number</th>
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