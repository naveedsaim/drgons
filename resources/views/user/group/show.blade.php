@extends('user.layouts.master')
@section('title','Group Number')
@section('page_css')
    <link href="{{ asset('assets/libs/datatables/dataTables.bootstrap4.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/libs/datatables/responsive.bootstrap4.css') }}" rel="stylesheet" type="text/css" />
    
@endsection
@section ('page')

    <div class="row">
        <div class="col-12">
            <div class="card-box">
                <h4 class="mt-0 header-title"><b style="font-size: x-large;">{{ $groupName->name }}</b> Group Number</h4>
                @include('layouts.flash_messages')
				<div class="col-12 table-responsive">
                <table id="datatable" class="table table-bordered nowrap">
                    <thead>
                    <tr>
                        <th>#Sr.</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Phone Number</th>
                        <th>Created At</th>
                        
                    </tr>
                    </thead>


                    <tbody>
                        @foreach ($groups as $group)
                            
                            <tr>
                                <td>{{++$counter }}</td>
                                <td>{{$group->first_name }}</td>
                                <td>{{ $group->last_name }}</td>
                                <td>{{ $group->phone_number }}</td>
                                <td>{{ Timezone::convertToLocal($group->created_at,'Y-m-d H:i:s') }}</td>
                                
                            </tr>
                        @endforeach
                    </tbody>

                    <thead>
                        <tr>
                            <th>#Sr.</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Phone Number</th>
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