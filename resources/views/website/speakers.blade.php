@extends('website.websitelayout.master')
@section('content')
@section('content')
<section class="mentor_bg_clr py-5">
    <div class="container pt-md-4">

        <!-- ===== Tabs Wrapper ===== -->
        <div class="tab-container nlf_media_tab_content team-sperkers-section-area mentor_bg_clr sp1">

            <!-- ===== Tab Buttons ===== -->
            <div class="tab-buttons mb-4">
                <button class="tab-button active" data-tab="edition1">
                    First Edition
                </button>
                <button class="tab-button" data-tab="edition2">
                    Second Edition
                </button>
            </div>

            <!-- ===== First Edition Speakers ===== -->
            <div id="edition1" class="tab-content active">
                <div class="row">
                    @forelse($speakers[1] ?? [] as $speaker)
                        <div class="col-lg-3 col-md-6 py-2">
                            <a href="{{ route('speakers-details',['speakerid'=>$speaker->id]) }}">
                               <div class="our-team-boxarea border_speakers">
						<div class="team-widget-area">
							<div class="img1">
								<img src="{{asset('storage/'.$speaker->image)}}" alt="" class="team-img4 speakers_image_nlf" />
							</div>
						</div>
						<div class="content-area pt-3" style="background: #1a1a1a6e;">
							<span class="text-white ">{{$speaker->name}}</span>
							<p class="pt-1 text-white py-3">{{$speaker->designation}}</p>
						</div>
					</div>
                            </a>
                        </div>
                    @empty
                        <h4 class="text-center text-white">No Speakers Found</h4>
                    @endforelse
                </div>
            </div>

            <!-- ===== Second Edition Speakers ===== -->
            <div id="edition2" class="tab-content">
                <div class="row">
                    @forelse($speakers[2] ?? [] as $speaker)
                        <div class="col-lg-3 col-md-6 py-2">
                            <a href="{{ route('speakers-details',['speakerid'=>$speaker->id]) }}">
                               <div class="our-team-boxarea border_speakers">
						<div class="team-widget-area">
							<div class="img1">
								<img src="{{asset('storage/'.$speaker->image)}}" alt="" class="team-img4 speakers_image_nlf" />
							</div>
						</div>
						<div class="content-area pt-3" style="background: #1a1a1a6e;">
							<span class="text-white ">{{$speaker->name}}</span>
							<p class="pt-1 text-white py-3">{{$speaker->designation}}</p>
						</div>
					</div>
                            </a>
                        </div>
                    @empty
                        <h4 class="text-center text-white">No Speakers Found</h4>
                    @endforelse
                </div>
            </div>

        </div>
        <!-- ===== Tabs Wrapper End ===== -->

    </div>
</section>
@endsection

@section('externaljs')
<script>
document.addEventListener("DOMContentLoaded", function () {
    const tabButtons = document.querySelectorAll(".tab-button");
    const tabContents = document.querySelectorAll(".tab-content");

    tabButtons.forEach(button => {
        button.addEventListener("click", function () {
            const tabId = this.getAttribute("data-tab");

            tabButtons.forEach(btn => btn.classList.remove("active"));
            tabContents.forEach(content => content.classList.remove("active"));

            this.classList.add("active");
            document.getElementById(tabId).classList.add("active");
        });
    });
});
</script>
@endsection
