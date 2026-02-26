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
                    <a href="{{route('admin.speakerdata.index')}}">
                        <button class="btn btn-primary">Add Speaker Data</button>
                    </a>
                    @else
                    <h4 class="mb-sm-0">Speaker Data</h4>
                    @endif
                </div>

            </div>
        </div>


        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                <div class="card-header">
                            <a href="{{ route('admin.speakerdata.create') }}" class="btn btn-primary float-end">Add New</a>
                        </div>
                    <div class="card-body">
                    <div class="loader-container">
                                <div class="loader"></div>
                            </div>
                            <div class="table-responsive">
                                {{ $dataTable->table(['class' => 'table table-bordered dt-responsive nowrap', 'style' => 'width: 100%;']) }}
                            </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- end row -->
    </div> <!-- container-fluid -->
</div>
<!-- Delete Client Modal -->

<div class="col-sm-6 col-md-4 col-xl-3">

    <div class="modal fade bs-example-modal-center" id="delete_modal" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-body text-center m-2">
                    <div class="form-header ">
                        <h3>Delete Data</h3>
                        <p>Are you sure want to delete?</p>
                    </div>
                    <div class="modal-btn delete-action">
                        <form action="{{route('admin.DeleteData')}}" method="post" enctype="multipart/form-data">
                            @csrf
                            @method('DELETE')
                            <div class="row">

                                <div class="col-6">
                                    <input type="hidden" name="Id" id="delId" />
                                    <input type="hidden" name="column" id="delColumn" />
                                    <input type="hidden" name="table" id="delTable" />
                                    <input type="submit" value="Delete" class="btn btn-outline-success btn-rounded waves-effect waves-light w-100 fw-bolder">
                                </div>
                                <div class="col-6">
                                    <a href="javascript:void(0);" class="btn btn-outline-danger btn-rounded waves-effect waves-light w-100 fw-bolder" data-bs-dismiss="modal">Cancel</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div><!-- /.modal-content -->
    </div>
</div>
<!-- /.modal -->



@endsection
@section('externaljs')

        {{ $dataTable->scripts() }}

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