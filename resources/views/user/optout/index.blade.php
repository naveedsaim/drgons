@extends('user.layouts.master')
@section('title','Message optouts')
@section('page_css')
    <link href="{{ asset('assets/libs/datatables/dataTables.bootstrap4.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/libs/datatables/responsive.bootstrap4.css') }}" rel="stylesheet" type="text/css" />
    
@endsection
@section ('page')

    <div class="row">
        <div class="col-12">
            <div class="card-box">
                <h4 class="mt-0 header-title">Message optouts</h4>
                @include('layouts.flash_messages')
				<div class="col-md-12 table-responsive">
                <table id="datatable" class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Sr.#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Number</th>
                            <th>Optout</th>
                            <th>Message</th>
                            <th>Created At</th>
                        </tr>
                    </thead>


                    <tbody>
                        @foreach ($optouts as $optout)
                            <tr>
                                <td>{{++$counter }}</td>
                                <td>{{$optout->first_name }} {{$optout->last_name }}</td>
                                <td>{{$optout->email }}</td>
                                <td>{{$optout->phone_number }}</td>
                                <td>@if($optout->optout) Yes @else No @endif</td>
                                <td>{{$optout->message }}</td>                                
                                <td>{{$optout->created_at }}</td>                                
                            </tr>
                        @endforeach
                    </tbody>

                    <thead>
                        <tr>
                            <th>Sr.#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Number</th>
                            <th>Optout</th>
                            <th>Message</th>
                            <th>Created At</th>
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