@extends('user.layouts.master')
@section('title','Contacts')
@section('page_css')
    <link href="{{ asset('assets/libs/datatables/dataTables.bootstrap4.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/libs/datatables/responsive.bootstrap4.css') }}" rel="stylesheet" type="text/css" />
    
@endsection
@section ('page')

    <div class="row">
        <div class="col-12">
            <div class="card-box">
                <h4 class="mt-0 header-title">All Contacts</h4>
                @include('layouts.flash_messages')
				<div class="col-12  table-responsive">
                <table id="datatable" class="table table-bordered nowrap">
                    <thead>
                        <tr>
                            <th>#Sr.</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Email</th>
                            <th>Phone Number</th>
                            <th>Fax Number</th>
                            <th>Group</th>
                            <th>Created At</th>
                            <th>Action</th>
                            
                        </tr>
                    </thead>


                    <tbody>
                        @foreach ($contacts as $contact)
                            
                            <tr>
                                <td>{{++$counter }}</td>
                                <td>{{ $contact->first_name }}</td>
                                <td>{{ $contact->last_name }}</td>
                                <td>{{ $contact->email }}</td>
                                <td>{{ $contact->phone_number }}</td>
                                <td>{{ $contact->fax_number }}</td>
                                <td>
                                    @if(isset($contact->group->name)) 
                                         {{ $contact->group->name }} 
                                     @else 
                                        <i class="text-danger">
                                            {{ 'Group is Deleted' }}
                                        </i>
                                     @endif 
                                </td>
                                <td> {{ Timezone::convertToLocal($contact->created_at,'Y-m-d H:i:s') }} </td>
                                <td>
                                    <a href="{{ route('contact.edit', $contact->id) }}" title="Edit">
                                        <i class="mdi mdi-pencil-box-outline mdi-18px"></i>
                                    </a> |
                                    <a href="{{ route('contact.delete', $contact->id) }}"
                                            onclick="return confirm('Are you sure you want to Delete this Contact?');" title="Delete">
                                            <i class="mdi mdi-delete mdi-18px text-danger"></i>
                                    </a>
                                </td>
                                
                            </tr>
                        @endforeach
                    </tbody>

                    <thead>
                        <tr>
                            <th>#Sr.</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Email</th>
                            <th>Phone Number</th>
                            <th>Fax Number</th>
                            <th>Group</th>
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