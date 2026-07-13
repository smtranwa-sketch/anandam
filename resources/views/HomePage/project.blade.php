@extends('layouts.webSite')
@section('title')
@section('content')
<div id="smooth-wrapper">
    <div id="smooth-content">
       <main>
		<div class="no-bottom no-top" id="content">
            <div id="top"></div>
            <!-- section begin -->
            <section id="subheader" class="jarallax text-light">
                <img src="{{ asset('assets/images/background/11.webp') }}" class="jarallax-img" alt="">
                <div class="container relative z-index-1000">
                    <div class="row align-items-center">
                        <div class="col-lg-6">
                            <div class="subtitle s2 bg-color text-light wow fadeInUp mb-2">Discover</div>
                            <h1>Our Projects</h1>
                            <ul class="crumb">
                                <li><a href="{{ url('/') }}">Home</a></li>
                                <li class="active">Projects</li>
                            </ul>
                        </div>
                        <div class="col-lg-6 text-lg-end">
                            <div class="fs-20 fw-600 no-bottom sm-hide">Air Conditioning and Heating Specialists</div>
                        </div>
                    </div>
                </div>
                <div class="de-overlay"></div>
            </section>
            <!-- section close -->

            <div class="bg-color relative z-index-1000 mt-40 mb40">
                <div class="border-white-6 text-center bg-color text-white w-84px h-80px p-3 circle absolute abs-center sm-hide">
                    <i class="icofont-image fs-36"></i>
                </div>
            </div>
            <section>
                <div class="container">
                    <div class="row g-4">
                        <div class="col-lg-4 text-center">
                            <a href="project-single.html" class="d-block hover">
                                <div class="relative overflow-hidden rounded-20px">
                                    <div class="absolute start-0 w-100 abs-middle fs-36 text-white text-center">
                                        <i class="icofont-plus hover-scale-in-3"></i>
                                    </div>
                                    <img src="{{ asset('assets/images/projects/1.jpg') }}" class="img-fluid hover-scale-1-2" alt="">
                                </div>
                            </a>
                            <h4 class="mt-3 mb-0">Home HVAC Solution</h4>
                            <p class="mb-2">New York, USA</p>
                        </div>

                        <div class="col-lg-4 text-center">
                            <a href="project-single.html" class="d-block hover">
                                <div class="relative overflow-hidden rounded-20px">
                                    <div class="absolute start-0 w-100 abs-middle fs-36 text-white text-center">
                                        <i class="icofont-plus hover-scale-in-3"></i>
                                    </div>
                                    <img src="{{ asset('assets/images/projects/2.jpg') }}" class="img-fluid hover-scale-1-2" alt="">
                                </div>
                            </a>
                            <h4 class="mt-3 mb-0">Office HVAC Solution</h4>
                            <p class="mb-2">New York, USA</p>
                        </div>

                        <div class="col-lg-4 text-center">
                            <a href="project-single.html" class="d-block hover">
                                <div class="relative overflow-hidden rounded-20px">
                                    <div class="absolute start-0 w-100 abs-middle fs-36 text-white text-center">
                                        <i class="icofont-plus hover-scale-in-3"></i>
                                    </div>
                                    <img src="{{ asset('assets/images/projects/3.jpg') }}" class="img-fluid hover-scale-1-2" alt="">
                                </div>
                            </a>
                            <h4 class="mt-3 mb-0">Shop HVAC Solution</h4>
                            <p class="mb-2">New York, USA</p>
                        </div>

                        <div class="col-lg-4 text-center">
                            <a href="project-single.html" class="d-block hover">
                                <div class="relative overflow-hidden rounded-20px">
                                    <div class="absolute start-0 w-100 abs-middle fs-36 text-white text-center">
                                        <i class="icofont-plus hover-scale-in-3"></i>
                                    </div>
                                    <img src="{{ asset('assets/images/projects/4.jpg') }}" class="img-fluid hover-scale-1-2" alt="">
                                </div>
                            </a>
                            <h4 class="mt-3 mb-0">Healthcare HVAC Solution</h4>
                            <p class="mb-2">New York, USA</p>
                        </div>

                        <div class="col-lg-4 text-center">
                            <a href="project-single.html" class="d-block hover">
                                <div class="relative overflow-hidden rounded-20px">
                                    <div class="absolute start-0 w-100 abs-middle fs-36 text-white text-center">
                                        <i class="icofont-plus hover-scale-in-3"></i>
                                    </div>
                                    <img src="{{ asset('assets/images/projects/5.jpg') }}" class="img-fluid hover-scale-1-2" alt="">
                                </div>
                            </a>
                            <h4 class="mt-3 mb-0">Restaurant HVAC Solution</h4>
                            <p class="mb-2">New York, USA</p>
                        </div>

                        <div class="col-lg-4 text-center">
                            <a href="project-single.html" class="d-block hover">
                                <div class="relative overflow-hidden rounded-20px">
                                    <div class="absolute start-0 w-100 abs-middle fs-36 text-white text-center">
                                        <i class="icofont-plus hover-scale-in-3"></i>
                                    </div>
                                    <img src="{{ asset('assets/images/projects/6.jpg') }}" class="img-fluid hover-scale-1-2" alt="">
                                </div>
                            </a>
                            <h4 class="mt-3 mb-0">School HVAC Solution</h4>
                            <p class="mb-2">New York, USA</p>
                        </div>
                    </div>
                </div>
            </section>
        </div>
	</main>
    </div>
 </div>
 @endsection
