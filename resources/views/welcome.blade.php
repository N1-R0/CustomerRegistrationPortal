@extends('layouts.frontend')

@section('content')

 <!-- Start Banner
    ============================================= -->
    <div class="banner-area">
        <div id="bootcarousel" class="carousel content-less text-light top-pad text-dark slide animate_text" data-ride="carousel">

            <!-- Wrapper for slides -->
            <div class="carousel-inner carousel-zoom">
                <div class="item active bg-cover" style="background-image: url({{asset('frontend/assets/img/banner/slide_1.jpg')}});">
                    <div class="box-table">
                        <div class="box-cell shadow dark">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="content">

                                            <h2 data-animation="animated fadeInLeft">Welcome to our customer registration portal</h2>
											<p data-animation="animated slideInLeft" class="">
                                                It's where your journey with us begins, simplifying the process of joining our trusted network of cement distributors and partners.
                                            </p>

                                            <a data-animation="animated fadeInDown" class="btn btn-light border btn-md" href="{{route('register')}}">Register Now</a>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="item bg-cover" style="background-image: url({{asset('frontend/assets/img/banner/slide_2.jpg')}});">
                    <div class="box-table">
                        <div class="box-cell shadow dark">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="content">

                                            <h2 data-animation="animated fadeInLeft">Our state-of-the-art cement manufacturing plants are where the magic happens</h2>

											<p data-animation="animated slideInLeft" class="">
                                                With cutting-edge technology and a commitment to sustainability, we produce high-quality cement products, operating as Sub-Saharan Africa's leading cement company across ten countries.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="item bg-cover" style="background-image: url({{asset('frontend/assets/img/banner/slide_6.jpg')}});">
                    <div class="box-table">
                        <div class="box-cell shadow dark">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="content">

                                            <h2 data-animation="animated fadeInLeft">Discover Unmatched Excellence</h2>
                                            <p data-animation="animated slideInLeft" class="">
                                                Step into a world of unparalleled excellence as we lead the industry with our commitment to quality and innovation. Our advanced facilities and dedicated team ensure that every product supports Africa towards self-reliance and self-sufficiency.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
				<div class="item bg-cover" style="background-image: url({{asset('frontend/assets/img/banner/slide_3.jpg')}});">
                    <div class="box-table">
                        <div class="box-cell shadow dark">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="content">

                                            <h2 data-animation="animated fadeInLeft">Our high-quality products guarantee peak performance.</h2>
                                            <p data-animation="animated slideInLeft" class="">
                                                Embraced by construction professionals and home builders alike, our premium products like Dangote 3X 42.5R, Dangote BlocMaster, and Dangote Falcon have become the preferred choice for building lasting structures.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <!-- End Wrapper for slides -->

            <!-- Left and right controls -->
            <a class="left carousel-control shadow" href="#bootcarousel" data-slide="prev">
                <i class="fa fa-angle-left"></i>
                <span class="sr-only">Previous</span>
            </a>
            <a class="right carousel-control shadow" href="#bootcarousel" data-slide="next">
                <i class="fa fa-angle-right"></i>
                <span class="sr-only">Next</span>
            </a>
        </div>
    </div>
    <!-- End Banner -->
	<br/>
	<br/>
	<div class="about-area default-padding-bottom">
        <div class="container">
            <div class="row">
                <div class="about-items">
                    <div class="col-md-6 about-info">
                        <h2>Welcome ! <span>your gateway to seamless access to our world-class cement products</span></h2>

                        <p>
                            At Dangote Cement, we are committed to producing cement of dependable quality. Our registration portal is designed with your busy schedule in mind. It's your key to hassle-free access to our exceptional products, because when you buy our product, you are not just buying cement, you are also buying a promise of strength.
                        </p>
                        <a class="btn circle btn-theme effect btn-md" href="{{route('register')}}">Register Now</a>
                    </div>
                    <div class="col-md-6 thumb">
                        <div class="thumb">
                            <img src="{{asset('frontend/assets/img/banner/slide_4.jpg')}}" alt="Thumb">

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection