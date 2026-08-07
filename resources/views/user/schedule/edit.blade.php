@extends('user.layouts.master')
@section('title','Re Schedule')
@section('page_css')
<link href="{{ asset('assets/libs/custombox/custombox.min.css') }}" rel="stylesheet">
<!-- Latest compiled and minified CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/css/bootstrap-select.min.css">

@endsection
@section ('page')

    <div class="row">
        <div class="col-xl-12">
            <div class="card-box">
               

                <h4 class="header-title mt-0 mb-5">Re Schedule</h4>

                @include('layouts.flash_messages')

                <form action="{{ route('schedule.update',  $schedule->id) }}" method="POST" data-parsley-validate novalidate>
                    @csrf
                   
                    <div class="form-group row">
                        <label class="col-md-2 text-md-right" for="signal_number">From Number</label>
                        <input type="text" readonly name="signal_number" value="{{ old('signal_number', $auth->number) }}" class="col-md-6 form-control"
                            placeholder="Campaign Number" class="form-control @if ($errors->has('signal_number') ) parsley-error @endif" id="signal_number">
                            @if ($errors->has('signal_number') )
                                <div class="col-md-12 row">
                                    <label class="col-md-2"></label>
                                    <ul class="parsley-errors-list filled col-md-10 " id="parsley-id-5">
                                        <li class="parsley-required">{{ $errors->first("signal_number") }}</li>
                                    </ul>
                                </div>
                            @endif   
                    </div>

                    <div class="form-group row">
                    <label class="col-md-2 text-md-right" for="patient_id">Select Patient</label>
                        <select class="form-control col-md-6 selectpicker" id="patient_id" data-live-search="true" name="patient_id">
                            <option value="" >Select Patient</option>
                            @foreach ($users as $user)
                            
                                <option value="{{ $user->id }}" @if( old('patient_id', $schedule->contact_id) == $user->id ) selected @endif >{{ $user->first_name }} {{ $user->last_name}}</option>
                                
                            @endforeach
                            
                        </select>
                        @if ($errors->has('patient_id') )
                            <div class="col-md-12 row">
                                <label class="col-md-2"></label>
                                <ul class="parsley-errors-list filled col-md-10 " id="parsley-id-5">
                                    <li class="parsley-required">{{ $errors->first("patient_id") }}</li>
                                </ul>
                            </div>
                        @endif   
                    </div>
                    <div class="form-group row">
                        <label class="col-md-2 text-md-right" for="schedule_at">Appointment Date</label>
                        <input class="col-md-6 form-control" id="schedule_at" placeholder="YYYYY-MM-DD hh:ii"
                         name="schedule_at"  autocomplete="off" value="{{ old('schedule_at', $schedule->scheduled_at) }}" />    
                        @if ($errors->has('checkup') )
                                <div class="col-md-12 row">
                                    <label class="col-md-2"></label>
                                    <ul class="parsley-errors-list filled col-md-10 " id="parsley-id-5">
                                        <li class="parsley-required">{{ $errors->first("checkup") }}</li>
                                    </ul>
                                </div>
                            @endif   
                    </div>
                   
                    <b style="margin-left:160px;"> [Write down your message here. Allowed Props [name],[email],[phone],[date] ] </b>
                    <div class="form-group row">
                        <label class="col-md-2 text-md-right" for="message_body">Template Body</label>
                        <textarea type="message_body" name="message_body" class="col-md-6 form-control"
                            placeholder="Enter Template Body" class="form-control" rows="5" id="message_body">{{ old('message_body', $schedule->message_body) }}</textarea>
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
                            Update
                        </button>
                        <button type="reset" class="btn btn-secondary waves-effect waves-light">
                            Reset
                        </button>
                    </div>
                    
                    
                </form>

                
               
                
            </div>
        </div><!-- end col -->
    </div>
    
    @include('user.schedule.include.model')
    
@endsection

@section('page_scripts')

<script src="{{ asset('assets/libs/custombox/custombox.min.js')}}" type="text/javascript"></script>

<!-- Latest compiled and minified JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/js/bootstrap-select.min.js"></script>

<script>


    $(document).ready(function () {
        $('#schedule_at').datetimepicker();
    });

    $(document).ready(function() {
        $('select').niceSelect();
    });
    /**
    * Show saved message templates and insert it in campaign message body
    */
    function showTemplates() {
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