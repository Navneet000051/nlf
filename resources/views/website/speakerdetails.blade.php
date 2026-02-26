@extends('website.websitelayout.master')
@section('content')
<style>
  
    .speakerdetailsdescription span ,.speakerdetailsdescription p ,.speakerdetailsdescription h1 ,.speakerdetailsdescription h2 ,.speakerdetailsdescription h3 ,.speakerdetailsdescription h4 ,.speakerdetailsdescription h5 ,.speakerdetailsdescription h6{
    font-size: 19px !important;
    text-align: justify ! important;
    color: #fff !important;
	font-family: 'Lora', sans-serif !important;
    }
</style>
<!--=====Festival Mentor Start =======-->
<div class="hero10-section-area mentor_bg_clr">
    <div class="container" data-aos="fade-in" data-aos-duration="900">
        <div class="row pt-3">
            <div class="col-lg-3 border">
                <div class="team7-section-area py-2">
                    <div class="team-slider-area7">
                        <div class="team-widget-boxarea">
                            <div class="img1 image-anime mentor_img">
                                <img src="{{asset('storage/'.$speakerdetail->image)}}" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-9 py-lg-0 py-3 border speakerdetailsdescription">

                <div class="hero6-header padding_left_space pt-1">
                    <p>{{$speakerdetail->name}} </p>
                </div>
                <p class="text-white about-paragraph pt-2 pb-3 padding_left_space" style="text-align: justify;">{!! $speakerdetail->description !!}</p>
            </div>
        </div>
        <div class="hero3-section-area py-5">
            <div class="hero3-header">
                <div class="btn-area1 text-center">
                    <a href="{{ route('speakers') }}" class="vl-btn3 btn2">All Speakers</a>
                </div>
            </div>
        </div>
    </div>
</div>
<!--===== end =======-->
@endsection