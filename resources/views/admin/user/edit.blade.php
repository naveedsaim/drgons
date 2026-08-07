@extends('admin.layouts.master')
@section('title','User Edit')
@section ('page')

    <div class="row">
        <div class="col-xl-12">
            <div class="card-box">
               

                <h4 class="header-title mt-0 mb-5">User Update</h4>

                @include('layouts.flash_messages')

                <form action="{{ route('user.update', $user->id) }}" method="POST" data-parsley-validate novalidate>
                    @csrf
                    <div class="form-group row">
                        <label class="col-md-2 text-md-right" for="name">Name</label>
                        <input type="text" name="name" value="{{ $user->name }}" class="col-md-6 form-control"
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
                        <input type="text" name="email" value="{{ $user->email }}" class="col-md-6 form-control"
                            placeholder="Enter user email" class="form-control @if ($errors->has('email') ) parsley-error @endif" id="email">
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
                        <label class="col-md-2 text-md-right" for="number"> Number</label>
                        
                        <input type="text" name="number" value="{{ $user->number }}" class="col-md-6 form-control"
                            placeholder="Enter user number" class="form-control @if ($errors->has('number') ) parsley-error @endif" id="number">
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
                        <input type="password" name="password" value="" class="col-md-6 form-control"
                            placeholder="Enter Password" class="form-control @if ($errors->has('password') ) parsley-error @endif" id="password">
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

@endsection

@section('page_scripts')

<script>




// $(function(){
    // fetchFromNumbers();
// });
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


</script>

@endsection