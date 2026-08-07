@extends('user.layouts.master')
@section('title','Campaign Create')
@section('page_css')
<link href="{{ asset('assets/libs/custombox/custombox.min.css') }}" rel="stylesheet">
@endsection
@section ('page')

    <div class="row">
        <div class="col-xl-12">
            <div class="card-box">
               

                <h4 class="header-title mt-0 mb-5">Create Campaign</h4>

                @include('layouts.flash_messages')

                <form action="{{ route('campaign.store') }}" method="POST" data-parsley-validate novalidate>
                    @csrf
                    <div class="form-group row">
                        <label class="col-md-2 text-md-right" for="title">Title</label>
                        <input type="text" name="title" value="{{ old('title') }}" class="col-md-6 form-control"
                            placeholder="Enter Campaign Title" class="form-control @if ($errors->has('title') ) parsley-error @endif" id="title">
                            @if ($errors->has('title') )
                                <div class="col-md-12 row">
                                    <label class="col-md-2"></label>
                                    <ul class="parsley-errors-list filled col-md-10 " id="parsley-id-5">
                                        <li class="parsley-required">{{ $errors->first("title") }}</li>
                                    </ul>
                                </div>
                            @endif   
                    </div>
                    <div class="form-group row">
                        <label class="col-md-2 text-md-right" for="twilio_number">Number</label>
                        <input type="text" readonly name="twilio_number" value="{{ old('twilio_number', $user->number) }}" class="col-md-6 form-control"
                            placeholder="Campaign Number" class="form-control @if ($errors->has('twilio_number') ) parsley-error @endif" id="twilio_number">
                            @if ($errors->has('twilio_number') )
                                <div class="col-md-12 row">
                                    <label class="col-md-2"></label>
                                    <ul class="parsley-errors-list filled col-md-10 " id="parsley-id-5">
                                        <li class="parsley-required">{{ $errors->first("twilio_number") }}</li>
                                    </ul>
                                </div>
                            @endif   
                    </div>

                    

                    <div class="form-group row">
                        <label class="col-md-2 text-md-right" for="group">Select Group</label>
                            <select class="form-control col-md-6" name="group_id">
                                <option value="" >Select Group</option>
                                @foreach ($groups as $group)
                                
                                <option value="{{ $group->id }}" @if( old('group_id') == $group->id ) selected @endif >{{ $group->name }}</option>
                                    
                                @endforeach
                               
                            </select>
                            @if ($errors->has('group_id') )
                                <div class="col-md-12 row">
                                    <label class="col-md-2"></label>
                                    <ul class="parsley-errors-list filled col-md-10 " id="parsley-id-5">
                                        <li class="parsley-required">{{ $errors->first("group_id") }}</li>
                                    </ul>
                                </div>
                            @endif   
                    </div>
                    <!-- <b style="margin-left:160px;"> [Write down your message here. Allowed Props [name],[email],[phone]] </b> -->
                    <div class="form-group row">
                        <label class="col-md-2 text-md-right" for="message_body">Template Body</label>
                        <textarea type="message_body" name="message_body" class="col-md-6 form-control"
                            placeholder="Enter Template Body" class="form-control" rows="5" id="message_body">{{ old('message_body') }}</textarea>
                            @if ($errors->has('message_body') )
                                <div class="col-md-12 row">
                                    <label class="col-md-2"></label>
                                    <ul class="parsley-errors-list filled col-md-10 " id="parsley-id-5">
                                        <li class="parsley-required">{{ $errors->first("message_body") }}</li>
                                    </ul>
                                </div>
                            @endif 
                    </div>
                    <div class="form-group col-md-8 text-right mb-3">
                        <button class="btn btn-primary waves-effect waves-light mr-1" type="button" data-toggle="modal"  onclick="showTemplates()">
                            Insert Template
                        </button>
                        <button type="button" class="btn btn-secondary waves-effect waves-light clear_template_area">
                            Clear
                        </button>
                    </div>
                    <hr class="mb-4">
                   
                    <div class="form-group col-md-8 text-right mb-5">
                        <button class="btn btn-primary waves-effect waves-light mr-1" type="submit">
                            Save
                        </button>
                        <button type="reset" class="btn btn-secondary waves-effect waves-light">
                            Reset
                        </button>
                    </div>
                    
                    
                </form>

                
               
                
            </div>
        </div><!-- end col -->
    </div>
    
    @include('user.campaign.include.model')
    
@endsection

@section('page_scripts')

<script src="{{ asset('assets/libs/custombox/custombox.min.js')}}" type="text/javascript"></script>

<script>




$(function(){
    fetchFromNumbers();
});
/**
* Fetch and load from numbers on page load in the
* from numbers select input field. An ajax
* method
*/
function fetchFromNumbers() {
   $.ajax({
      type: 'POST',
      url: '{{route("ajax.get.number")}}',
      dataType: 'HTML',
     data:{
        _token:'{{ csrf_token() }}'
     }
   }).done(function(data){
      if (data) {
               console.log(data)
               // pasting data
               $('.twilio_number').html(data);
            }
   }).fail(function(error){
      console.log(error)
   });
   
}


/**
* Show saved message templates and insert it in campaign message body
*/
function showTemplates() {
// alert(786);
    /**
    * Show all message templates model 
    */

    $('#messages_templates').modal('show');

    /**
    * Click to insert add message template in the message body 
    */
    $('#messages_templates').on('click', '.add_template', function (event) {
        Content = $(this).attr('data-value');          
        $('#message_body').val(Content);
    });


        /**
     * Click to clear message textarea
     */
     $('.clear_template_area').on('click', function () {
        $('#message_body').val('');
    });

}

</script>

@endsection