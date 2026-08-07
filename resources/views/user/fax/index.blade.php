@extends('user.layouts.master')
@section('title','Message faxs')
@section('page_css')
    <link href="{{ asset('assets/libs/datatables/dataTables.bootstrap4.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/libs/datatables/responsive.bootstrap4.css') }}" rel="stylesheet" type="text/css" />
    
@endsection
@section ('page')

    <div class="row">
        <div class="col-12">
            <div class="card-box">
                <h4 class="mt-0 header-title">Message faxs</h4>
                @include('layouts.flash_messages')
				<div class="col-md-12 table-responsive">
                <table id="datatable" class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Sr.#</th>
                            <th>Patient</th>
                            <th>From Number</th>
                            <th>To Number</th>
                            <th>Message</th>
                            <th>Status</th>
                            <th>Created At</th>
                            
                        </tr>
                    </thead>


                    <tbody>
                        @foreach ($faxes as $fax)
                            <tr>
                                <td>{{++$counter }}</td>
								<td>
									@if($fax->contact)
										{{$fax->contact->first_name }} {{$fax->contact->last_name }}
									@else
										New Patient
									@endif
								</td>
                                <td>{{$fax->from }}</td>
                                <td>{{$fax->to }}</td>
                                <td><a target="_blank" href="{{$fax->message_body }}">Media Url</a></td>
                                <td>{{$fax->status }}</td>
                                <td> {{ Timezone::convertToLocal($fax->created_at,'Y-m-d H:i:s') }} </td>
                                
                            </tr>
                        @endforeach
                    </tbody>

                    <thead>
                        <tr>
                            <th>Sr.#</th>
                            <th>Patient</th>
                            <th>From Number</th>
                            <th>To Number</th>
                            <th>Message</th>
                            <th>Status</th>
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