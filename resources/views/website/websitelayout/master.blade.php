<?php

use Illuminate\Support\Facades\Route;

$currentRoute = Route::currentRouteName();
?>
<!DOCTYPE html>
<html lang="en">
<meta http-equiv="content-type" content="text/html;charset=utf-8" />

<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>Nainital Literature Festival</title>
	<title>{{ !empty($title) ? $title : 'Dashboard' }} | National Literature Festival</title>
	<!--=====FAB ICON=======-->
	<link rel="shortcut icon" href="{{asset('assets/webassets/img/logo/fav-logo1.png')}}" />

	<!--===== CSS LINK =======-->
	<link rel="stylesheet" href="{{asset('assets/webassets/css/vendor/bootstrap.min.css')}}" />
	<link rel="stylesheet" href="{{asset('assets/webassets/css/vendor/aos.css')}}" />
	<link rel="stylesheet" href="{{asset('assets/webassets/css/vendor/fontawesome.css')}}" />
	<link rel="stylesheet" href="{{asset('assets/webassets/css/vendor/magnific-popup.css')}}" />
	<link rel="stylesheet" href="{{asset('assets/webassets/css/vendor/mobile.css')}}" />
	<link rel="stylesheet" href="{{asset('assets/webassets/css/vendor/owlcarousel.min.css')}}" />
	<link rel="stylesheet" href="{{asset('assets/webassets/css/vendor/sidebar.css')}}" />
	<link rel="stylesheet" href="{{asset('assets/webassets/css/vendor/slick-slider.css')}}" />
	<link rel="stylesheet" href="{{asset('assets/webassets/css/vendor/nice-select.css')}}" />
	<link rel="stylesheet" href="{{asset('assets/webassets/css/vendor/odometer.css')}}" />
	<link rel="stylesheet" href="{{asset('assets/webassets/css/main.css')}}" />
	<link rel="stylesheet" href="{{asset('assets/webassets/gallery/style.css')}}" />

	<!-- Magnific Popup CSS -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/magnific-popup.min.css">

	<!--=====  JS SCRIPT LINK =======-->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</head>

<body class="homepage1-body">
	<!--===== PAGE PROGRESS START=======-->
	<div class="paginacontainer">
		<div class="progress-wrap">
			<svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
				<path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
			</svg>
		</div>
	</div>
	<!--===== PAGE PROGRESS END=======-->

	<!--=====HEADER START=======-->
	<header id="header">
		<div class="header-area homepage1 header header-sticky d-none d-lg-block position-relative">
			<div class="container-xxl">
				<div class="row px-xl-5">
					<div class="col-lg-12">
						<div class="header-elements">
							<div class="site-logo">
								<a class="d-flex" href="/">
									<div class="">
										<img src="{{asset('assets/webassets/img/logo/logo1.png')}}" alt="" />
									</div>
									<div class="w-50">
										<h2 class="text-logo-nm nainital-logo-heading">
											<span>Nainital</span> <br> Literature <br> Festival
										</h2>
										<!-- <p class="text-logo-nm sailing_stories_text">Sailing With Stories</p> -->
									</div>
								</a>
							</div>
							<div class="main-menu">
								<ul>
									<li><a href="{{route('index')}}">Home</a></li>
									<li><a href="{{route('about')}}">About Us</a></li>
									<li><a href="{{route('speakers')}}">Speakers</a></li>
									<!--<li><a href="{{route('schedule')}}">Schedules</a></li> -->
									<!--<li><a href="{{route('news-media')}}">Media</a></li>-->
									<li><a href="{{route('contact')}}">Contact Us </a></li>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</header>
	<!--=====HEADER END =======-->

	<!--===== MOBILE HEADER STARTS =======-->
	<div class="mobile-header mobile-haeder1 d-block d-lg-none position-relative">
		<div class="container-fluid">
			<div class="col-12">
				<div class="mobile-header-elements">
					<div class="mobile-logo">
						<a class="d-felx" href="index.php">
							<div class="">
								<img src="{{asset('assets/webassets/img/logo/logo1.png')}}" alt="" />
							</div>
							<div class="mobile-wdth">
								<h1>
									Nainital <br> Literature <br> Festival
								</h1>
								<!-- <p class="text-logo-nm sailing_stories_text">Sailing With Stories</p> -->
							</div>

						</a>
					</div>
					<div class="mobile-nav-icon dots-menu absolute_set_mobile">
						<i class="fa-solid fa-bars-staggered"></i>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="mobile-sidebar mobile-sidebar1">
		<div class="logosicon-area">
			<div class="menu-close">
				<i class="fa-solid fa-xmark"></i>
			</div>
		</div>
		<div class="mobile-nav mobile-nav1">
			<ul class="mobile-nav-list nav-list1">
				<li><a href="{{route('index')}}">Home</a></li>
				<li><a href="{{route('about')}}">About Us</a></li>
				<li><a href="{{route('speakers')}}">Speakers</a></li>
				<li><a href="{{route('schedule')}}">Schedules</a></li>
				<li><a href="{{route('news-media')}}">Media</a></li>
				<li><a href="{{route('contact')}}">Contact Us</a></li>
			</ul>
			<div class="allmobilesection">
				<div class="single-footer">
					<h3>Contact Info</h3>
					<div class="footer1-contact-info">
						<div class="contact-info-single">
							<div class="contact-info-icon">
								<span><i class="fa-solid fa-phone-volume"></i></span>
							</div>
							<div class="contact-info-text">
								<a href="tel:+9198292889">+91 9198292889</a>
							</div>
						</div>
						<div class="contact-info-single">
							<div class="contact-info-icon">
								<span><i class="fa-solid fa-envelope"></i></span>
							</div>
							<div class="contact-info-text">
								<a href="mailto:nlfestival2025@gmail.com">nlfestival2025@gmail.com</a>
							</div>
						</div>
						<div class="single-footer">
							<h3>Our Location</h3>
							<div class="contact-info-single">
								<div class="contact-info-icon">
									<span><i class="fa-solid fa-location-dot"></i></span>
								</div>
								<div class="contact-info-text">
									<a href="mailto:nlfestival2025@gmail.com">CP-61 Viraj khand Gomtinagar lucknow</a>
								</div>
							</div>
						</div>

					</div>
				</div>
			</div>
		</div>
	</div>
	<!--===== MOBILE HEADER STARTS =======-->
	@yield('content')





	<!--===== FOOTER AREA STARTS =======-->
	<div class="footer8-sertion-area" style="
		background-image: url({{asset('assets/webassets/img/bg/header-bg.webp')}});
		background-position: center; 
		background-size: cover; 
		background-repeat: no-repeat; 

		">
		<div class="container-xxl ">
			<div class="row px-xl-5">
				<div class="col-lg-4 col-md-6">
					<div class="footer-logo-area">

						<div class="site-logo footer_site_bg_img">
							<a class="d-flex" href="index.php">
								<div class="footer_nlfsite-logo">
									<img src="{{asset('assets/webassets/img/logo/logo1.png')}}" alt="" />
								</div>
								<div>
									<h2 class="text-logo-nm nainital-logo-heading">
										Nainital <br> Literature <br> Festival
									</h2>
									<!-- <p class="text-logo-nm sailing_stories_text">
										Sailing With Stories
									</p> -->
								</div>
							</a>
						</div>

						<div class="space16"></div>
						<p class="text_nlf_color">
							Nainital Literature Festival is presented by Lekhni Foundation, a non-profit charitable organisation.
						</p>
						<div class="space24"></div>
						<ul>
							<li>
								<a href="https://www.facebook.com/nainitalliteraturefestival" target="_blank">
									<i class="fa-brands fa-facebook-f"></i>
								</a>
							</li>
							<li>
								<a href="https://www.instagram.com/nainital_literature_festival/" target="_blank">
									<i class="fa-brands fa-instagram"></i>
								</a>
							</li>
							<li>
								<a href="https://www.linkedin.com/in/nainital-literature-festival-470698331/" target="_blank">
									<i class="fa-brands fa-linkedin-in"></i>
								</a>
							</li>
							<li>
								<a href="https://x.com/NainitalLitFest" class="m-0" target="_blank">
									<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-twitter-x" viewBox="0 0 16 16">
										<path d="M12.6.75h2.454l-5.36 6.142L16 15.25h-4.937l-3.867-5.07-4.425 5.07H.316l5.733-6.57L0 .75h5.063l3.495 4.633L12.601.75Zm-.86 13.028h1.36L4.323 2.145H2.865z" />
									</svg>
								</a>
							</li>
							<li>
								<a href="https://www.threads.net/@nainital_literature_festival" class="m-0" target="_blank">
									<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-threads" viewBox="0 0 16 16">
										<path d="M6.321 6.016c-.27-.18-1.166-.802-1.166-.802.756-1.081 1.753-1.502 3.132-1.502.975 0 1.803.327 2.394.948s.928 1.509 1.005 2.644q.492.207.905.484c1.109.745 1.719 1.86 1.719 3.137 0 2.716-2.226 5.075-6.256 5.075C4.594 16 1 13.987 1 7.994 1 2.034 4.482 0 8.044 0 9.69 0 13.55.243 15 5.036l-1.36.353C12.516 1.974 10.163 1.43 8.006 1.43c-3.565 0-5.582 2.171-5.582 6.79 0 4.143 2.254 6.343 5.63 6.343 2.777 0 4.847-1.443 4.847-3.556 0-1.438-1.208-2.127-1.27-2.127-.236 1.234-.868 3.31-3.644 3.31-1.618 0-3.013-1.118-3.013-2.582 0-2.09 1.984-2.847 3.55-2.847.586 0 1.294.04 1.663.114 0-.637-.54-1.728-1.9-1.728-1.25 0-1.566.405-1.967.868ZM8.716 8.19c-2.04 0-2.304.87-2.304 1.416 0 .878 1.043 1.168 1.6 1.168 1.02 0 2.067-.282 2.232-2.423a6.2 6.2 0 0 0-1.528-.161" />
									</svg>
								</a>
							</li>
						</ul>
					</div>
				</div>
				<div class="col-lg-2 col-md-6">
					<div class="link-content">
						<h3>Quick Links</h3>
						<ul>
							<li><a href="about-us">About Us</a></li>

							<li><a href="{{route('speakers')}}">Speakers</a></li>
							<!--<li><a href="{{route('news-media')}}">Media</a></li>-->
							<li><a href="{{route('contact')}}">Contact Us </a></li>
						</ul>
					</div>
				</div>
				<div class="col-lg-3 col-md-6">
					<div class="link-content2">
						<h3>Contact Us</h3>
						<ul>
							<!--<li>-->
							<!--	<a href="tel:+9198292889"><img src="{{asset('assets/webassets/img/icons/phn1.svg')}}" alt="" />+91 9198292889</a>-->
							<!--</li>-->
							<li>
								<a href="#"><img src="{{asset('assets/webassets/img/icons/location1.svg')}}" alt="" />

									Langdale Estate Nainital, India, 263001.

								</a>
							</li>
							<li>
								<a href="mailto:nlfestival2025@gmail.com"><img src="{{asset('assets/webassets/img/icons/mail1.svg')}}"
										alt="" />nlfestival2025@gmail.com</a>
							</li>
						</ul>
					</div>
				</div>
				<div class="col-lg-3 col-md-6">
					<div class="footer-social-box">
						<h3>Recent Event Gallery</h3>
						<div class="space12"></div>
						<div class="row">
							<div class="col-lg-6 col-6">
								<div class="img1">
									<img src="{{asset('assets/webassets/img/media/gallery-1.webp')}}" alt="" />
									<div class="icons">
										<a href="#"><i class="fa-brands fa-instagram"></i></a>
									</div>
								</div>
							</div>
							<div class="col-lg-6 col-6">
								<div class="img1">
									<img src="{{asset('assets/webassets/img/media/gallery-2.webp')}}" alt="" />
									<div class="icons">
										<a href="#"><i class="fa-brands fa-instagram"></i></a>
									</div>
								</div>
							</div>
							<div class="col-lg-6 col-6">
								<div class="img1">
									<img src="{{asset('assets/webassets/img/media/gallery-3.webp')}}" alt="" />
									<div class="icons">
										<a href="#"><i class="fa-brands fa-instagram"></i></a>
									</div>
								</div>
							</div>
							<div class="col-lg-6 col-6">
								<div class="img1">
									<img src="{{asset('assets/webassets/img/media/gallery-5.webp')}}" alt="" />
									<div class="icons">
										<a href="#"><i class="fa-brands fa-instagram"></i></a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="row pt-4">
				<div class="col-lg-12">
					<div class="copyright">
						<p>
							&copy; <span><?php echo date('Y'); ?></span> All right are reserved with Lekhni Foundation | Developed by
							<a class="text-dark" href="https://bfcsofttech.com/" target="_blank">BFC Softtech.</a>
						</p>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!--===== FOOTER AREA ENDS =======-->

	<!-- Popup Overlay -->
	<div class="popup-overlay">
		<div class="popup-video">
			<button class="close-btn">&times;</button>
			<iframe src="" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
		</div>
	</div>

	<script>
		// JavaScript for Popup Video Gallery
		document.addEventListener("DOMContentLoaded", function() {
			const videoLinks = document.querySelectorAll(".video-gallery a");
			const popupOverlay = document.querySelector(".popup-overlay");
			const iframe = document.querySelector(".popup-video iframe");
			const closeButton = document.querySelector(".close-btn");

			// Open Popup
			videoLinks.forEach(link => {
				link.addEventListener("click", function(e) {
					e.preventDefault();
					const videoSrc = this.getAttribute("data-video");
					iframe.src = videoSrc + "?autoplay=1";
					popupOverlay.classList.add("active");
				});
			});

			// Close Popup
			closeButton.addEventListener("click", function() {
				popupOverlay.classList.remove("active");
				iframe.src = ""; // Stop video playback
			});

			// Close Popup on Overlay Click
			popupOverlay.addEventListener("click", function(e) {
				if (e.target === popupOverlay) {
					popupOverlay.classList.remove("active");
					iframe.src = ""; // Stop video playback
				}
			});
		});
	</script>

	<!--===== JS SCRIPT LINK =======-->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js" integrity="sha512-bPs7Ae6pVvhOSiIcyUClR7/q2OAsRiovw4vAkX+zJbw3ShAeeqezq50RIIcIURq7Oa20rW2n2q+fyXBNcU9lrw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

	<script src="{{asset('assets/webassets/js/vendor/bootstrap.min.js')}}"></script>
	<script src="{{asset('assets/webassets/js/vendor/fontawesome.js')}}"></script>
	<script src="{{asset('assets/webassets/js/vendor/aos.js')}}"></script>
	<script src="{{asset('assets/webassets/js/vendor/jquery.appear.js')}}"></script>
	<script src="{{asset('assets/webassets/js/vendor/jquery.odometer.min.js')}}"></script>
	<script src="{{asset('assets/webassets/js/vendor/sidebar.js')}}"></script>
	<script src="{{asset('assets/webassets/js/vendor/magnific-popup.js')}}"></script>
	<script src="{{asset('assets/webassets/js/vendor/gsap.min.js')}}"></script>
	<script src="{{asset('assets/webassets/js/vendor/ScrollTrigger.min.js')}}"></script>
	<script src="{{asset('assets/webassets/js/vendor/Splitetext.js')}}"></script>
	<script src="{{asset('assets/webassets/js/vendor/mobilemenu.js')}}"></script>
	<script src="{{asset('assets/webassets/js/vendor/nice-select.js')}}"></script>
	<script src="{{asset('assets/webassets/js/vendor/waypoints.js')}}"></script>
	<script src="{{asset('assets/webassets/js/vendor/slick-slider.js')}}"></script>
	<script src="{{asset('assets/webassets/js/vendor/circle-progress.js')}}"></script>
	<script src="{{asset('assets/webassets/js/main.js')}}"></script>
	<script src="{{asset('assets/webassets/gallery/script.js')}}"></script>
	<script src="{{asset('assets/webassets/gallery/videos-script.js')}}"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.min.js"></script>
	<!-- Toastr CSS -->
	<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
	<!-- Toastr JS -->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
	<script>
		$(document).ready(function() {
			// Display success notification
			@if(session('success'))
			toastr.success("{{ session('success') }}");
			@endif

			// Display error notification
			@if(session('error'))
			toastr.error("{{ session('error') }}");
			@endif

			// Display validation errors (if any)
			@if($errors -> any())
			@foreach($errors -> all() as $error)
			toastr.error("{{ $error }}");
			@endforeach
			@endif
		});
	</script>
	<script>
		// Hide success message after 5 seconds
		setTimeout(function() {
			var successMessage = document.getElementById('success');
			if (successMessage) {
				successMessage.style.display = 'none';
			}
		}, 6000); // 5000 milliseconds = 5 seconds

		// Hide error message after 5 seconds
		setTimeout(function() {
			var errorMessage = document.getElementById('error');
			if (errorMessage) {
				errorMessage.style.display = 'none';
			}
		}, 6000); // 5000 milliseconds = 5 seconds


		document.addEventListener('contextmenu', function(e) {
			e.preventDefault();
		});
	</script>
	<script>
		jQuery(document).ready(function() {
			$("#founder12").click(function() {
				$("#founder_details12").slideToggle("slow");
			});
			$("#inshu_btn").click(function() {
				$("#anshu_details").slideToggle("slow");
			});
			$("#aparna_btn").click(function() {
				$("#aparna_details").slideToggle("slow");
			});
		});

		jQuery(document).ready(function($) {
			$('.popup-gallery').magnificPopup({
				delegate: 'a',
				type: 'image',
				tLoading: 'Loading image #%curr%...',
				mainClass: 'mfp-img-mobile',
				gallery: {
					enabled: true,
					navigateByImgClick: true,
					preload: [0, 1] // Preload previous and next images
				},
				image: {
					tError: '<a href="%url%">The image #%curr%</a> could not be loaded.',
					titleSrc: function(item) {
						return item.el.attr('title') || '';
					}
				}
			});
		});
	</script>


	<!---script section for mail--->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/parsley.js/2.9.2/parsley.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/notify/0.4.2/notify.min.js" integrity="sha512-efUTj3HdSPwWJ9gjfGR71X9cvsrthIA78/Fvd/IN+fttQVy7XWkOAXb295j8B3cmm/kFKVxjiNYzKw9IQJHIuQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.20.0/jquery.validate.min.js" integrity="sha512-WMEKGZ7L5LWgaPeJtw9MBM4i5w5OSBlSjTjCtSnvFJGSVD26gE5+Td12qN5pvWXhuWaWcVwF++F7aqu9cvqP0A==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

	<script>
		// form-validation.js
		document.addEventListener('DOMContentLoaded', function() {
			$('form').parsley();
			$('#email, #name, #lastname, #mobile, #city, #message').keypress(function(e) {
				if (this.value.length === 0 && e.which === 32) e.preventDefault();
			});
			$('input[name="mobile"]').on('input', function() {
				$(this).val($(this).val().replace(/\D/g, '')); // Remove non-digits
				if ($(this).val().length > 10) {
					$(this).val($(this).val().substr(0, 10)); // Limit to 10 digits
				}
			});
		});
	</script>
	<script>
		//ContaCT js*************
		$('#contactForm').on('submit', function(e) {
			// alert('hi');
			e.preventDefault();
			var data = new FormData(this);
			var formAction = $(this);
			var btnAction = $('#ContactBtn');
			var spinAction = $('#contactSpin');

			if ($(formAction).parsley().isValid() == true) {
				$.ajax({
					type: 'POST',
					url: $(formAction).attr('action'),
					data: data,
					cache: false,
					contentType: false,
					processData: false,
					beforeSend: function() {
						$(btnAction).attr("disabled", true);
						$(spinAction).show();
					},
					success: function(res) {
						$(btnAction).removeAttr("disabled");
						$(spinAction).hide();
						console.log(res);
						// alert($.trim(res));
						if ($.trim(res) == 'success') {
							// alert(1);
							// $.notify("Data Submitted", "success");
							$('#contactForm')[0].reset();

							$('#enqmsg').css('display', 'block');

							window.setTimeout(function() {
								$('#enqmsg').css('display', 'none');
							}, 3000);
						} else if ($.trim(res) == 'error') {
							$.notify("Data Not Submitted", "error");
						} else {
							// Handle unexpected response
							console.log("Unexpected response:", res);
						}

					},
					error: function() {
						// window.location.reload();
					}
				});
			}
		});
	</script>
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

	@yield('externaljs')
</body>

</html>