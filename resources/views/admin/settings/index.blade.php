@extends('admin.layouts.master')
@section('title','Settings')
@section ('page')

    <div class="row">
        <div class="col-xl-12">
            <div class="card-box">
               

                <h4 class="header-title mt-0 mb-5">Settings</h4>

                @include('layouts.flash_messages')

                <form action="{{ route('admin.setting.update') }}" method="POST" data-parsley-validate novalidate>
                    @csrf
                    <div class="form-group row">
                        <label class="col-md-2 text-md-right" for="sid">Project ID</label>
                        <input type="text" name="sid" value="{{ $settings->sid }}" class="col-md-6 form-control"
                            placeholder="Enter Project ID" class="form-control @if ($errors->has('sid') ) parsley-error @endif" id="sid">
                            @if ($errors->has('sid') )
                                <div class="col-md-12 row">
                                    <label class="col-md-2"></label>
                                    <ul class="parsley-errors-list filled col-md-10 " id="parsley-id-5">
                                        <li class="parsley-required">{{ $errors->first("sid") }}</li>
                                    </ul>
                                </div>
                            @endif   
                    </div>

                    <div class="form-group row">
                        <label class="col-md-2 text-md-right" for="token">TOKEN</label>
                        <input type="token" name="token" value="{{ $settings->token }}" class="col-md-6 form-control"
                            placeholder="Enter token" class="form-control" id="token">

                            @if ($errors->has('token') )
                                <div class="col-md-12 row">
                                    <label class="col-md-2"></label>
                                    <ul class="parsley-errors-list filled col-md-10 " id="parsley-id-5">
                                        <li class="parsley-required">{{ $errors->first("token") }}</li>
                                    </ul>
                                </div>
                            @endif 
                    </div>
                    <div class="form-group row">
                        <label class="col-md-2 text-md-right" for="url">Space URL</label>
                        <input type="url" name="url" value="{{ $settings->url }}" class="col-md-6 form-control"
                            placeholder="Enter Space URL" class="form-control" id="url">

                            @if ($errors->has('url') )
                                <div class="col-md-12 row">
                                    <label class="col-md-2"></label>
                                    <ul class="parsley-errors-list filled col-md-10 " id="parsley-id-5">
                                        <li class="parsley-required">{{ $errors->first("url") }}</li>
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