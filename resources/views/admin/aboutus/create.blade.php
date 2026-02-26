[17:38, 02/04/2025] Namrata Bfc: @extends('admin.layout.master')
@section('content')
<div class="page-content">
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    @if(!empty($editabout))
                    <h4 class="mb-sm-0">Edit About Data</h4>
                    <a href="{{route('admin.aboutus.create')}}">
                        <button class="btn btn-primary">Add About Data</button>
                    </a>
                    @else
                    <h4 class="mb-sm-0">About Data</h4>
                    @endif
                </div>

            </div>
        </div>

        <!-- end page title -->
        <div class="row mt-2">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <form method="post" id="addForm" action="{{ route('admin.aboutus.store') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-sm-12 mt-1">
                                    <div class="row">


                                        <div class="col-sm-6 mt-1">
                                            <div class="row">
                                                <div class="col-sm-6">
                                                    <input type="hidden" class="form-control" name="id" value="{{ old('id', !empty($editabout) ? $editabout->id : '') }}">
                                                    <div class="form-group">
                                                        <label class="control-label font-weight-600">Name <span class="text-danger fw-bold">*</span></label>
                                                        <input type="text" class="form-control" name="name" value="{{ old('name', !empty($editabout) ? $editabout->name : '') }}" required>
                                                        @error('name')
                                                        <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                 <div class="form-group">
                                                        <label class="control-label font-weight-600">Title <span class="text-danger fw-bold">*</span></label>
                                                        <input type="text" class="form-control" name="title" value="{{ old('title', !empty($editabout) ? $editabout->title : '') }}">
                                                        @error('title')
                                                        <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-sm-12 mt-3">
                                                    <div class="form-group">
                                                        <label>Designation <span class="text-danger fw-bold">*</span></label>
                                                        <!-- <input type="text" class="form-control" name="designation" value="{{ old('designation', !empty($editabout) ? $editabout->designation : '') }}"> -->
                                                        <select class="form-control select2" name="designation" id="designation">
                                                    @if(empty($editabout))
                                                    <option disabled value="" selected>Choose Designation</option>
                                                    @endif
                                                     <option value="1" {{ (!empty($editabout) && $editabout->designation == '1') ? 'selected' : '' }}> Festival Mentor </option>
                                                     <option value="2" {{ (!empty($editabout) && $editabout->designation == '2') ? 'selected' : '' }}> Festival Founder </option>
                                                     <option value="3" {{ (!empty($editabout) && $editabout->designation == '3') ? 'selected' : '' }}>  Festival Advisors </option>
                                                     <option value="4" {{ (!empty($editabout) && $editabout->designation == '4') ? 'selected' : '' }}>  Festival Core Committee </option>
                                                </select>
                                                        @error('designation')
                                                        <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 mt-1">
                                            <div class="row">
                                                <div class="col-sm-12 mt-1">
                                                    <div class="form-group">
                                                        <label class="control-label font-weight-600">Image <span class="text-danger fw-bold"> *</span></label>
                                                        <input type="file" class="form-control dropify" name="image" data-default-file="{{ (!empty($editabout)) ? asset('storage/'.$editabout->image) : '' }}">
                                                        @error('image')
                                                        <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                    </div>
                                </div>
                                <div class="col-sm-12 mt-2">
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <label class="control-label font-weight-600">Description <span class="text-danger fw-bold">*</span></label>
                                                <textarea class="form-control summernote" name="description" id="description">{{ old('description', !empty($editabout) ? $editabout->description : '') }}</textarea>
                                                @error('description')
                                                <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>



                            </div>

                    </div>
                    <div class="row m-2">
                        <div class="col-sm-12">
                            <div class="row">
                                <div class="col-md-12">
                                    <button class="mt-3 btn btn-primary  p-2 form-btn" id="videoBtn">SAVE <i class="fa fa-spin fa-spinner" id="videoSpin" style="display:none;"></i></button>
                                    <a href="{{ route('admin.aboutus.index') }}"><button class="mt-3 btn btn-danger  p-2 form-btn" id=""><a class="text-white" href="{{ route('admin.aboutus.index') }}">Cancel</a></button></a>
                                </div>
                            </div>
                        </div>
                    </div>

                    </form>


                </div>
            </div>
        </div>

        <!-- end row -->
    </div> <!-- container-fluid -->
</div>

@endsection
@section('externaljs')

<script>
    //Form VAlidation JS **********************************

    $(document).ready(function() {
        $('.dropify').dropify();

        // Check if default file is set for thumbnail input
        var defaultThumbnail = $('.dropify').data('default-file');
        $('#addForm').validate({
            ignore: 'hidden',
            rules: {
                name: {
                    required: true
                },
                designation: {
                    required: true
                },

                image: { // Add validation rules for image
                    required: !defaultThumbnail, // Make it required
                }

            },
            messages: {
                name: {
                    required: "Please enter name",

                },
                designation: {
                    required: "Please enter designation",

                },

                image: {
                    required: "Please select image",

                }
            },
            errorElement: 'span',
            errorPlacement: function(error, element) {
                if (element.attr("name") == "userid" || "month") {
                    error.addClass('text-danger');
                    error.insertAfter(element.parent());
                } else {
                    error.addClass('text-danger');
                    error.insertAfter(element);
                }
            },
            highlight: function(element) {
                $(element).addClass('is-invalid mb-1');
            },
            unhighlight: function(element) {
                $(element).removeClass('is-invalid mb-1');
            }
        });
        // Custom validation for Summernote description

    });

    $('.dropify').on('change', function() {
        if ($(this).dropify('hasFile')) {
            $('#thumbnail-error').hide(); // Hide the error message
        } else {
            $('#thumbnail-error').show(); // Show the error message if no file is uploaded
        }
    });

    // Listen for Dropify file clear
    $('.dropify').on('dropify.afterClear', function() {
        $('#thumbnail-error').show(); // Show the error message
    });
</script>
@endsection
