@extends('user.layouts.master')
@section('title','Contact Create')
@section ('page')

    <div class="row">
        <div class="col-xl-12">
            <div class="card-box">
               

                <h4 class="header-title mt-0 mb-5">Create Contact</h4>

                @include('layouts.flash_messages')

                <form action="{{ route('contact.store') }}" method="POST" data-parsley-validate novalidate>
                    @csrf
                    <div class="form-group row">
                        <label class="col-md-2 text-md-right" for="first_name">First Name</label>
                        <input type="text" name="first_name" value="{{ old('first_name') }}" class="col-md-6 form-control"
                            placeholder="Enter Contact First Name" class="form-control @if ($errors->has('first_name') ) parsley-error @endif" id="first_name">
                            @if ($errors->has('first_name') )
                                <div class="col-md-12 row">
                                    <label class="col-md-2"></label>
                                    <ul class="parsley-errors-list filled col-md-10 " id="parsley-id-5">
                                        <li class="parsley-required">{{ $errors->first("first_name") }}</li>
                                    </ul>
                                </div>
                            @endif   
                    </div>
                    <div class="form-group row">
                        <label class="col-md-2 text-md-right" for="last_name">Last Name</label>
                        <input type="text" name="last_name" value="{{ old('last_name') }}" class="col-md-6 form-control"
                            placeholder="Enter Contact Last Name" class="form-control @if ($errors->has('last_name') ) parsley-error @endif" id="last_name">
                            @if ($errors->has('last_name') )
                                <div class="col-md-12 row">
                                    <label class="col-md-2"></label>
                                    <ul class="parsley-errors-list filled col-md-10 " id="parsley-id-5">
                                        <li class="parsley-required">{{ $errors->first("last_name") }}</li>
                                    </ul>
                                </div>
                            @endif   
                    </div>
                    <div class="form-group row">
                        <label class="col-md-2 text-md-right" for="email">Email</label>
                        <input type="text" name="email" value="{{ old('email') }}" class="col-md-6 form-control"
                            placeholder="Enter Contact Email" class="form-control @if ($errors->has('email') ) parsley-error @endif" id="email">
                            @if ($errors->has('email') )
                                <div class="col-md-12 row">
                                    <label class="col-md-2"></label>
                                    <ul class="parsley-errors-list filled col-md-10 " id="parsley-id-5">
                                        <li class="parsley-required">{{ $errors->first("email") }}</li>
                                    </ul>
                                </div>
                            @endif   
                    </div>

                    
                    {{-- <!-- <div class="form-group row">
                        <label class="col-md-2 text-md-right" for="country">Country</label>
                        @include('admin.contact.country')
                        @if ($errors->has('country') )
                            <div class="col-md-12 row">
                                <label class="col-md-2"></label>
                                <ul class="parsley-errors-list filled col-md-10 " id="parsley-id-5">
                                    <li class="parsley-required">{{ $errors->first("country") }}</li>
                                </ul>
                            </div>
                        @endif   
                    </div> --> --}}

                    <!-- <b style="margin-left:257px;"> Please Enter Phone Number without Country Code </b> -->
                    <div class="form-group row">
                        <label class="col-md-2 text-md-right" for="phone_number">Phone Number</label>
                        <input type="text" name="phone_number" value="{{ old('phone_number') }}" class="col-md-6 form-control"
                            placeholder="Enter Contact Phone Number" class="form-control @if ($errors->has('phone_number') ) parsley-error @endif" id="phone_number">
                        @if ($errors->has('phone_number') )
                            <div class="col-md-12 row">
                                <label class="col-md-2"></label>
                                <ul class="parsley-errors-list filled col-md-10 " id="parsley-id-5">
                                    <li class="parsley-required">{{ $errors->first("phone_number") }}</li>
                                </ul>
                            </div>
                        @endif   
                    </div>

					<div class="form-group row">
                        <label class="col-md-2 text-md-right" for="fax_number">Fax Number</label>
                        <input type="text" name="fax_number" value="{{ old('fax_number') }}" class="col-md-6 form-control"
                            placeholder="Enter Contact Fax Number" class="form-control @if ($errors->has('fax_number') ) parsley-error @endif" id="fax_number">
                        @if ($errors->has('fax_number') )
                            <div class="col-md-12 row">
                                <label class="col-md-2"></label>
                                <ul class="parsley-errors-list filled col-md-10 " id="parsley-id-5">
                                    <li class="parsley-required">{{ $errors->first("fax_number") }}</li>
                                </ul>
                            </div>
                        @endif   
                    </div>
                    <div class="form-group row">
                        <label class="col-md-2 text-md-right" for="group">Select Group</label>
                            <select class="form-control col-md-6" name="group">
                                <option value="" >Select Group</option>
                                @foreach ($groups as $group)
                                    <option value="{{ $group->id }}" @if( old('group') == $group->id ) selected @endif >{{ $group->name }}</option>
                                @endforeach
                               
                            </select>
                            @if ($errors->has('group') )
                                <div class="col-md-12 row">
                                    <label class="col-md-2"></label>
                                    <ul class="parsley-errors-list filled col-md-10 " id="parsley-id-5">
                                        <li class="parsley-required">{{ $errors->first("group") }}</li>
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