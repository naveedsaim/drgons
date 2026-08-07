@extends('user.layouts.master')
@section('title','Groups')
@section('page_css')
    <link href="{{ asset('assets/libs/datatables/dataTables.bootstrap4.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/libs/datatables/responsive.bootstrap4.css') }}" rel="stylesheet" type="text/css" />
    <!-- Sweet Alert-->
    <link href="{{ asset('assets/libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />
@endsection
@section ('page')

    <div class="row">
        <div class="col-12">
            <div class="card-box">
                <h4 class="mt-0 header-title">All Groups</h4>
                @include('layouts.flash_messages')
				<div class="col-12 table-responsive">
                <table id="datatable" class="table table-bordered nowrap">
                    <thead>
                    <tr>
                        <th>#Sr.</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Created At</th>
                        <th>Action</th>
                        
                    </tr>
                    </thead>


                    <tbody>
                        @foreach ($groups as $group)
                            
                            <tr>
                                <td>{{++$counter }}</td>
                                <td>{{$group->name }}</td>
                                <td>{{ $group->description }}</td>
                                <td> {{ Timezone::convertToLocal($group->created_at,'Y-m-d H:i:s') }}</td>
                                <td>
                                    <a href="{{ route('group.show', $group->id) }}" title="View Campaign Logs">
                                            <i class="mdi mdi-eye mdi-18px text-success"></i>
                                    </a>
                                    |
                                    <a href="{{ route('group.edit', $group->id) }}" title="Edit">
                                        <i class="mdi mdi-pencil-box-outline mdi-18px"></i>
                                    </a>
                                    |
                                    <a href="{{ route('group.delete', $group->id) }}"
                                        onclick="return confirm('This action is not revertible. Are you sure you want to delete this group?');"
                                         title="Delete">
                                            <i class="mdi mdi-delete mdi-18px text-danger"></i>
                                    </a>

                                    {{-- <button type="button" class="btn btn-info btn-xs"  id="sa-warning_{{$group->id}}">Click me</button> --}}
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
        <!-- Sweet Alerts js -->
        <script src="{{ asset('assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>

        <!-- Sweet alert init js-->
        <script src="{{ asset('assets/js/pages/sweet-alerts.init.js') }}"></script>
    <script src="{{ asset('assets/js/pages/datatables.init.js') }}"></script>

    <script>

        function delete(id){
            alert(id);
            return false;
        }
    // function(t) {
    //     "use strict";
    //     var e = function() {};
    //     e.prototype.init = function() {
    //         t("#sa-warning").click(function() {
    //             Swal.fire({
    //                 title: "Are you sure?",
    //                 text: "You won't be able to revert this!",
    //                 type: "warning",
    //                 showCancelButton: !0,
    //                 confirmButtonColor: "#3085d6",
    //                 cancelButtonColor: "#d33",
    //                 confirmButtonText: "Yes, delete it!"
    //             }).then(function(t) {
    //                 t.value && Swal.fire("Deleted!", "Your file has been deleted.", "success")
    //             })
    //         })
    //     }, t.SweetAlert = new e, t.SweetAlert.Constructor = e
    // }(window.jQuery),
    // function(t) {
    //     "use strict";
    //     window.jQuery.SweetAlert.init()
    // }();
        
    </script>
@endsection