{{--Show Messages Templates--}}
<div class="modal fade bs-example-modal-xl" id="messages_templates" tabindex="-1" role="dialog" aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myExtraLargeModalLabel">Message Templates</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover w-100">
                        <thead>
                            <th width="7%">Sr #</th>
                            <th width="25%">Title</th>
                            <th>Template Body</th>
                            <th>Action</th>
                        </thead>
                        <tbody>

                            @php $counter=0 @endphp
                            @foreach($templates as $template)
                            <tr class="gradeC">
                                <td>{{++$counter}}</td>
                                <td>{{$template->title}}</td>
                                <td>{{$template->body}}</td>

                                <td>
                                    <button type="button" data-dismiss="modal" data-id="{{$template->id}}" 
                                        data-value="{{$template->body}}" 
                                        class="btn btn-success add_template">Insert
                                    </button>
                                </td>
                            </tr>
                            @endforeach

                        </tbody>
                        <tfoot>
                            <th>Sr #</th>
                            <th>Title</th>
                            <th>Template Body</th>
                            <th>Action</th>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- <div class="modal inmodal fade" id="messages_templates" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Message Templates</h4>
                <button type="button" class="close" data-dismiss="modal" title="Close"><span aria-hidden="true">&times;</span><span
                    class="sr-only">Close</span></button>
                </div>
                <div class="modal-body" id="modelBody">

                <div class="form-group row {{ $errors->has('to_numbers') ? ' has-error' : '' }}">
                    <label for="to_numbers" class="col-md-3 label-control text-left">Filter by Category</label>
                    <div class="col-md-6">
                         <select class="form-control" id="filterByCategory">
                            <option value="">--All--</option>
                            @foreach($categories as $category)
                                <option value="{{$category->name}}"> {{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <hr>

                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover w-100">
                            <thead>
                                <th width="7%">Sr #</th>
                                <th width="25%">Title</th>
                                <th>Template Body</th>
                                <th>Template Category</th>
                                <th>Action</th>
                            </thead>
                            <tbody>

                                @php $counter=0 @endphp
                                @foreach($templates as $template)
                                <tr class="gradeC">
                                    <td>{{++$counter}}</td>
                                    <td>{{$template->title}}</td>
                                    <td>{{$template->body}}</td>
                                    <td>{{$template->Category->name}}</td>

                                    <td>
                                        <button type="button" data-dismiss="modal" data-id="{{$template->id}}" 
                                            data-value="{{$template->body}}" 
                                            class="btn btn-success add_template">Insert
                                        </button>
                                    </td>
                                </tr>
                                @endforeach

                            </tbody>
                            <tfoot>
                                <th>Sr #</th>
                                <th>Title</th>
                                <th>Template Body</th>
                                <th>Action</th>
                            </tfoot>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>

                </div>
            </div>
        </div>
    </div>
</div> --}}
