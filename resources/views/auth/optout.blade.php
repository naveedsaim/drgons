@extends('layouts.app')
@section('title','Login')
<style>

</style>
@section('content')
    <div class="account-pages mt-5 mb-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-8 col-lg-6 col-xl-5">
                        <div class="text-center">
                            <a href="index.html">
                                <span><h1>Dragon Messages</h1></span>
                                {{-- <span><img src="assets/images/logo-dark.png" alt="" height="22"></span> --}}
                            </a>
                            <p class="text-muted mt-2 mb-4"></p>
                        </div>
                        <div class="card">
                            @include('layouts.flash_messages')

                            <div class="card-body p-4">
                                
                                <div class="text-center mb-4">
                                    <h4 class="text-uppercase mt-0">Keep update</h4>
                                </div>

                                <form class="form-horizontal form-material" method="POST" id="loginform" action="{{ route('optout') }}">
                                        {{ csrf_field() }}  
                                        {{-- <h3 class="text-center m-b-20">Sign In</h3> --}}
                                        <div class="form-group ">
                                            <div class="col-xs-12">
                                                    
                                                    <input id="first_name" type="text" class="form-control 
                                                    @error('first_name') is-invalid @enderror" 
                                                    name="first_name" placeholder="first_name" value="{{ old('first_name') }}" required autocomplete="first_name" autofocus>
                
                                                    @error('first_name')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                    @enderror
                                            </div>        
                                        </div>
                                        <div class="form-group ">
                                            <div class="col-xs-12">
                                                    
                                                    <input id="last_name" type="text" class="form-control 
                                                    @error('last_name') is-invalid @enderror" 
                                                    name="last_name" placeholder="last_name" value="{{ old('last_name') }}" required autocomplete="last_name" autofocus>
                
                                                    @error('last_name')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                    @enderror
                                            </div>        
                                        </div>
                                        <div class="form-group ">
                                            <div class="col-xs-12">
                                                    
                                                    <input id="number" type="text" class="form-control 
                                                    @error('phone_number') is-invalid @enderror" 
                                                    name="phone_number" placeholder="number" value="{{ old('phone_number') }}" required autocomplete="phone_number" autofocus>
                
                                                    @error('phone_number')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                    @enderror
                                            </div>        
                                        </div>
                                        
                                        <div class="form-group ">
                                            <div class="col-xs-12">
                                                    
                                                    <input id="email" type="email" class="form-control 
                                                    @error('email') is-invalid @enderror" 
                                                    name="email" placeholder="Email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                
                                                    @error('email')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                    @enderror
                                            </div>        
                                        </div>
                                        <div class="form-group ">
                                            <div class="col-xs-12">
                                                    <textarea class="form-control 
                                                    @error('message') is-invalid @enderror" 
                                                    name="message" placeholder="message"
                                                    rows="5">{{ old('message') }}</textarea>
                
                                                    @error('message')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                    @enderror
                                            </div>        
                                        </div>
                                        <div class="form-group row">
                                            <div class="col-md-12">
                                                <div class="d-flex no-block align-items-center">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input" name="optout" id="optout" {{ old('optout') ? 'checked' : '' }}>
                                                        <label class="custom-control-label" for="optout">I acknowledge that by submitting this form on DragonMessages and accept DragonMessages to send me marketing or promotional material by texts or calls through SMS Texting or automatic voice recording system related to goods or services I am inquiring about to the phone number I am providing here. By submitting this consent form I am not required to purchase any good or services from DragonMessages</label>
                                                    </div> 
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group text-center">
                                            <div class="col-xs-12 p-b-20">
                                                <button class="btn btn-block btn-lg btn-info btn-rounded" type="submit">{{ __('Save') }}</button>
                                            </div>
                                        </div>
                                        
                                    </form>
                                    {{-- <p class="text-muted">Go to<a href="{{ route('login') }}" class="text-dark ml-1"><b>Login</b></a></p> --}}
                            </div> <!-- end card-body -->
                        </div>
                        <!-- end card -->

                    </div> <!-- end col -->
                </div>
                <!-- end row -->
            </div>
            <!-- end container -->
        </div>
@endsection