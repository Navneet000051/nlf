@extends('admin.layout.master')
@section('content')
<div class="page-content">
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    @if(!empty($editspeaker))
                    <h4 class="mb-sm-0">Edit Speaker Data</h4>
                    <a href="{{route('admin.speakerdata.create')}}">
                        <button class="btn btn-primary">Add Speaker Data</button>
                    </a>
                    @else
                    <h4 class="mb-sm-0">Speaker Data</h4>
                    @endif
                </div>

            </div>
        </div>

        <!-- end page title -->
        <div class="row mt-2">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <form method="post" id="addForm" action="{{ route('admin.speakerdata.store') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-sm-12 mt-1">
                                    <div class="row">


                                        <div class="col-sm-8 mt-1">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <input type="hidden" class="form-control" name="id" value="{{ old('id', !empty($editspeaker) ? $editspeaker->id : '') }}">
                                                    <div class="form-group">
                                                        <label class="control-label font-weight-600">Name <span class="text-danger fw-bold">*</span></label>
                                                        <input type="text" class="form-control" name="name" value="{{ old('name', !empty($editspeaker) ? $editspeaker->name : '') }}" required>
                                                        @error('name')
                                                        <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-sm-6 mt-3">
                                                    <div class="form-group">
                                                        <label>Designation <span class="text-danger fw-bold"></span></label>
                                                        <input type="text" class="form-control" name="designation" value="{{ old('designation', !empty($editspeaker) ? $editspeaker->designation : '') }}">
                                                        @error('designation')
                                                        <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-sm-6 mt-3">
                                                    <div class="form-group">
                                                        <label>Edition Type <span class="text-danger fw-bold">*</span></label>
                                                       <select class="form-control select2" name="edition_type" id="edition_type" required>
                                                    @if(empty($editspeaker))
                                                    <option disabled value="" selected>Choose Edition Type</option>
                                                    @endif
                                                     <option value="1" {{ (!empty($editspeaker) && $editspeaker->edition_type == '1') ? 'selected' : '' }}> First Edition </option>
                                                     <option value="2" {{ (!empty($editspeaker) && $editspeaker->edition_type == '2') ? 'selected' : '' }}> Second Edition </option>
                                                    </select>
                                                        @error('edition_type')
                                                        <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-4 mt-1">
                                            <div class="row">
                                                <div class="col-sm-12 mt-1">
                                                    <div class="form-group">
                                                    <label class="control-label font-weight-600">Image <span class="text-danger fw-bold">size(370*420) *</span></label>
                                                        <input type="file" class="form-control dropify" name="image" data-default-file="{{ (!empty($editspeaker)) ? asset('storage/'.$editspeaker->image) : '' }}">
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
                                                <textarea class="form-control summernote" name="description" id="description">{{ old('description', !empty($editspeaker) ? $editspeaker->description : '') }}</textarea>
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
                                    <a href="{{ route('admin.speakerdata.index') }}"><button class="mt-3 btn btn-danger  p-2 form-btn" id=""><a class="text-white" href="{{ route('admin.speakerdata.index') }}">Cancel</a></button></a>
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
    //Form VAlidation JS **************************************************************************************************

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
                // designation: {
                //     required: true
                // },
                edition_type: {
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
              //  designation: {
              //          required: "Please enter designation",
               //      },
                edition_type: {
                    required: "Please select edition type",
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