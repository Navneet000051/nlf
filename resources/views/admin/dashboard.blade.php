@extends('admin.layout.master')
@section('content')
<!-- ============================================================== -->
<!-- Start right Content here -->
<!-- ============================================================== -->

    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Dashboard</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Nainital Literature Festival</a></li>
                                <li class="breadcrumb-item active">Dashboard</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->
         <div class="row">

                <div class="col-md-4">
                    <a href="{{ route('admin.aboutus.create') }}">
                        <div class="card hvr-underline-from-left d-block">
                            <div class="card-body">
                                <div class="d-flex">
                                    <div class="flex-1 overflow-hidden">
                                        <p class="text-truncate font-size-14 mb-2">About Data</p>
                                        <h4 class="mb-0">{{ $AboutCount }}</h4>
                                    </div>
                                    <div class="text-danger ms-auto">
                                        <i class="ri-image-fill text-danger font-size-24"></i>

                                    </div>
                                </div>
                            </div>
                            <div class="card-body border-top py-3">
                                <div class="text-truncate">
                                   <span class="text-muted ms-2">Total active about data</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('admin.dashboard') }}">
                        <div class="card hvr-underline-from-left d-block">
                            <div class="card-body">
                                <div class="d-flex">
                                    <div class="flex-1 overflow-hidden">
                                        <p class="text-truncate font-size-14 mb-2">Speakers Data</p>
                                        <h4 class="mb-0">{{ $SpeakerCount }}</h4>
                                    </div>
                                    <div class="text-primary ms-auto">
                                        <i class="fa fa-users font-size-24"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body border-top py-3">
                                <div class="text-truncate">
                                    <span class="text-muted ms-2">Total active speaker data</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('admin.dashboard') }}">
                        <div class="card hvr-underline-from-left d-block">
                            <div class="card-body">
                                <div class="d-flex">
                                    <div class="flex-1 overflow-hidden">
                                        <p class="text-truncate font-size-14 mb-2">All Contact</p>
                                        <h4 class="mb-0">{{ $ContactCount }}</h4>
                                    </div>
                                    <div class="text-primary ms-auto">
                                       <i class="ri-newspaper-line text-warning font-size-24"></i>

                                    </div>
                                </div>
                            </div>
                            <div class="card-body border-top py-3">
                                <div class="text-truncate">
                                    <span class="text-muted ms-2">Total active contact data</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

            </div>
            <!-- end row -->
        </div>
    </div>
    <!-- End Page-content -->


@endsection
