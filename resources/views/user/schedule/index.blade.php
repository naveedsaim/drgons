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
                <h4 class="mt-0 header-title">All schedules</h4>
                @include('layouts.flash_messages')
                <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                        <thead>
                            <tr>
                                <th>#Sr.</th>
                                <th>Patient</th>
                                <th>From Number</th>
                                <th>Message Body</th>
                                <th>Scheduled At</th>
                                <th>Status</th>
                                <th>Action</th>
                                
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($schedules as $schedule)
                                
                                <tr>
                                    <td>{{ ++$counter }}</td>
                                    <td>{{ $schedule->contact->first_name }} {{ $schedule->contact->last_name }}</td>
                                    <td>{{ $schedule->from_number }}</td>
                                    <td>{{ $schedule->message_body }}</td>
                                    <td> {{ $schedule->scheduled_at }}</td>
                                    <td>{{ $schedule->status }}</td>
                                    <td>
                                        
                                        <a href="{{ route('schedule.edit', $schedule->id) }}" title="Edit schedule">
                                                <i class="mdi mdi-pencil mdi-18px text-success"></i>
                                        </a>
                                       @if($schedule->status == 'sent')
										|
                                        <a href="{{ route('schedule.show', $schedule->id) }}" title="View schedule Logs">
                                                <i class="mdi mdi-eye mdi-18px text-success"></i>
                                        </a>
										@endif
                                        |
                                        <a href="{{ route('schedule.delete', $schedule->id) }}"
                                            onclick="return confirm('Are you sure you want to Delete this schedule?');" title="Delete">
                                                <i class="mdi mdi-delete mdi-18px text-danger"></i>
                                        </a>
                                    
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="10" class="text-center h4 text-danger">No Data Available</td>
                                </tr>
                            @endforelse
                        </tbody>

                        <thead>
                            <tr>
                                <th>#Sr.</th>
                                <th>Patient</th>
                                <th>From Number</th>
                                <th>Message Body</th>
                                <th>Scheduled At</th>
                                <th>Status</th>
                                <th>Action</th>
                                
                            </tr>
                        </thead>
                    </table>
                </div>
                <div class="p-2">
                    
                    {{ $schedules->links() }}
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