@extends('website.websitelayout.master')
@section('content')
<section class="mentor_bg_clr py-5">
    <div class="container pt-md-4">
        <div class="tab-container nlf_media_tab_content">
            <!-- Tab Buttons -->
            <div class="tab-buttons">
                <button class="tab-button active" data-tab="tab1">Gallery</button>
                <button class="tab-button" data-tab="tab2">Videos</button>
            </div>
            <!-- Images Contents -->
            <div id="tab1" class="tab-content active">
                <div class="container">
                    <div class="row popup-gallery">
                        @forelse($galleries as $gallery)
                        <div class="col-6 col-md-4 col-lg-3 py-2">
                            <a class="hover_affect_nlf position-relative" href="{{asset('storage/'.$gallery->image)}}" title="Image 1">
                                <img src="{{asset('storage/'.$gallery->image)}}" alt="Thumbnail 1">
                                <span class="singicon_btn_nlf">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="bi bi-plus-circle-fill" viewBox="0 0 16 16">
                                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M8.5 4.5a.5.5 0 0 0-1 0v3h-3a.5.5 0 0 0 0 1h3v3a.5.5 0 0 0 1 0v-3h3a.5.5 0 0 0 0-1h-3z" />
                                    </svg>
                                </span>
                            </a>
                        </div>
                        @empty
                       <h4>No data found</h4>
                        @endforelse
                      

                    </div>
                </div>
            </div>
            <!-- video content  -->
            <div id="tab2" class="tab-content">
                <div class="container">
                    <div class="video-gallery row">
                        @forelse($videos as $video)
                        <div class="col-6 col-md-4 col-lg-3 py-2">
                            <a class="hover_affect_nlf position-relative" data-video="{{$video->link}}" title="Video 1">
                                <img src="{{asset('storage/'.$video->image)}}" alt="Video 1">
                                <span class="singicon_btn_nlf">

                                    <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="bi bi-play-circle-fill" viewBox="0 0 16 16">
                                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M6.79 5.093A.5.5 0 0 0 6 5.5v5a.5.5 0 0 0 .79.407l3.5-2.5a.5.5 0 0 0 0-.814z" />
                                    </svg>
                                </span>
                            </a>
                        </div>
                        @empty
                       <h4>No data found</h4>
                        @endforelse
                        

                    </div>
                </div>
            </div>
        </div>


        
    </div>
</section>

@endsection
@section('externaljs')
<script>
    // JavaScript for Tab Functionality
    document.addEventListener("DOMContentLoaded", function() {
        const tabButtons = document.querySelectorAll(".tab-button");
        const tabContents = document.querySelectorAll(".tab-content");

        tabButtons.forEach(button => {
            button.addEventListener("click", function() {
                const tabId = this.getAttribute("data-tab");

                // Remove active class from all buttons and contents
                tabButtons.forEach(btn => btn.classList.remove("active"));
                tabContents.forEach(content => content.classList.remove("active"));

                // Add active class to the clicked button and corresponding tab
                this.classList.add("active");
                document.getElementById(tabId).classList.add("active");
            });
        });
    });
</script>

@endsection