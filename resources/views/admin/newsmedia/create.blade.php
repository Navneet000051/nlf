@extends('admin.layout.master')
@section('content')
<div class="page-content">
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    @if(!empty($editnewsmedia))
                    <h4 class="mb-sm-0">Edit News Media Data</h4>
                    <a href="{{route('admin.newsmedia.create')}}">
                        <button class="btn btn-primary">Add News Media Data</button>
                    </a>
                    @else
                    <h4 class="mb-sm-0">News Media Data</h4>
                    @endif
                </div>

            </div>
        </div>

        <!-- end page title -->
        <div class="row mt-2">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <form method="post" id="addForm" action="{{ route('admin.newsmedia.store') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                            <input type="hidden" class="form-control" name="id"
                            value="{{ old('id', !empty($editnewsmedia) ? $editnewsmedia->id : '') }}">

                                <div class="col-sm-12 col-md-6">
                                    <div class="form-group">
                                        <label class="control-label font-weight-600">Media Type
                                            <span class="text-danger fw-bold">*</span></label>

                                        <select class="form-control select2" name="mediatype" onchange="toggleFields(this.value)"
                                            id="mediatype">
                                            @if (empty($editnewsmedia))
                                            <option disabled value="" selected>Choose
                                                Media Type</option>
                                            @endif
                                            <option value="1"
                                                {{ !empty($editnewsmedia) && $editnewsmedia->mediatype == '1' ? 'selected' : '' }}>
                                                Gallery </option>
                                            <option value="2"
                                                {{ !empty($editnewsmedia) && $editnewsmedia->mediatype == '2' ? 'selected' : '' }}>
                                                Video </option>
                                            <option value="3"
                                                {{ !empty($editnewsmedia) && $editnewsmedia->mediatype == '3' ? 'selected' : '' }}>
                                                News </option>
                                        </select>
                                        @error('mediatype')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-sm-12 col-md-6">
                                    <div class="form-group">
                                        <label class="control-label font-weight-600">Edition
                                            Type <span class="text-danger fw-bold">*</span></label>

                                        <select class="form-control select2" name="days"
                                            id="days">
                                            @if (empty($editnewsmedia))
                                            <option disabled value="" selected>Choose
                                                Days</option>
                                            @endif
                                            <option value="1"
                                                {{ !empty($editnewsmedia) && $editnewsmedia->days == '1' ? 'selected' : '' }}>
                                                Day1</option>
                                            <option value="2"
                                                {{ !empty($editnewsmedia) && $editnewsmedia->days == '2' ? 'selected' : '' }}>
                                                Day2 </option>
                                            <option value="3"
                                                {{ !empty($editnewsmedia) && $editnewsmedia->days == '3' ? 'selected' : '' }}>
                                                Day3 </option>
                                        </select>
                                        @error('days')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="row">
                                        <div class="col-sm-12 mt-1">
                                            <div class="form-group">
                                                <label class="control-label font-weight-600">Image <span
                                                        class="text-danger fw-bold"> *</span></label>
                                                <input type="file" class="form-control dropify"
                                                    name="image"
                                                    data-default-file="{{ !empty($editnewsmedia) ? asset('storage/' . $editnewsmedia->image) : '' }}">
                                                @error('image')
                                                <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-12 mt-3">
                                    <div class="row">
                                        <div class="col-sm-12 col-md-6">
                                            <div class="form-group">
                                                <label class="control-label font-weight-600">Link <span
                                                        class="text-danger fw-bold">*</span></label>
                                                <input type="url" class="form-control" name="link" id="link"
                                                    value="{{ old('link', !empty($editnewsmedia) ? $editnewsmedia->link : '') }}" />
                                                @error('link')
                                                <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-6">
                                            <div class="form-group">
                                                <label class="control-label font-weight-600">Title <span
                                                        class="text-danger fw-bold">*</span></label>
                                                <input type="text" class="form-control" name="title" id="title"
                                                    value="{{ old('title', !empty($editnewsmedia) ? $editnewsmedia->title : '') }}" />
                                                @error('title')
                                                <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="form-group">
                                                <label class="control-label font-weight-600">Date <span
                                                        class="text-danger fw-bold">*</span></label>
                                                <input type="date" class="form-control" name="date" id="date"
                                                    value="{{ old('date', !empty($editnewsmedia) ? $editnewsmedia->date : '') }}" />
                                                @error('date')
                                                <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="col-sm-12 mt-2">
                                    <div class="form-group">
                                        <label class="control-label font-weight-600">Heading <span
                                                class="text-danger fw-bold">*</span></label>
                                        <input type="text" class="form-control" name="heading" id="heading"
                                            value="{{ old('heading', !empty($editnewsmedia) ? $editnewsmedia->heading : '') }}" />
                                        @error('heading')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-sm-12 mt-3">
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <label class="control-label font-weight-600">Description <span
                                                        class="text-danger fw-bold">*</span></label>
                                                <textarea class="form-control summernote" name="description" id="description">{{ old('description', !empty($editnewsmedia) ? $editnewsmedia->description : '') }}</textarea>
                                                @error('description')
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
                                            <a href="{{ route('admin.newsmedia.index') }}"><button class="mt-3 btn btn-danger  p-2 form-btn" id=""><a class="text-white" href="{{ route('admin.newsmedia.index') }}">Cancel</a></button></a>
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
        document.addEventListener("DOMContentLoaded", function() {
            // Select form groups for toggling
            const imageField = document.querySelector("[name='image']").closest(".form-group");
            const titleField = document.getElementById("title").closest(".form-group");
            const headingField = document.getElementById("heading").closest(".form-group");
            const dateField = document.getElementById("date").closest(".form-group");
            const linkField = document.getElementById("link").closest(".form-group");
            const descriptionField = document.getElementById("description").closest(".form-group");

            // Dropdown element
            const mediaTypeSelect = document.getElementById("mediatype");

            // Function to hide all fields
            function hideAllFields() {
                [imageField, titleField, headingField, dateField, linkField, descriptionField].forEach(field => {
                    field.style.display = "none";
                });
            }

            // Function to toggle fields based on the selected value
            window.toggleFields = function(selectedValue) {
                hideAllFields(); // Hide all fields initially

                if (selectedValue === "1") { // Gallery
                    imageField.style.display = "block";
                } else if (selectedValue === "2") { // Video
                    imageField.style.display = "block";
                    titleField.style.display = "block";
                    linkField.style.display = "block";
                } else if (selectedValue === "3") { // News
                    headingField.style.display = "block";
                    dateField.style.display = "block";
                    linkField.style.display = "block";
                    descriptionField.style.display = "block";
                }
            };

            // Initialize: Check if a value is pre-selected for edit mode
            const selectedValue = mediaTypeSelect.value;

            if (selectedValue) {
                // Edit mode: Call toggleFields with the pre-selected value
                toggleFields(selectedValue);
            } else {
                // Add mode: Hide all fields on page load
                hideAllFields();
            }

            // Attach event listener to the dropdown for changes
            mediaTypeSelect.addEventListener("change", function() {
                toggleFields(this.value);
            });
        });
    </script>
    <script>
        //Form VAlidation JS **************************************************************************************************

        $(document).ready(function() {
            $('.dropify').dropify();
            // Check if default file is set for thumbnail input
            var defaultThumbnail = $('.dropify').data('default-file');
            $('#addForm').validate({
                ignore: ':hidden:not(.force-validate)', // Ignore hidden fields unless they have the 'force-validate' class
                rules: {
                    date: {
                        required: function() {
                            return $('#date').closest('.form-group').css('display') !== 'none';
                        }
                    },
                    days: {
                        required: true
                    },
                    mediatype: {
                        required: true
                    },

                    image: { // Add validation rules for image
                        required: !defaultThumbnail, // Make it required
                    },
                    title: {
                        required: function() {
                            return $('#title').closest('.form-group').css('display') !== 'none';
                        }
                    },
                    // link: {
                    //     required: function() {
                    //         return $('#link').closest('.form-group').css('display') !== 'none';
                    //     },
                    //     url: true
                    // },
                    heading: {
                        required: function() {
                            return $('#heading').closest('.form-group').css('display') !== 'none';
                        }
                    },
                    description: {
                        required: function() {
                            return $('#description').closest('.form-group').css('display') !== 'none';
                        }
                    }
                },
                messages: {
                    date: {
                        required: "Please enter a date"
                    },
                    days: {
                        required: "Please choose days"
                    },
                    mediatype: {
                        required: "Please choose a media type"
                    },
                    image: {
                        required: "Please choose an image"
                    },
                    title: {
                        required: "Please enter a title"
                    },
                    // link: {
                    //     required: "Please enter a link",
                    //     url: "Please enter a valid URL"
                    // },
                    heading: {
                        required: "Please enter a heading"
                    },
                    description: {
                        required: "Please enter a description"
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