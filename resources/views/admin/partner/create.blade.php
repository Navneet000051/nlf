@extends('admin.layout.master')
@section('content')
<div class="page-content">
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    @if(!empty($editpartner))
                    <h4 class="mb-sm-0">Edit Partner Data</h4>
                    <a href="{{route('admin.partners.create')}}">
                        <button class="btn btn-primary">Add Partner Data</button>
                    </a>
                    @else
                    <h4 class="mb-sm-0">Partner Data</h4>
                    @endif
                </div>

            </div>
        </div>

        <!-- end page title -->
        <div class="row mt-2">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <form method="post" id="addForm" action="{{ route('admin.partners.store') }}" enctype="multipart/form-data">
                            @csrf
                                    <div class="row">
                                        <div class="col-sm-12 mt-1">
                                            <div class="row">
                                                <div class="col-sm-12 col-md-4">
                                                    <input type="hidden" class="form-control" name="id" value="{{ old('id', !empty($editpartner) ? $editpartner->id : '') }}">
                                                    <div class="form-group">
                                                        <label class="control-label font-weight-600">Heading</label>
                                                        <input type="text" class="form-control" name="heading" value="{{ old('heading', !empty($editpartner) ? $editpartner->heading : '') }}" >
                                                        @error('heading')
                                                        <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-sm-12 col-md-4">
                                                    <div class="form-group">
                                                        <label>Sub Heading</label>
                                                        <input type="text" class="form-control" name="subheading" value="{{ old('subheading', !empty($editpartner) ? $editpartner->subheading : '') }}">
                                                        @error('subheading')
                                                        <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-sm-12 col-md-4">
                                                    <div class="form-group">
                                                        <label class="control-label font-weight-600">Partner Type <span class="text-danger fw-bold">*</span></label>
                                                    
        
                                                        <select class="form-control select2" name="partnertype" id="partnertype">
                                                            @if(empty($editpartner))
                                                            <option disabled value="" selected>Choose Partner Type</option>
                                                            @endif
                                                            <option value="1" {{ (!empty($editpartner) && $editpartner->partnertype == '1') ? 'selected' : '' }}> Festival Venue Partner </option>
                                                            <option value="2" {{ (!empty($editpartner) && $editpartner->partnertype == '2') ? 'selected' : '' }}> Hospitality Partner </option>
                                                            <option value="3" {{ (!empty($editpartner) && $editpartner->partnertype == '3') ? 'selected' : '' }}> Creative Partner </option>
                                                            <option value="4" {{ (!empty($editpartner) && $editpartner->partnertype == '4') ? 'selected' : '' }}> Experience Partner </option>
                                                            <option value="5" {{ (!empty($editpartner) && $editpartner->partnertype == '5') ? 'selected' : '' }}> Digital Partner </option>
                                                            <option value="6" {{ (!empty($editpartner) && $editpartner->partnertype == '6') ? 'selected' : '' }}> Curtain Raiser Venue Partner </option>
                                                        </select>
                                                        @error('partnertype')
                                                        <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                               </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 mt-2">
                                            <div class="row">
                                                <div class="col-sm-12 mt-1">
                                                    <div class="form-group">
                                                        <label class="control-label font-weight-600">Image <span class="text-danger fw-bold">size(360*192) *</span></label>
                                                        <input type="file" class="form-control dropify" name="image" data-default-file="{{ (!empty($editpartner)) ? asset('storage/'.$editpartner->image) : '' }}">
                                                        @error('image')
                                                        <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                              
                                    <div class="row my-2">
                                        <div class="col-sm-12">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <button class="mt-3 btn btn-primary  p-2 form-btn" id="videoBtn">SAVE <i class="fa fa-spin fa-spinner" id="videoSpin" style="display:none;"></i></button>
                                                    <a href="{{ route('admin.partners.index') }}"><button class="mt-3 btn btn-danger  p-2 form-btn" id=""><a class="text-white" href="{{ route('admin.partners.index') }}">Cancel</a></button></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                        </form>
                    </div>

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
                // heading: {
                //     required: true
                // },
                // subheading: {
                //     required: true
                // },

                image: { // Add validation rules for image
                    required: !defaultThumbnail, // Make it required
                }

            },
            messages: {
                // heading: {
                //     required: "Please enter heading",

                // },
                // subheading: {
                //     required: "Please enter subheading",

                // },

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