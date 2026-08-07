@extends('user.layouts.master')
@section('title','Message Logs')
@section('page_css')
   <link href="{{ asset('assets/libs/custombox/custombox.min.css') }}" rel="stylesheet">
   <link href="{{ asset('assets/libs/datatables/responsive.bootstrap4.css') }}" rel="stylesheet" type="text/css" />
@endsection
@section ('page')

    <div class="row">
        <div class="col-12">
            <div class="card-box">
                <h4 class="mt-0 header-title">Message Logs</h4>
                @include('layouts.flash_messages')
                <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                        <thead>
                            <tr>
                                <th>Sr.#</th>
                                <th>Campaign Title</th>
                                <th>From Number</th>
                                <th>To Number</th>
                                <th>Message Body</th>
                                <th>Status</th>
                                <th>Error Code</th>
                                <th>Error Message</th>
                                <th>Created At</th>
                                
                            </tr>
                        </thead>


                        <tbody>
                            @forelse ($campaigns as $campaign)
                                
                                <tr>
                                    <td>{{++$counter }}</td>
                                    <td>{{$campaign->campaign->title }}</td>
                                    <td>{{$campaign->from_number }}</td>
                                    <td>{{$campaign->to_number }}</td>
                                    <td>{{$campaign->message }}</td>
                                    <td>{{$campaign->status }}</td>
                                    <td>{{$campaign->error_code }}</td>
                                    <td>
                                        @if($campaign->error_message)
                                            <a href="#custom-modal" class="btn btn-primary btn-sm waves-effect" onclick="showModal(this)"
                                            data-mdata="{{ $campaign->error_message }}" data-animation="newspaper" data-plugin="custommodal" data-overlayColor="#36404a">Show</a>
                                        @endif
                                    </td>
                                    <td> {{ Timezone::convertToLocal($campaign->created_at,'Y-m-d H:i:s') }} </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center h4 text-danger">No Data Available</td>
                                </tr>
                            @endforelse
                        </tbody>

                        <thead>
                            <tr>
                                <th>Sr.#</th>
                                <th>Campaign Title</th>
                                <th>From Number</th>
                                <th>To Number</th>
                                <th>Message Body</th>
                                <th>Status</th>
                                <th>Error Code</th>
                                <th>Error Message</th>
                                <th>Created At</th>
                                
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
    <div id="custom-modal" class="modal-demo">
        <button type="button" class="close" onclick="Custombox.modal.close();">
            <span>&times;</span><span class="sr-only">Close</span>
        </button>
        <h4 class="custom-modal-title">Error Message</h4>
        <div class="custom-modal-text">
            <textarea class="form-control parsley-error" name="error_message" rows="7" cols="77" readonly></textarea>
        </div>
    </div>
@endsection
@section('page_scripts')
    <script src="{{ asset('assets/libs/custombox/custombox.min.js')}}" type="text/javascript"></script>
    <script>
        function show(id)
        {
            $("#toggle").click(function() {
                var elem = $("#toggle").text();
                if (elem == "Read More") {
                    //Stuff to do when btn is in the read more state
                    $("#toggle").text("Read Less");
                    $("#"+id).slideDown();
                } else {
                    //Stuff to do when btn is in the read less state
                    $("#toggle").text("Read More");
                    $("#"+id).slideUp();
                }
            });
        }

        function showModal(btn){

            event.preventDefault();
            var dataArray   = $(btn).data("mdata");
            
            $("#custom-modal textarea[name='error_message']").val(dataArray);
            $("#custom-modal").modal("show");

            $("#custom-modal").modal('hide');

        }
    </script>

@endsection