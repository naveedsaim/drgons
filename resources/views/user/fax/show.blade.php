@extends('user.layouts.master')
@section('title','schedules')
@section('page_css')
    {{-- <link href="{{ asset('assets/libs/datatables/dataTables.bootstrap4.css') }}" rel="stylesheet" type="text/css" />--}}
    <link href="{{ asset('assets/libs/datatables/responsive.bootstrap4.css') }}" rel="stylesheet" type="text/css" /> 
    
@endsection
@section ('page')

    <div class="row">
        <div class="col-12">
            <div class="card-box">
                <h4 class="mt-0 header-title">Schedule Status</h4>
                @include('layouts.flash_messages')
                <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                        <thead>
                            <tr>
                                <th>Message SID</th>
                                <th>To Number</th>
                                <th>From Number</th>
                                <th>Message Body</th>
                                <th>Status</th>
                                <th>Created At</th>
                                
                            </tr>
                        </thead>

                        <tbody>
                                
                                <tr>
                                    <td>{{ $schedule->message_sid}}</td>
                                    <td>{{ $schedule->to_number}}</td>
                                    <td>{{ $schedule->from_number}}</td>
                                    <td>{{ $schedule->message}}</td>
                                    <td>{{ $schedule->status}}</td>
                                    <td>{{ Timezone::convertToLocal($schedule->created_at,'Y-m-d H:i:s') }}</td>
                                    
                                </tr>
                               
                        </tbody>

                        <thead>
                            <tr>
                                <th>Message SID</th>
                                <th>To Number</th>
                                <th>From Number</th>
                                <th>Message Body</th>
                                <th>Status</th>
                                <th>Created At</th>
                                
                            </tr>
                        </thead>
                    </table>
                </div>
                <div class="p-2">
                    
                </div>
            </div>
        </div>
    </div> <!-- end row -->

@endsection
@section('page_scripts')
    {{-- <script src="{{ asset('assets/libs/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/libs/datatables/dataTables.bootstrap4.js') }}"></script>

    <script src="{{ asset('assets/js/pages/datatables.init.js') }}"></script> --}}

@endsection