@extends('user.layouts.master')
@section('title','Time Setting')
@section ('page')

    <div class="row">
        <div class="col-xl-12">
            <div class="card-box">
               

                <h4 class="header-title mt-0 mb-5">Time Setting</h4>

                @include('layouts.flash_messages')

                <form action="{{ route('time.update', $time->id ) }}" method="POST" data-parsley-validate novalidate>
                    @csrf
                
                    <div class="form-group row">
                        <label class="col-md-2 text-md-right" for="time">Time Enter in Hours</label>
                        <input type="number" name="time" class="col-md-6 form-control" placeholder="Enter time in Hours less then 72 Hours" min="0" max="72" value="{{ old('time', $time->time) }}" >
                            @if ($errors->has('time') )
                                <div class="col-md-12 row">
                                    <label class="col-md-2"></label>
                                    <ul class="parsley-errors-list filled col-md-10 " id="parsley-id-5">
                                        <li class="parsley-required">{{ $errors->first("time") }}</li>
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