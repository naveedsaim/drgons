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

                            <div class="card-body p-4">
                                
                                <div class="text-center mb-4">
                                    <h4 class="text-uppercase mt-0">Sign In</h4>
                                </div>

                                <form class="form-horizontal form-material" method="POST" id="loginform" action="{{ route('login') }}">
                                        {{ csrf_field() }}  
                                        {{-- <h3 class="text-center m-b-20">Sign In</h3> --}}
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
                
                                        <div class="form-group">
                                            <div class="col-xs-12">
                                                    
                                                    <input id="password" type="password" placeholder="Password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
                                                    @error('password')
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
                                                        <input type="checkbox" class="custom-control-input" id="rememberme" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                                        <label class="custom-control-label" for="rememberme">{{ __('Remember Me') }}</label>
                                                    </div> 
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group text-center">
                                            <div class="col-xs-12 p-b-20">
                                                <button class="btn btn-block btn-lg btn-info btn-rounded" type="submit">{{ __('Login') }}</button>
                                            </div>
                                        </div>
                                        
                                        {{-- <div class="form-group m-b-0">
                                            <div class="col-sm-12 text-center">
                                                Don't have an account? <a href="pages-register.html" class="text-info m-l-5"><b>Sign Up</b></a>
                                            </div> --}}
                                        </div>
                                    </form>
                                    <p class="text-muted">Do you want Update<a href="{{ route('optin') }}" class="text-dark ml-1"><b>optout</b></a></p>

                            </div> <!-- end card-body -->
                        </div>
                        <!-- end card -->

                        {{-- <div class="row mt-3">
                            <div class="col-12 text-center">
                                <p> <a href="pages-recoverpw.html" class="text-muted ml-1"><i class="fa fa-lock mr-1"></i>Forgot your password?</a></p>
                                <p class="text-muted">Don't have an account? <a href="pages-register.html" class="text-dark ml-1"><b>Sign Up</b></a></p>
                            </div> <!-- end col -->
                        </div> --}}
                        <!-- end row -->

                    </div> <!-- end col -->
                </div>
                <!-- end row -->
            </div>
            <!-- end container -->
        </div>
@endsection