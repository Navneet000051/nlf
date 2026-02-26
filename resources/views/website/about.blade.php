@extends('website.websitelayout.master')
@section('content')
<style>
	.about-paragraphh span ,.about-paragraphh p ,.about-paragraphh h1 ,.about-paragraphh h2 ,.about-paragraphh h3 ,.about-paragraphh h4 ,.about-paragraphh h5 ,.about-paragraphh h6{
		text-align: justify;color:#fff !important;font-size: 19px !important;font-family: 'Lora', sans-serif !important;
	}
	.padding_right_5 span ,.padding_right_5 p ,.padding_right_5 h1 ,.padding_right_5 h2 ,.padding_right_5 h3 ,.padding_right_5 h4 ,.padding_right_5 h5 ,.padding_right_5 h6{
    font-size: 19px !important;
    text-align: justify ! important;
    color: #000 !important;
	font-family: 'Lora', sans-serif !important;
}
</style><!--=====Festival Mentor Start =======-->
<div class="hero10-section-area mentor_bg_clr pt-5 pb-2">
	<div class="container">

		<div class="one">
			<h1>Festival Mentor</h1>
			<div class="heading_line12 filter_white"></div>
		</div>
		@forelse($festivalMentors as $mentor)
		<div class="row py-3">
			<div class="col-lg-4">

				<div class="team7-section-area pt-3">
					<div class="team-slider-area7">
						<div class="team-widget-boxarea">
							<div class="img1 image-anime mentor_img">
								<img src="{{asset('storage/'.$mentor->image)}}" alt="">
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-lg-8 py-lg-2 py-3" data-aos="fade-left" data-aos-duration="900">

				<div class="hero6-header padding_left_space">
					<p>
						{{$mentor->name}}
					</p>
				</div>
				<div class="about-paragraphh" style="">
				<p class="text-white about-paragraph pt-2 padding_left_space" style="text-align: justify;">
				{!! $mentor->description !!}
				</p>
				</div>
				
			</div>
		</div>
		@empty
		@endforelse
	</div>
</div>
<!--===== end =======-->

<!-- Festival Founder -->
<div class="about10-section-area sp1 sn_bg_wht pt-5 pb-2">
	<div class="container">
		<div class="one">
			<h1 class="text-dark">Festival Founder</h1>
			<div class="heading_line12"></div>
		</div>

		@forelse($festivalFounders as $founder)
		<div class="row py-3 justify-content-evenly">
			<div class="col-lg-8 py-3 order-lg-1 order-2" data-aos="fade-in" data-aos-duration="900">
				<div class="hero6-header">
					<h3 class="text-dark">
						{{$founder->name}}
					</h3>
				</div>
				<div class="about-header mt-2 padding_right_5">
    <p class="description" id="description-{{ $loop->index }}">
        {{ Str::limit(strip_tags($founder->description), 1000) }}
    </p>
    <button 
        class="toggle-btn btn btn-link text-danger p-0" 
        data-full-text="{!! htmlentities($founder->description) !!}" 
        data-truncated-text="{{ Str::limit(strip_tags($founder->description), 1000) }}" 
        data-target="description-{{ $loop->index }}">
        Show More
    </button>
</div>

			</div>

			<div class="col-lg-4 py-3 order-lg-2 order-1">

				<div class="team7-section-area pt-3">
					<div class="team-slider-area7">
						<div class="team-widget-boxarea">
							<div class="img1 image-anime">
								<img src="{{asset('storage/'.$founder->image)}}" alt="">
							</div>
						</div>
					</div>
				</div>
			</div>

		</div>
		@empty
		@endforelse

	</div>
</div>
<!-- end  -->

<!--===== Festival Advisors STARTS =======-->
<div class="adviser_bg attent10-section-area sp3 pt-5 pb-2">
	<div class="container">
		<div class="one">
			<h1 class="text">Festival Advisors </h1>
			<div class="heading_line12 filter_white"></div>
		</div>
		<div class="row">
			@forelse($festivalAdvisors as $advisor)

			<div class="col-lg-4 col-12 py-3">
				<div class="team7-section-area">
					<div class="team-slider-area7 p-2">
						<div class="team-widget-boxarea">
							<div class="img1 image-anime">
								<img src="{{asset('storage/'.$advisor->image)}}" alt="">
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-lg-8 col-12 py-3">
				<div class="hero6-header">
					<h3 class="pb-2">
						{{$advisor->name}}
					</h3>
				</div>
				<div class="about-paragraphh">
					<!-- <p class="text-white advisore-paragraph aos-init aos-animate" style="text-align: justify;">{!! $advisor->description !!}</p> -->
					<p class="text-white advisore-paragraph aos-init aos-animate description" id="advisor-description-{{ $loop->index }}">
						{{ Str::limit(strip_tags($advisor->description), 600) }}
					</p>
					<button
						class="toggle-btn btn btn-link text-danger p-0"
						data-full-text="{!! htmlentities($advisor->description) !!}"
						data-truncated-text="{{ Str::limit(strip_tags($advisor->description), 600) }}"
						data-target="advisor-description-{{ $loop->index }}">
						Show More
					</button>

				</div>

			</div>

			@empty
			@endforelse
		</div>

	</div>
</div>
<!--===== ENDS =======-->


<!-- Festival Committee -->
<div class="about10-section-area sp1 sn_bg_wht pt-5 pb-2" data-aos="fade-in" data-aos-duration="900">
	<div class="container">
		<div class="one">
			<h1 class="text-dark">Festival Committee</h1>
			<div class="heading_line12"></div>
		</div>
		@forelse($festivalCommittees as $committee)
		<div class="row py-3 justify-content-evenly">
			<div class="col-lg-4 py-3 ">

				<div class="team7-section-area">
					<div class="team-slider-area7">
						<div class="team-widget-boxarea">
							<div class="img1 image-anime">
								<img src="{{asset('storage/'.$committee->image)}}" alt="">
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-lg-8 py-3 ">
				<div class="hero6-header padding_left_space">
					<h3 class="text-dark">
						{{$committee->name}}
					</h3>
					<i class="conventor_text">{{$committee->title}}</i>
				</div>
				<!-- <div class="about-header mt-2 padding_right_5 padding_left_space">

					<p>
						Aloke Shah is a well-known figure in Nainital, actively engaged in various social and cultural activities. Born and raised in a century-old house in Nainital, Aloke has strong roots in the community. He pursued his education at St Joseph's College and later moved to Lucknow and Allahabad for further studies, graduating with an MSc in Physics in 1971. During his student life, he developed a passion for sports, literature, and leadership, which he continues to pursue. After a brief stint as a reporter, Aloke joined the State Bank of India and had a successful career spanning several decades. In 2003, he returned to Nainital to manage the family business and formed a progressive management team with his son and daughter-in-law. As Chairman of Kurmanchal Nagar Sahkari Bank Ltd. for two terms until 2016, he effectively led the bank and contributed to its growth. Currently, he is dedicated to philanthropic activities, serving as Chairman of several charitable trusts, including his old school's Ex Students Trust, and promoting education among the underprivileged as a member of the Management Committee of CRST Inter College.
					</p>
				</div> -->
				<div class="about-header mt-2 padding_right_5 padding_left_space">
					<p class="description" id="founder-description-{{ $loop->index }}">
						{{ Str::limit(strip_tags($committee->description), 500) }}
					</p>
					<button
						class="toggle-btn btn btn-link text-danger p-0"
						data-full-text="{!! htmlentities($committee->description) !!}"
						data-truncated-text="{{ Str::limit(strip_tags($committee->description), 500) }}"
						data-target="founder-description-{{ $loop->index }}">
						Show More
					</button>
				</div>
			</div>
		</div>
		@empty
		@endforelse
	</div>
</div>
<hr class="m-0">

@endsection
@section('externaljs')
<script>
    document.querySelectorAll('.toggle-btn').forEach(button => {
    button.addEventListener('click', function() {
        const targetId = this.dataset.target;
        const descriptionElement = document.getElementById(targetId);
        const isTruncated = this.textContent.trim() === 'Show More';

        if (isTruncated) {
            // Show full text
            descriptionElement.innerHTML = this.dataset.fullText;
            this.textContent = 'Show Less';
        } else {
            // Show truncated text
            descriptionElement.textContent = this.dataset.truncatedText; // Use textContent for truncated
            this.textContent = 'Show More';
        }
    });
});

</script>
@endsection