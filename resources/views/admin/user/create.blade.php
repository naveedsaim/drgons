@extends('admin.layouts.master')
@section('title','User Create')
@section('page_css')
<link href="{{ asset('assets/libs/custombox/custombox.min.css') }}" rel="stylesheet">
<!-- Latest compiled and minified CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/css/bootstrap-select.min.css">

@endsection
@section ('page')

    <div class="row">
        <div class="col-xl-12">
            <div class="card-box">
               

                <h4 class="header-title mt-0 mb-5">Create User</h4>

                @include('layouts.flash_messages')

                <form action="{{ route('user.store') }}" method="POST" data-parsley-validate novalidate>
                    @csrf
                    <div class="form-group row">
                        <label class="col-md-2 text-md-right" for="name">Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="col-md-6 form-control"
                            placeholder="Enter User Name" class="form-control @if ($errors->has('name') ) parsley-error @endif" id="name">
                            @if ($errors->has('name') )
                                <div class="col-md-12 row">
                                    <label class="col-md-2"></label>
                                    <ul class="parsley-errors-list filled col-md-10 " id="parsley-id-5">
                                        <li class="parsley-required">{{ $errors->first("name") }}</li>
                                    </ul>
                                </div>
                            @endif   
                    </div>
                   
                    <div class="form-group row">
                        <label class="col-md-2 text-md-right" for="email">Email</label>
                        <input type="text" name="email" value="{{ old('email') }}" class="col-md-6 form-control"
                            placeholder="Enter User Email" class="form-control @if ($errors->has('email') ) parsley-error @endif" id="email">
                            @if ($errors->has('email') )
                                <div class="col-md-12 row">
                                    <label class="col-md-2"></label>
                                    <ul class="parsley-errors-list filled col-md-10 " id="parsley-id-5">
                                        <li class="parsley-required">{{ $errors->first("email") }}</li>
                                    </ul>
                                </div>
                            @endif   
                    </div>

                    <div class="form-group row">
                        <label class="col-md-2 text-md-right" for="number">Number</label>
                        
                        <input type="text" name="number" value="{{ old('number') }}" class="col-md-6 form-control"
                            placeholder="Enter User Number" class="form-control @if ($errors->has('number') ) parsley-error @endif" id="number">
                        @if ($errors->has('number') )
                            <div class="col-md-12 row">
                                <label class="col-md-2"></label>
                                <ul class="parsley-errors-list filled col-md-10 " id="parsley-id-5">
                                    <li class="parsley-required">{{ $errors->first("number") }}</li>
                                </ul>
                            </div>
                        @endif   
                    </div>           
                    <div class="form-group row">
                        <label class="col-md-2 text-md-right" for="password">Password</label>
                        <input type="text" name="password" value="{{ old('password') }}" class="col-md-6 form-control"
                            placeholder="Enter Contact Last Name" class="form-control @if ($errors->has('password') ) parsley-error @endif" id="password">
                            @if ($errors->has('password') )
                                <div class="col-md-12 row">
                                    <label class="col-md-2"></label>
                                    <ul class="parsley-errors-list filled col-md-10 " id="parsley-id-5">
                                        <li class="parsley-required">{{ $errors->first("password") }}</li>
                                    </ul>
                                </div>
                            @endif   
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

@endsection

@section('page_scripts')
<script src="{{ asset('assets/libs/custombox/custombox.min.js')}}" type="text/javascript"></script>

<!-- Latest compiled and minified JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/js/bootstrap-select.min.js"></script>
<script>




//$(function(){
//    fetchFromNumbers();
//});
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

	$(document).ready(function() {
        $('select').niceSelect();
    });

</script>

@endsection