@extends('website.websitelayout.master')
@section('content')

<!--===== CONTACT AREA STARTS =======-->
<div class="contact-inner-section sp1 mentor_bg_clr">
	<div class="container">
		<div class="row">

			<div class="col-lg-6 py-2" data-aos="zoom-in" data-aos-duration="1000">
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
				<div class="contact4-boxarea">
					<h3 class="text-anime-style-3">Get In Touch Now</h3>
					<div class="space8"></div>
					<form class="needs-validation" action="{{ route('addcontact') }}" class="contact-form" method="POST" enctype="multipart/form-data">
                    @csrf
					
					<div class="row">
						<div class="col-lg-6 col-md-6">
							<div class="input-area">
								<input type="text" name="name" id="name" placeholder="Name" required/>
							</div>
							@error('name')  <!-- Correct field-specific error message -->
							<span class="invalid-feedback" role="alert">
								<strong>{{ $message }}</strong>
							</span>
							@enderror
						</div>
						<div class="col-lg-6 col-md-6">
							<div class="input-area">
								<input type="text" name="mobile" id="mobile"  placeholder="Mobile" />
							</div>
							@error('mobile')  <!-- Correct field-specific error message -->
							<span class="invalid-feedback" role="alert">
								<strong>{{ $message }}</strong>
							</span>
							@enderror
						</div>

						<div class="col-lg-12 col-md-6">
							<div class="input-area">
								<input type="email" name="email" id="email" placeholder="Email" required/>
							</div>
							@error('email')  <!-- Correct field-specific error message -->
							<span class="invalid-feedback" role="alert">
								<strong>{{ $message }}</strong>
							</span>
							@enderror
						</div>
						<div class="col-lg-12">
							<div class="input-area">
								<textarea name="message" id="message" placeholder="Message" required></textarea>
							</div>
							@error('message')  <!-- Correct field-specific error message -->
							<span class="invalid-feedback" role="alert">
								<strong>{{ $message }}</strong>
							</span>
							@enderror
						</div>

						<div class="col-lg-12">
							<div class="space24"></div>
							<div class="input-area text-end">
								<button type="submit" class="vl-btn1">Submit Now</button>
							</div>
						</div>
					</div>
					</form>
				</div>
			</div>
			<div class="col-lg-6 py-2" data-aos="zoom-in" data-aos-duration="900">
				<div class="img1 image-anime">
					<img src="{{asset('assets/webassets/img/literature-concept.webp')}}" alt="" />
				</div>
			</div>
		</div>
	</div>
</div>
<!--===== CONTACT AREA ENDS =======-->

<!--===== CONTACT AREA STARTS =======-->
<div class="contact2-bg-section">
	<div class="sn_bg_wht py-5">
		<div class="container">
			<div class="row">
				<div class="col-md-6 col-12">
					<div class="contact-boxarea">
						<div class="icons">
							<img src="{{asset('assets/webassets/img/icons/mail1.svg')}}" alt="" />
						</div>
						<div class="text">
							<h5>Email</h5>
							<div class="space14"></div>
							<a href="maito:nlfestival2025@gmail.com">nlfestival2025@gmail.com</a>
						</div>
					</div>
				</div>
				<div class="col-md-6 col-12">
					<div class="space18"></div>
					<div class="contact-boxarea">
						<div class="icons">
							<img src="{{asset('assets/webassets/img/icons/location1.svg')}}" alt="" />
						</div>
						<div class="text">
							<h5>Location</h5>
							<div class="space14"></div>
							<a href="#">
							Langdale Estate Nainital, India, 263001.
							</a>
						</div>
					</div>
				</div>
				<!--<div class="col-md-6 col-12">-->
				<!--	<div class="contact-boxarea">-->
				<!--		<div class="icons">-->
				<!--			<img src="{{asset('assets/webassets/img/icons/phn1.svg')}}" alt="" />-->
				<!--		</div>-->
				<!--		<div class="text">-->
				<!--			<h5>Call/Message</h5>-->
				<!--			<div class="space14"></div>-->
				<!--			<a href="tel:+9198292889">+91 9198292889</a>-->
				<!--		</div>-->
				<!--	</div>-->
				<!--</div>-->
				<div class="col-md-6 col-12">
					<div class="contact-boxarea">
						<div class="icons">
							<img src="{{asset('assets/webassets/img/icons/instagram.svg')}}" alt="" />
						</div>
						<div class="text">
							<h5>Instagram</h5>
							<div class="space14"></div>
							<a href="#">nainital_literature_festival</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="mapouter mb-3">
		<div class="gmap_canvas mt-0">
			<iframe class="w-100" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d27812.666926041224!2d79.43467106342258!3d29.382486012288435!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39a0a1bc28fd9d61%3A0x7cae7ba916987db3!2sNainital%2C%20Uttarakhand!5e0!3m2!1sen!2sin!4v1735733802989!5m2!1sen!2sin" height="300" style="border: 0" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
		</div>

	</div>
</div>
<!--===== CONTACT AREA ENDS =======-->

@endsection