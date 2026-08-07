@extends('user.layouts.master')
@section('title','Response Create')
@section ('page')

    <div class="row">
        <div class="col-xl-12">
            <div class="card-box">
               

                <h4 class="header-title mt-0 mb-5">Add new Response</h4>

                @include('layouts.flash_messages')

                <form action="{{ route('responder.store') }}" method="POST" data-parsley-validate novalidate>
                    @csrf
                    <div class="form-group row">
                        <label class="col-md-2 text-md-right" for="title">Name</label>
                        <input type="text" name="title" value="{{ old('title') }}" class="col-md-6 form-control"
                            placeholder="Enter Name" class="form-control @if ($errors->has('title') ) parsley-error @endif" id="title">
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
                        <label class="col-md-2 text-md-right" for="description">Body</label>
                        <textarea type="body" name="body" class="col-md-6 form-control"
                            placeholder="Enter Body" class="form-control"  rows="10" id="body">{{ old('body') }}</textarea>
                            @if ($errors->has('body') )
                                <div class="col-md-12 row">
                                    <label class="col-md-2"></label>
                                    <ul class="parsley-errors-list filled col-md-10 " id="parsley-id-5">
                                        <li class="parsley-required">{{ $errors->first("body") }}</li>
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