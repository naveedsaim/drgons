@extends('user.layouts.master')
@section('title','Contact Create')
@section ('page')

    <div class="row">
        <div class="col-xl-12">
            <div class="card-box">
               

                <h4 class="header-title mt-0 mb-5">Create Contact</h4>

                @include('layouts.flash_messages')

                <form action="{{ route('contact.upload.store') }}" method="post" enctype="multipart/form-data">
                    @csrf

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
                    <!-- <input type="file" name="ccc"  class="col-md-6 form-control"> -->
                    <div class="form-group row">
                        <label class="col-md-2 text-md-right" for="csv_file">Upload CSV_file</label>
                        <input type="file" name="csv_file" value="{{ old('csv_file') }}" class="col-md-6 form-control"
                            placeholder="Enter Contact Upload CSV File" class="form-control @if ($errors->has('csv_file') ) parsley-error @endif" id="csv_file">
                        @if ($errors->has('csv_file') )
                            <div class="col-md-12 row">
                                <label class="col-md-2"></label>
                                <ul class="parsley-errors-list filled col-md-10 " id="parsley-id-5">
                                    <li class="parsley-required">{{ $errors->first("csv_file") }}</li>
                                </ul>
                            </div>
                        @endif   
                    </div>

                    <hr class="mb-4">
                   
                    <div class="form-group col-md-8 text-right mb-5">
                        <button type="button" data-toggle="modal" data-target="#file_structure" class="btn btn-raised btn-warning mr-1">
                           <i class="ft-info"></i> File Structure
                        </button>
                        
                        <button class="btn btn-primary waves-effect waves-light mr-1" type="submit">
                            Upload
                        </button>
                    </div>
                    
                </form>
            </div>
        </div><!-- end col -->
    </div>

@endsection

@section('page_js')
    <div class="modal inmodal fade" id="file_structure" tabindex="-1" role="dialog" aria-hidden="true" style="z-index:100000;">
        <div class="modal-dialog modal-lg">
        <div class="modal-content p-4">
            <h2 class="text-center">File Structure For Contact CSV</h2>
            <table class="table table-bordered table-hover table-striped">
                <thead>
                    <tr>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Email</th>
                        <th>Number</th>
                        
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="7">
                            <h4 class="text-center">
                                ** Follow to Above Column Structure To Upload Contacts **
                            </h4>
                            <h4 class="text-center">
                                ** Do not Inlcude Headers **
                            </h4>
                            <h4 class="text-center">
                                ** First Row will be taken as Real data **
                            </h4>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary waves-effect waves-light" data-dismiss="modal">Close</button>
            </div>
        </div>
        </div>
    </div>
@endsection