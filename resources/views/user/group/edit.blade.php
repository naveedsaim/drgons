@extends('user.layouts.master')
@section('title','Group Edit')
@section ('page')

    <div class="row">
        <div class="col-xl-12">
            <div class="card-box">
               

                <h4 class="header-title mt-0 mb-5">Settings</h4>

                @include('layouts.flash_messages')

                <form action="{{ route('group.update', $group->id ) }}" method="POST" data-parsley-validate novalidate>
                    @csrf
                    <div class="form-group row">
                        <label class="col-md-2 text-md-right" for="name">Name</label>
                        <input type="text" name="name" value="{{ $group->name }}" class="col-md-6 form-control"
                            placeholder="Enter Group Name" class="form-control @if ($errors->has('name') ) parsley-error @endif" id="name">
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
                        <label class="col-md-2 text-md-right" for="description">Description</label>
                        <textarea type="description" name="description" class="col-md-6 form-control"
                            placeholder="Enter Group Description" class="form-control" rows="5" id="description">{{ old('description', $group->description) }}</textarea>
                            @if ($errors->has('description') )
                                <div class="col-md-12 row">
                                    <label class="col-md-2"></label>
                                    <ul class="parsley-errors-list filled col-md-10 " id="parsley-id-5">
                                        <li class="parsley-required">{{ $errors->first("description") }}</li>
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