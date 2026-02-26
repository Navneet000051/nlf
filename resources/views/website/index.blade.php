@extends('website.websitelayout.master')
@section('content')
<style>
	.parsley-required,
	.parsley-type {
		color: #fff;
	}
</style>
<!--===== HERO AREA STARTS =======-->
<!-- <div class="hero1-section-area">
	<div class="container">
		<div class="row">
			<div class="col-lg-6">
				<div class="hero1-header heading1">

					<h1 class="text-anime-style-3">
						Nainital Literature Festival
					</h1>
					<div class="space16"></div>
					<p data-aos="fade-left" data-aos-duration="900">
						Lorem ipsum dolor sit amet consectetur adipisicing elit. Velit quae rem tenetur corporis ipsa blanditiis! Facere tempore eos porro molestiae?
					</p>
					<div class="space32"></div>

				</div>
			</div>

		</div>
	</div>
</div> -->

<div class="container-fluid px-0">
	<div class="banner_nlf_top_spaces">
		<img src="{{asset('assets/webassets/img/bg/NLF_new_banner.png')}}" class="w-100" alt="">
	</div>
</div>
<!--===== HERO AREA ENDS =======-->

<!--===== ABOUT AREA STARTS =======-->
<div class="about1-section-area sp1 sn_bg_wht py-5">
	<div class="container">
		<style>
			@media only screen and (max-width: 800px) {
				.video_class_width {
					width: 80% !important;
				}
			}

			@media only screen and (max-width: 600px) {

				.mentor_message h3 {
					padding: 10px 10px 0px;
				}
			}
		</style>
		<div class="row ">
			<div class="col-lg-6">
				<div class="vpop" data-type="vimeo" data-id="" data-autoplay='true'>
					<div class="about-imges text-center">
						<video class="video_class_width" width="100%" height="100%" poster="{{asset('assets/webassets/img/festivalm-mentor.webp')}}" controls>
							<source src="{{asset('assets/webassets/img/mentor-message.mp4')}}" type="video/mp4">
							<source src="{{asset('assets/webassets/img/mentor-message.mp4')}}" type="video/mp4">
							Your browser does not support the video tag.
						</video>
						<div class="mentor_message">
							<h3>Festival Mentor’s Message </h3>
						</div>
					</div>
				</div>



				<div class="about-imges">
					<div class="row">
						<div class="col-lg-6 col-md-6 d-md-block d-none">

							<div class="img1 reveal image-anime">
								<img src="{{asset('assets/webassets/img/1.webp')}}" alt="" />
							</div>
						</div>
						<div class="col-lg-6 col-md-6 d-md-block d-none">

							<div class="img1 reveal image-anime">
								<img src="{{asset('assets/webassets/img/3.webp')}}" alt="" />
							</div>
						</div>
					</div>

				</div>
			</div>
			<div class="col-lg-6">
				<div class="about-header-area heading2">

					<p data-aos="fade-left" data-aos-duration="900">
						The Nainital Literature Festival (NLF) is a carefully crafted bespoke festival. It aspires to be a distinguished platform that intertwines the rich cultural heritage of Nainital, Kumaun and the Himalayan region with National and global perspectives in literature, music and performing arts. It envisions fostering a celebration of diverse storytelling traditions, where local and global narratives converge, creating a space for interactive cross-cultural exchanges.
					</p>
					<br>
					<p data-aos="fade-left" data-aos-duration="900">
						Through intimate conversations, performances, and workshops, NLF will explore the intersections of culture, identity, and creativity, offering a unique platform for local and global voices to converge.
					</p>
					<br>
					<p data-aos="fade-left" data-aos-duration="900">
						Set in the picturesque Himalayan town of Nainital, the festival envisages to revive regional traditions while embracing global influences, offering a stage for both timeless and contemporary expressions in literature, music and art in various form.
					</p>
					<div class="space32"></div>
					<!-- <div class="about-auhtor-box" data-aos="fade-left" data-aos-duration="1000">
						<div class="icons">
							<img src="{{asset('assets/webassets/img/icons/about-icon1.svg')}}" alt="" />
						</div>
						<div class="text">
							<a href="#">Lorem ipsum dolor sit amet.</a>
							<div class="space12"></div>
							<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Sit, veniam aliquam. Fugit porro mollitia molestiae?</p>
						</div>
					</div>
					<div class="space32"></div> -->
					<div class="btn-area1 rounded-pill" data-aos="fade-left" data-aos-duration="1200">
						<a href="{{route('about')}}" class="vl-btn1">About Us</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<!--===== ABOUT AREA ENDS =======-->

<!--===== Tagline Starts =======-->
<div class="team2-section-area sp1 py-5">
	<div class="container">
		<div class="row">
			<div class="col-lg-12 m-auto">
				<div class="one pb-4">
					<h1 class="">The Festival Tagline</h1>
					<div class="heading_line12 filter_white"></div>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-12">
				<p class="text-white about-paragraph padding_left_space px-0 text-justify">
					The festival tagline, Sailing With Stories, embodies the dynamic fusion of nature's five elements and the five senses,
					The word Sailing represents the dynamic movement, signifying progress, evolution and continuity. It embodies the festival's spirit of navigating through the vast ocean of stories and ideas, growing and learning through the sharing of perspectives and coming together as a community to explore and celebrate stories.
					‘Stories’ encompasses the diverse dimensions of the festival, including the festival itself, the various programming elements such as author talks and workshops, the conversations and exchanges between speakers, artists, readers and audiences. They are also the sensory experiences of food, music, books, and art. Most importantly, they represents the people - the audience, speakers, and artists - each bringing their unique perspectives to Nainital Literature Festival.
					Just as a sailboat navigates unknown waters, ‘Literature’ guides us through the uncharted territories of the mind and heart. The sailboat and book emblem symbolizes a journey through words, merging the expansive possibilities of literature with the boundless experience of sailing with stories.
				</p>
			</div>
		</div>
	</div>
</div>
<!--===== Tagline Ends =======-->

<!--===== festivel messages STARTS =======-->
<div class="team1-section-area sp1 sn_bg_wht pb-2 pt-5">
	<div class="container" data-aos="fade-up" data-aos-duration="1000">
		<div class="one">
			<h1 class="text-dark">Second</h1>
			<div class="heading_line12"></div>
		</div>

		<div class="team-slider-area owl-carousel mt-5">

			<div class="video-gallery team-widget-boxarea">
				<a class="hover_affect_nlf position-relative border-0" data-video="https://www.youtube.com/embed/dEKxmYgS-lQ?si=mY0W4ixYiw3Dsuic">
					<img class="festivel_mms_nlf" src="{{asset('assets/webassets/img/team/vikas-swarup.webp')}}" alt="Video 1">
					<span class="singicon_btn_nlf">
						<svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="nlf_svg bi bi-play-circle-fill" viewBox="0 0 16 16">
							<path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M6.79 5.093A.5.5 0 0 0 6 5.5v5a.5.5 0 0 0 .79.407l3.5-2.5a.5.5 0 0 0 0-.814z" />
						</svg>
					</span>
				</a>
			</div>

			<div class="video-gallery team-widget-boxarea">
				<a class="hover_affect_nlf position-relative border-0" data-video="https://www.youtube.com/embed/lxg1AUYiCWs?si=x8FT3ilsSTiU8rkv">
					<img class="festivel_mms_nlf" src="{{asset('assets/webassets/img/team/anshu-khanna.webp')}}" alt="Video 1">
					<span class="singicon_btn_nlf">
						<svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="nlf_svg bi bi-play-circle-fill" viewBox="0 0 16 16">
							<path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M6.79 5.093A.5.5 0 0 0 6 5.5v5a.5.5 0 0 0 .79.407l3.5-2.5a.5.5 0 0 0 0-.814z" />
						</svg>
					</span>
				</a>
			</div>

			<div class="video-gallery team-widget-boxarea">
				<a class="hover_affect_nlf position-relative border-0" data-video="https://www.youtube.com/embed/vuPKOV6aTUc?si=bJSG8KWq_H_E1dNc">
					<img class="festivel_mms_nlf" src="{{asset('assets/webassets/img/team/shashi-tharoor.webp')}}" alt="Video 1">
					<span class="singicon_btn_nlf">
						<svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="nlf_svg bi bi-play-circle-fill" viewBox="0 0 16 16">
							<path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M6.79 5.093A.5.5 0 0 0 6 5.5v5a.5.5 0 0 0 .79.407l3.5-2.5a.5.5 0 0 0 0-.814z" />
						</svg>
					</span>
				</a>
			</div>



			<div class="video-gallery team-widget-boxarea">
				<a class="hover_affect_nlf position-relative border-0" data-video="https://www.youtube.com/embed/05TupKX-uq0?si=BlP-4wZ6wK5jhLUn">
					<img class="festivel_mms_nlf" src="{{asset('assets/webassets/img/team/pushpesh-pant.webp')}}" alt="Video 1">
					<span class="singicon_btn_nlf">
						<svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="nlf_svg bi bi-play-circle-fill" viewBox="0 0 16 16">
							<path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M6.79 5.093A.5.5 0 0 0 6 5.5v5a.5.5 0 0 0 .79.407l3.5-2.5a.5.5 0 0 0 0-.814z" />
						</svg>
					</span>
				</a>
			</div>

			<div class="video-gallery team-widget-boxarea">
				<a class="hover_affect_nlf position-relative border-0" data-video="https://www.youtube.com/embed/KcYtSWhrJkY?si=FVfBDsOY1t9sPoQu">
					<img class="festivel_mms_nlf" src="{{asset('assets/webassets/img/team/mohit-gandhi.webp')}}" alt="Video 1">
					<span class="singicon_btn_nlf">
						<svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="nlf_svg bi bi-play-circle-fill" viewBox="0 0 16 16">
							<path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M6.79 5.093A.5.5 0 0 0 6 5.5v5a.5.5 0 0 0 .79.407l3.5-2.5a.5.5 0 0 0 0-.814z" />
						</svg>
					</span>
				</a>
			</div>
			<div class="video-gallery team-widget-boxarea">
				<a class="hover_affect_nlf position-relative border-0" data-video="https://www.youtube.com/embed/GUQQ4fkzbig?si=qXnwMqdm0fru_WoP">
					<img class="festivel_mms_nlf" src="{{asset('assets/webassets/img/team/rajdeep-sardesai.webp')}}" alt="Video 1">
					<span class="singicon_btn_nlf">
						<svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="nlf_svg bi bi-play-circle-fill" viewBox="0 0 16 16">
							<path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M6.79 5.093A.5.5 0 0 0 6 5.5v5a.5.5 0 0 0 .79.407l3.5-2.5a.5.5 0 0 0 0-.814z" />
						</svg>
					</span>
				</a>
			</div>

			<div class="video-gallery team-widget-boxarea">
				<a class="hover_affect_nlf position-relative border-0" data-video="https://www.youtube.com/embed/Tz2i8rskqOA?si=ARI8WSV0vkieX_he">
					<img class="festivel_mms_nlf" src="{{asset('assets/webassets/img/team/tarana-husain.webp')}}" alt="Video 1">
					<span class="singicon_btn_nlf">
						<svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="nlf_svg bi bi-play-circle-fill" viewBox="0 0 16 16">
							<path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M6.79 5.093A.5.5 0 0 0 6 5.5v5a.5.5 0 0 0 .79.407l3.5-2.5a.5.5 0 0 0 0-.814z" />
						</svg>
					</span>
				</a>
			</div>

			<div class="video-gallery team-widget-boxarea">
				<a class="hover_affect_nlf position-relative border-0" data-video="https://www.youtube.com/embed/WSevt60A-lc?si=mD3VozUEV_jnrVvx">
					<img class="festivel_mms_nlf" src="{{asset('assets/webassets/img/team/john-zubrzyck.webp')}}" alt="Video 1">
					<span class="singicon_btn_nlf">
						<svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="nlf_svg bi bi-play-circle-fill" viewBox="0 0 16 16">
							<path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M6.79 5.093A.5.5 0 0 0 6 5.5v5a.5.5 0 0 0 .79.407l3.5-2.5a.5.5 0 0 0 0-.814z" />
						</svg>
					</span>
				</a>
			</div>

		</div>

	</div>
</div>
<!--===== festivel messages ENDS =======-->


<!--===== Speakers Starts =======-->
<div class="team2-section-area sp1 py-5 px-md-5">
	<div class="container-fluid px-md-5">
		<div class="row">
			<div class="col-lg-12 m-auto">
				<div class="one pb-5">
					<h1 class="">Speakers</h1>
					<div class="heading_line12 filter_white"></div>
				</div>
			</div>
		</div>
		<div class="row" data-aos="zoom-in" data-aos-duration="800">
			<div class="speakers-slider-area owl-carousel">
				@forelse($speakers as $speaker)
				<div class="brand-box">
					<a href="{{ route('speakers-details',['speakerid'=>$speaker->id]) }}">
						<div class="our-team-boxarea border_speakers">
							<div class="team-widget-area">
								<div class="img1">
									<img src="{{asset('storage/'.$speaker->image)}}" alt="" class="team-img4 speakers_image_nlf" />
								</div>
							</div>
							<div class="content-area pt-3" style="background: #1a1a1a6e;">
								<span class="text-white nlf_speakers_name">{{$speaker->name}}</span>
								<p class="pt-1 text-white py-3">{{$speaker->designation}}</p>
							</div>
						</div>
					</a>
				</div>
				@empty
				<div class="brand-box">
					<a href="speakers-details">
						<div class="our-team-boxarea border_speakers">
							<h6 class="text-center">No Data Found</h6>
						</div>
					</a>
				</div>
				@endforelse
			</div>
		</div>

		<div class="hero3-section-area pt-5">
			<div class="hero3-header">
				<div class="btn-area1 text-center">
					<a href="{{route('speakers')}}" class="vl-btn3 btn2">All Speakers</a>
				</div>
			</div>
		</div>
	</div>
</div>
<!--===== Speakers Ends =======-->

<!-- Creative Contributors -->
<!-- <div class="sn_bg_wht sp1 pt-5">
	<div class="container">
		<div class="one pb-3">
			<h1 class="text-dark">Creative Contributors</h1>
			<div class="heading_line12"></div>
		</div>
		<div class="py-4 bg-white">
			<div class="row px-3">
				<div class="col-md-4 col-12 py-md-0 py-2">
					<div class="">
						<img src="{{asset('assets/webassets/img/contributors/nidhi-sah.webp')}}" class="contributors_img" alt="...">
					</div>
				</div>
				<div class="col-md-8 col-12 py-md-0 py-2">
					<div class="card-body">
						<h5 class="contributors_title pb-2">Nidhi Sah</h5>
						<p class="contributors_paragraph">
							Nidhi Sah is an artist and graphic designer from The National Institute of Design (NID), Ahmedabad. Over the last two decades, she has worked extensively as a book designer for leading national and international publishing houses with over fifty book titles under her belt. Two of the books designed by her have been recipients of the prestigious President’s Award in India while another received appreciation from the then Prime Minister of India, Dr Manmohan Singh. Apart from book design, Nidhi has also done notable branding projects. Sah holds a Guinness World Record in the field of crochet. She is also a visiting faculty and guest lecturer at NID and various other design institutes across the country.
						</p>
					</div>
				</div>
			</div>
		</div>
		<div class="py-4 bg-white mt-4">
			<div class="row px-3">
				<div class="col-md-4 col-12 py-md-0 py-2">
					<div class="">
						<img src="{{asset('assets/webassets/img/contributors/digvijay-singh.webp')}}" class="contributors_img" alt="...">
					</div>
				</div>
				<div class="col-md-8 col-12 py-md-0 py-2">
					<div class="card-body">
						<h5 class="contributors_title pb-2">Digvijay Singh</h5>
						<p class="contributors_paragraph">
							Digvijay Singh is a multifaceted creative force, acclaimed for his work as a designer, artist, and cultural ambassador. He is a BFA from from MS University and a textile design post-graduate from NID Ahmedabad. has received numerous awards, including Gen Next Designer at Lakolne Fashion Week and recognition from Vogue India and the British Council. His designs have dressed Bollywood and sports celebrities. Digvijay has explored the intersection of art and design through his "Dilida White" movement. He also shares his expertise as a visiting faculty member at leading design institutes.
						</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</div> -->

<!--===== CONTACT AREA STARTS =======-->
<div class="contact4-section-area sp1 mentor_bg_clr1">
	<div class="container">
		<div class="row">
			<div class="col-lg-6" data-aos="zoom-in" data-aos-duration="1000">
				<div class="contact4-boxarea">
					<!-- Success Message -->
					@if(session('success'))
					<div id="success" class="successmessage">
						<p class="alert alert-success font-weight-bold" role="alert">
							{{ session('success') }}
						</p>
					</div>
					@endif

					<!-- Error Message -->
					@if(session('error'))
					<div id="error" class="errormessage">
						<p class="alert alert-danger font-weight-bold" role="alert">
							{{ session('error') }}
						</p>
					</div>
					@endif
					<h3 class="text-anime-style-3">Leave A Message</h3>
					<div class="space8"></div>
					<form class="needs-validation" action="{{ route('addcontact') }}" class="contact-form" method="POST" enctype="multipart/form-data">
						@csrf
						<div class="row">
							<div class="col-lg-6 col-md-6">
								<div class="input-area">
									<input type="text" name="name" id="name" placeholder="Name" required />
								</div>
								@error('name') <!-- Correct field-specific error message -->
								<span class="invalid-feedback" role="alert">
									<strong>{{ $message }}</strong>
								</span>
								@enderror
							</div>
							<div class="col-lg-6 col-md-6">
								<div class="input-area">
									<input type="number" name="mobile" id="mobile" placeholder="Mobile" required />
								</div>
								@error('mobile') <!-- Correct field-specific error message -->
								<span class="invalid-feedback" role="alert">
									<strong>{{ $message }}</strong>
								</span>
								@enderror
							</div>

							<div class="col-lg-12 col-md-6">
								<div class="input-area">
									<input type="email" name="email" id="email" placeholder="Email" required />
								</div>
								@error('email') <!-- Correct field-specific error message -->
								<span class="invalid-feedback" role="alert">
									<strong>{{ $message }}</strong>
								</span>
								@enderror
							</div>

							<div class="col-lg-12">
								<div class="input-area">
									<textarea name="message" id="message" placeholder="Message" required></textarea>
								</div>
								@error('message') <!-- Correct field-specific error message -->
								<span class="invalid-feedback" role="alert">
									<strong>{{ $message }}</strong>
								</span>
								@enderror
							</div>

							<div class="col-lg-12">
								<div class="space24"></div>
								<div class="input-area">
									<button type="submit" class="vl-btn4">Send <i class="fa fa-spin fa-spinner" id="contactSpin" style="display:none;"></i><i class="far fa-paper-plane"></i></button>
								</div>
							</div>
						</div>
					</form>
				</div>
			</div>
			<div class="col-lg-6 bg_frames">
				<div class="contact4-header heading7">

					<h2 class="text-anime-style-3 text-dark mt-4">Connect with Team</h2>
					<div class="space18"></div>
					
					<div class="space12"></div>
					<div class="contact-author-box" data-aos="fade-left" data-aos-duration="1000">
						<div class="icons">
							<img src="{{asset('assets/webassets/img/icons/mail1.svg')}}" alt="" />
						</div>
						<div class="text">
							<h4 class="text-dark">Email</h4>
							<div class="space10"></div>
							<a class="text-dark" href="mailto:nlfestival2025@gmail.com">nlfestival2025@gmail.com</a>
						</div>
					</div>

					<!--<div class="contact-author-box" data-aos="fade-left" data-aos-duration="1100">-->
					<!--	<div class="icons">-->
					<!--		<img src="{{asset('assets/webassets/img/icons/phn1.svg')}}" alt="" />-->
					<!--	</div>-->
					<!--	<div class="text">-->
					<!--		<h4 class="text-dark">Call/Message</h4>-->
					<!--		<div class="space10"></div>-->
					<!--		<a class="text-dark" href="tel:+9198292889">+91 9198292889</a>-->
					<!--	</div>-->
					<!--</div>-->

					<div class="contact-author-box" data-aos="fade-left" data-aos-duration="1200">
						<div class="icons">
							<img src="{{asset('assets/webassets/img/icons/clock1.svg')}}" alt="" />
						</div>
						<div class="text">
							<h4 class="text-dark">Schedule</h4>
							<div class="space10"></div>
							<a class="text-dark" href="#">13-15 March, 2026</a>
						</div>
					</div>
				</div>
			</div>
		</div>

	</div>
</div>
<!--===== CONTACT AREA ENDS =======-->

<!-- Curtain Raiser -->
<div class="about10-section-area sp1 sn_bg_wht pt-5 pb-2" data-aos="fade-in" data-aos-duration="900">
	<div class="container-xxl">
		<div class="one">
			<h1 class="text-dark">Curtain Raiser</h1>
			<p class="h5 text-center">6th April 2025</p>
			<div class="heading_line12"></div>
		</div>

		<div class="row justify-content-center px-md-5">
			<div class="col-md-4 col-6 p-2">
				<img class="curtain_raiser" src="{{asset('assets/webassets/img/curtain-raiser/1.webp')}}" alt="">
			</div>
			<div class="col-md-4 col-6 p-2">
				<img class="curtain_raiser" src="{{asset('assets/webassets/img/curtain-raiser/2.webp')}}" alt="">
			</div>

		</div>
	</div>
</div>
<!-- end  -->
 <!--===== Programms =======-->
<div class="event2-section-area sp1 py-5">
<div class="container">
<div class="row">
<div class="col-lg-12 m-auto">
<div class="one pb-4">
<h1 class="">Programme</h1>
<p class="text-center text-white ">25-27 April 2025</p>
<div class="heading_line12 filter_white"></div>
</div>
</div>
</div>
<div class="row justify-content-center">
<div class=" col-md-6 col-12 py-3">
<img class="img-fluid" src="{{asset('assets/webassets/img/programm/programm-25.webp')}}" alt="nlf programms">
</div>
<div class="col-md-6 col-12 py-3">
<img class="img-fluid" src="{{asset('assets/webassets/img/programm/programm-26.webp')}}" alt="nlf programms">
</div>
<div class="col-md-6 col-12 py-3">
<img class="img-fluid" src="{{asset('assets/webassets/img/programm/programm-27.webp')}}" alt="nlf programms">
</div>
</div>
</div>
</div>

<!--===== Venue =======-->
<div class="memory5-section-area py-5 sn_bg_wht ">
	<div class="container">
		<div class="one pb-4">
			<h1 class="text-dark">Venue</h1>
			<div class="heading_line12"></div>
		</div>
		<div class="row justify-content-center">

			<div class="col-12 col-md-8">
				<div class="memory-widget-slider5">
					<div class="memory-widget-boxarea">
						<div class="img1">
							<img src="{{asset('assets/webassets/img/2.webp')}}" alt="" />
						</div>
						<div class="content-area">
							<a href="memories" class="arrow"><i class="fa-solid fa-arrow-right"></i></a>
							<div class="text">

								<div class="space12"></div>
								<a href="#">
									Nainital Literature Festival 2025
								</a>
								<p> Mountain Magic
									<br>
									Charkhet,Nainital, India
								</p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<!--===== ENDS =======-->

<!--=====Partners & Sponsors =======-->
<!-- <div class="event2-section-area pb-5">
	<div class="container pt-5">
		<div class="row">
			<div class="col-lg-12 m-auto">
				<div class="one">
					<h1 class="">Partners & Sponsors</h1>
					<div class="heading_line12 filter_white"></div>
				</div>
			</div>
		</div>
		@if($firstpartners->count() > 0)
		<div class="row justify-content-center py-2">
			<div class="col-md-6 col-12 text-center">
				@if($firstpartners->count() > 1)
				<h4 class="text-white py-4 sponser_partners_fonts">Festival Venue Partners</h4>
				@else
				<h4 class="text-white py-4 sponser_partners_fonts">Festival Venue Partner</h4>
				@endif
				<div class="row justify-content-center">
					@foreach($firstpartners as $firstpartner)
					<div class="col-md-4 col-4">
						<img class="border rounded w-100" src="{{asset('storage/'.$firstpartner->image)}}" alt="">
					</div>
					@endforeach
				</div>
			</div>
		</div>
		@endif
		@if($secondpartners->count() > 0)
		<div class="row justify-content-center">
			<div class="col-md-6 col-12 text-center">
				<h4 class="text-white py-4 sponser_partners_fonts">
					@if($secondpartners->count() > 1)
					Hospitality Partners
					@else
					Hospitality Partner
					@endif
				</h4>
				<div class="row justify-content-center">
					@foreach($secondpartners as $secondpartner)
					<div class="col-md-4 col-4 py-1">
						<img class="border rounded w-100" src="{{asset('storage/'.$secondpartner->image)}}" alt="">
					</div>
					@endforeach
				</div>
			</div>
		</div>
		@endif
		@if($thirdpartners->count() > 0)
		<div class="row justify-content-center">
			<div class="col-md-6 col-12 text-center">
				@if($thirdpartners->count() > 1)
				<h4 class="text-white py-4 sponser_partners_fonts">Creative Partners</h4>
				@else
				<h4 class="text-white py-4 sponser_partners_fonts">Creative Partner</h4>
				@endif
				<div class="row justify-content-center">
					@foreach($thirdpartners as $thirdpartner)
					<div class="col-md-4 col-4">
						<img class="border rounded w-100" src="{{asset('storage/'.$thirdpartner->image)}}" alt="">
					</div>
					@endforeach

				</div>
			</div>
		</div>
		@endif
		@if($fourthpartners->count() > 0)
		<div class="row justify-content-center">
			<div class="col-md-6 col-12 text-center">
				@if($fourthpartners->count() > 1)
				<h4 class="text-white py-4 sponser_partners_fonts">Experience Partners</h4>
				@else
				<h4 class="text-white py-4 sponser_partners_fonts">Experience Partner</h4>
				@endif
				<div class="row justify-content-center">
					@foreach($fourthpartners as $fourthpartner)
					<div class="col-md-4 col-4">
						<img class="border rounded w-100 bg-white" src="{{asset('storage/'.$fourthpartner->image)}}" alt="">
					</div>
					@endforeach
				</div>
			</div>
		</div>
		@endif
		@if($fifthpartners->count() > 0)
		<div class="row justify-content-center">
			<div class="col-md-6 col-12 text-center">
				@if($fifthpartners->count() > 1)
				<h4 class="text-white py-4 sponser_partners_fonts">Digital Partners</h4>
				@else
				<h4 class="text-white py-4 sponser_partners_fonts">Digital Partner</h4>
				@endif
				<div class="row justify-content-center">
					@foreach($fifthpartners as $fifthpartner)
					<div class="col-md-4 col-4">
						<img class="border rounded w-100 bg-white" src="{{asset('storage/'.$fifthpartner->image)}}" alt="">
					</div>
					@endforeach
				</div>
			</div>
		</div>
		@endif
		@if($sixthpartners->count() > 0)
		<div class="row justify-content-center">
			<div class="col-md-6 col-12 text-center">
				@if($sixthpartners->count() > 1)
				<h4 class="text-white py-4 sponser_partners_fonts">Curtain Raiser Venue Partners</h4>
				@else
				<h4 class="text-white py-4 sponser_partners_fonts">Curtain Raiser Venue Partner</h4>
				@endif
				<div class="row justify-content-center">
					@foreach($sixthpartners as $sixthpartner)
					<div class="col-md-4 col-4">
						<img class="border rounded w-100 bg-white" src="{{asset('storage/'.$sixthpartner->image)}}" alt="">
					</div>
					@endforeach
				</div>
			</div>
		</div>
		@endif
		<div class="row justify-content-center">
			<div class="col-md-6 col-12 text-center">
				<h4 class="text-white py-4 sponser_partners_fonts">Sponsors</h4>
				<div class="row justify-content-center">
					<div class="col-3">
						<img class="rounded w-100 h-100 bg-white" src="{{asset('assets/webassets/img/partners/iksez-nellore.webp')}}" alt="">
					</div>
					<div class="col-3">
						<img class="rounded w-100 h-100 bg-white" src="{{asset('assets/webassets/img/partners/doon-library.webp')}}" alt="">
					</div>
				</div>
			</div>
		</div>
	</div>
</div> -->


<!--=====Partners & Sponsors =======-->
<div class="event2-section-area pb-5">
	<div class="container pt-5">
		<div class="row">
			<div class="col-lg-12 m-auto">
				<div class="one">
					<h1 class="">Partners & Sponsors</h1>
					<div class="heading_line12 filter_white"></div>
				</div>
			</div>
		</div>
		<!-- Festival Venue Partner -->
		<div class="row justify-content-center">
			<div class="col-md-6 col-12 text-center">
				<h4 class="text-white py-4 sponser_partners_fonts">Festival Venue Partner</h4>
				<div class="row justify-content-center">
					<div class="col-6">
						<img class="rounded w-100" src="{{asset('assets/webassets/img/partners/magic-logo.webp')}}" alt="">
					</div>
				</div>
			</div>
		</div>
		<!-- Creative Partner -->
		<div class="row justify-content-center ">
			<div class="col-md-6 col-12 text-center">
				<h4 class="text-white py-4 sponser_partners_fonts">Creative Partners</h4>
				<div class="row justify-content-center">
					<div class="col-6">
						<img class="rounded w-100" src="{{asset('assets/webassets/img/partners/premier-energies.webp')}}" alt="">
					</div>
					<div class="col-6">
						<img class="rounded w-100" src="{{asset('assets/webassets/img/partners/gaurya-bird.webp')}}" alt="">
					</div>
					<div class="col-6 pt-4">
						<img class="rounded w-100" src="{{asset('assets/webassets/img/partners/vaaradhi-logo.webp')}}" alt="">
					</div>
				</div>
			</div>
		</div>
		<!-- Hospitality Partner -->
		<div class="row justify-content-center">
			<div class="col-md-6 col-12 text-center">
				<h4 class="text-white py-4 sponser_partners_fonts">
					Hospitality Partners
				</h4>
				<div class="row justify-content-center">
					<div class="col-4">
						<img class="rounded w-100" src="{{asset('assets/webassets/img/partners/magic-logo.webp')}}" alt="">
					</div>
					<div class="col-4">
						<img class="rounded w-100" src="{{asset('assets/webassets/img/partners/shervani.webp')}}" alt="">
					</div>
				</div>
			</div>
		</div>
		<!-- Experience Partner -->
		<div class="row justify-content-center">
			<div class="col-md-6 col-12 text-center">
				<h4 class="text-white py-4 sponser_partners_fonts">Experience Partner</h4>
				<div class="row justify-content-center">
					<div class="col-4">
						<img class="rounded w-100 bg-white" src="{{asset('assets/webassets/img/partners/kitchen_king.webp')}}" alt="">
					</div>
				</div>
			</div>
		</div>
		<!-- Digital Partner -->
		<div class="row justify-content-center">
			<div class="col-md-6 col-12 text-center">
				<h4 class="text-white py-4 sponser_partners_fonts">Digital Partner</h4>
				<div class="row justify-content-center">
					<div class="col-4">
						<img class="rounded w-100 bg-white" src="{{asset('assets/webassets/img/partners/softtech-nlf.webp')}}" alt="">
					</div>
				</div>
			</div>
		</div>
		<!-- Curtain Raiser Venue Partner -->
		<div class="row justify-content-center">
			<div class="col-md-6 col-12 text-center">
				<h4 class="text-white py-4 sponser_partners_fonts">Curtain Raiser Venue Partner</h4>
				<div class="row justify-content-center">
					<div class="col-4">
						<img class="rounded w-100 bg-white" src="{{asset('assets/webassets/img/partners/logobhc.webp')}}" alt="">
					</div>
				</div>
			</div>
		</div>
		<!-- Sponsors -->
		<div class="row justify-content-center">
			<div class="col-md-6 col-12 text-center">
				<h4 class="text-white py-4 sponser_partners_fonts">Sponsors</h4>
				<div class="row justify-content-center">
					<div class="col-md-3 col-4 pb-md-0 pb-4">
						<img class="rounded sponsors_logo bg-white" src="{{asset('assets/webassets/img/partners/iksez-nellore.webp')}}" alt="">
					</div>
					<div class="col-md-3 col-4 pb-md-0 pb-4">
						<img class="rounded sponsors_logo bg-white" src="{{asset('assets/webassets/img/partners/doon-library.webp')}}" alt="">
					</div>
					<div class="col-md-3 col-4 pb-md-0 pb-4">
						<img class="rounded sponsors_logo bg-white" src="{{asset('assets/webassets/img/partners/sakleys.webp')}}" alt="">
					</div>
					<div class="col-md-3 col-4 pb-md-0 pb-4">
						<img class="rounded sponsors_logo bg-white" src="{{asset('assets/webassets/img/partners/swiss-cottage.webp')}}" alt="">
					</div>
					<div class="col-md-3 col-4 mt-md-4 pb-0">
						<img class="rounded sponsors_logo bg-white" src="{{asset('assets/webassets/img/partners/hive-cottage.webp')}}" alt="">
					</div>
					<div class="col-md-3 col-4 mt-md-4 pb-0">
						<img class="rounded sponsors_logo bg-white" src="{{asset('assets/webassets/img/partners/ayar-logo.webp')}}" alt="">
					</div>
					<div class="col-md-3 col-4 mt-md-4 pb-0">
						<img class="rounded sponsors_logo bg-white" src="{{asset('assets/webassets/img/partners/the-siasat.webp')}}" alt="">
					</div>
					<div class="col-md-3 col-4 mt-md-4 pb-0">
						<img class="rounded sponsors_logo bg-white" src="{{asset('assets/webassets/img/partners/years-75.webp')}}" alt="">
					</div>
				</div>
			</div>
		</div>
		<!-- Gifting Partner -->
		<div class="row justify-content-center">
			<div class="col-md-6 col-12 text-center">
				<h4 class="text-white py-4 sponser_partners_fonts">Gifting Partner</h4>
				<div class="row justify-content-center">
					<div class="col-md-3 col-4">
						<img class="rounded w-100 bg-white" src="{{asset('assets/webassets/img/partners/trance-leaf.webp')}}" alt="">
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

@endsection()