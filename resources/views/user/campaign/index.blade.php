@extends('user.layouts.master')
@section('title','Campaigns')
@section('page_css')
    {{-- <link href="{{ asset('assets/libs/datatables/dataTables.bootstrap4.css') }}" rel="stylesheet" type="text/css" />--}}
    <link href="{{ asset('assets/libs/datatables/responsive.bootstrap4.css') }}" rel="stylesheet" type="text/css" /> 
    
@endsection
@section ('page')

    <div class="row">
        <div class="col-12">
            <div class="card-box">
                <h4 class="mt-0 header-title">All Campaigns</h4>
                @include('layouts.flash_messages')
                <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                        <thead>
                            <tr>
                                <th>#Sr.</th>
                                <th>Title</th>
                                <th>From Number</th>
                                <th>Group</th>
                                <th>Message Body</th>
                                <th>status</th>
                                <th>Total Delivered</th>
                                <th>Total Failed</th>
                                <th>Total Sent</th>
                                <th>Action</th>
                                
                            </tr>
                        </thead>


                        <tbody>
                            @forelse ($campaigns as $campaign)
                                
                                <tr>
                                    <td>{{ ++$counter }}</td>
                                    <td>{{ $campaign->title }}</td>
                                    <td>{{ $campaign->from_numbers }}</td>
                                    <td>
                                        @if(isset($campaign->group->name)) 
                                            {{ $campaign->group->name }} 
                                        @else 
                                           <i class="text-danger">
                                               {{ 'Group is Deleted' }}
                                           </i>
                                        @endif 
                                    </td>
                                    <td>{{ $campaign->message_body }}</td>
                                    <td>{{ $campaign->status }}</td>
                                    <td> {{ $campaign->total_delivered }}</td>
                                    <td>{{ $campaign->total_failed }}</td>
                                    <td>{{ $campaign->total_sent }}</td>
                                    <td>
                                        
                                        <a href="{{ route('campaign.show', $campaign->id) }}" title="View Campaign Logs">
                                                <i class="mdi mdi-eye mdi-18px text-success"></i>
                                        </a>
                                        |
                                        <a href="{{ route('campaign.delete', $campaign->id) }}"
                                            onclick="return confirm('Are you sure you want to Delete this Campaign?');" title="Delete">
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
                                <th>Title</th>
                                <th>From Number</th>
                                <th>Group</th>
                                <th>Message Body</th>
                                <th>status</th>
                                <th>Total Delivered</th>
                                <th>Total Failed</th>
                                <th>Total Sent</th>
                                <th>Action</th>
                                
                            </tr>
                        </thead>
                    </table>
                </div>
                <div class="p-2">
                    
                    {{ $campaigns->links() }}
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