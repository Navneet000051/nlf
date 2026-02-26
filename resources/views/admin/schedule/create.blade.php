@extends('admin.layout.master')
@section('content')
<div class="page-content">
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    @if(!empty($editschedule))
                    <h4 class="mb-sm-0">Edit Schedule Data</h4>
                    <a href="{{route('admin.schedule.create')}}">
                        <button class="btn btn-primary">Add Schedule Data</button>
                    </a>
                    @else
                    <h4 class="mb-sm-0">Schedule Data</h4>
                    @endif
                </div>

            </div>
        </div>

        <!-- end page title -->
        <div class="row mt-2">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <form method="post" id="addForm" action="{{ route('admin.schedule.store') }}" enctype="multipart/form-data">
                            @csrf


                            <div class="row">
                                <div class="col-sm-12 mt-1">
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <input type="hidden" class="form-control" name="id" value="{{ old('id', !empty($editschedule) ? $editschedule->id : '') }}">
                                            <div class="form-group">
                                                <label class="control-label font-weight-600">Schedule Date <span class="text-danger fw-bold">*</span></label>
                                                <input type="date" class="form-control" name="date" value="{{ old('date', !empty($editschedule) ? $editschedule->date : '') }}">
                                                @error('date')
                                                <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            <div class="form-group">
                                                <label class="control-label font-weight-600">Schedule Time <span class="text-danger fw-bold">*</span></label>
                                                <input type="time" class="form-control" name="time"
                                                    value="{{ old('time', !empty($editschedule) ? \Carbon\Carbon::createFromFormat('h:i A', $editschedule->time)->format('H:i') : '') }}" required>

                                                @error('time')
                                                <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            <div class="form-group">
                                                <label class="control-label font-weight-600">Choose Speaker <span class="text-danger fw-bold">*</span></label>
                                                <select class="form-control select2 select2-multiple" multiple="multiple" name="speakerid[]" id="speakerid">
                                                    @if(empty($editschedule))
                                                    <option disabled value="">Choose Speaker</option>
                                                    @endif
                                                    @foreach($speakers as $speaker)
                                                    <option value="{{ $speaker->id }}" @if(in_array($speaker->id, explode(',', $editschedule->speakerid ?? ''))) selected @endif >
                                                        {{ $speaker->name }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 mt-3">
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <label class="control-label font-weight-600">Topics <span class="text-danger fw-bold">*</span></label>
                                                <input class="form-control" name="topics" id="topics" value="{{ old('topics', !empty($editschedule) ? $editschedule->topics : '') }}" />
                                                @error('topics')
                                                <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-sm-12 mt-2">
                                            <div class="form-group">
                                                <label class="control-label font-weight-600">Venue <span class="text-danger fw-bold">*</span></label>
                                               
                                                <select class="form-control select2" name="venue" id="venue">
                                                    @if(empty($editschedule))
                                                    <option disabled value="" selected>Choose Venue</option>
                                                    @endif
                                                     <option value="venue1" {{ (!empty($editschedule) && $editschedule->venue == 'venue1') ? 'selected' : '' }}> Sant Gadge Auditorium </option>
                                                     <option value="venue2" {{ (!empty($editschedule) && $editschedule->venue == 'venue2') ? 'selected' : '' }}> Gomti Lawn </option>
                                                     <option value="venue3" {{ (!empty($editschedule) && $editschedule->venue == 'venue3') ? 'selected' : '' }}>  Open Mic Stage </option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 mt-3">
                                    <div class="row">
                                        <div class="col-sm-12 mt-1">
                                            <div class="form-group">
                                                <label class="control-label font-weight-600">Image <span
                                                        class="text-danger fw-bold"> *</span></label>
                                                <input type="file" class="form-control dropify"
                                                    name="image"
                                                    data-default-file="{{ !empty($editschedule) ? asset('storage/' . $editschedule->image) : '' }}">
                                                @error('image')
                                                <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-12 mt-3">
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <label class="control-label font-weight-600">Description <span class="text-danger fw-bold">*</span></label>
                                                <textarea class="form-control summernote" name="description" id="description">{{ old('description', !empty($editschedule) ? $editschedule->description : '') }}</textarea>
                                                @error('description')
                                                <span class="text-danger">{{ $message }}</span>
                                                @enderror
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
                                            <a href="{{ route('admin.schedule.index') }}"><button class="mt-3 btn btn-danger  p-2 form-btn" id=""><a class="text-white" href="{{ route('admin.schedule.index') }}">Cancel</a></button></a>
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
                date: {
                    required: true
                },
                time: {
                    required: true
                }, 
                speakerid: {
                    required: true
                },
                image: { // Add validation rules for image
                    required: !defaultThumbnail, // Make it required
                }

            },
            messages: {
               date: {
                    required: "Please enter date",

                },
                time: {
                    required: "Please enter time",

                },
                speakerid: {
                    required: "Please choose speaker",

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