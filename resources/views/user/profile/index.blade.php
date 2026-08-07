@extends('user.layouts.master')
@section('title','Profile')
@section ('page')

    <div class="row">
        <div class="col-xl-12">
            <div class="card-box">
               

                <h4 class="header-title mt-0 mb-5">Profile</h4>

                @include('layouts.flash_messages')

                <form action="{{ route('profile.update') }}" method="POST" data-parsley-validate novalidate>
                    @csrf
                    <div class="form-group row">
                        <label class="col-md-2 text-md-right" for="name">User Name</label>
                        <input type="text" name="name" value="{{ $profile->name }}" class="col-md-6 form-control"
                            placeholder="Enter user name" class="form-control @if ($errors->has('name') ) parsley-error @endif" id="name">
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
                        <label class="col-md-2 text-md-right" for="emailAddress">Email address</label>
                        <input type="email" name="email" value="{{ $profile->email }}" class="col-md-6 form-control"
                            placeholder="Enter email" class="form-control" id="emailAddress">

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
                        <label class="col-md-2 text-md-right" for="pass1">Password</label>
                        <input id="pass1" type="password" name="password" class="col-md-6 form-control" placeholder="Password" required
                            class="form-control">
                    </div>

                    <div class="form-group row">
                        <label class="col-md-2 text-md-right" for="name">TimeZone</label>
                        <select name="timezone" class="col-md-6 form-control">
                            @foreach ($timezones as $timezone)
                                <option value="{{ $timezone }}" @if ($timezone == $profile->timezone) selected @endif>{{ $timezone }}</option>
                            @endforeach
                        </select>
                        @if ($errors->has('timezone') )
                            <div class="col-md-12 row">
                                <label class="col-md-2"></label>
                                <ul class="parsley-errors-list filled col-md-10 " id="parsley-id-5">
                                    <li class="parsley-required">{{ $errors->first("timezone") }}</li>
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