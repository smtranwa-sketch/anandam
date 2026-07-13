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
                <img src="{{ asset('assets/images/background/4.webp') }}" class="jarallax-img" alt="">
                <div class="container relative z-index-1000">
                    <div class="row align-items-center">
                        <div class="col-lg-6">
                            <div class="subtitle s2 bg-color text-light wow fadeInUp mb-2">Service Reach</div>
                            <h1>Area We Serve</h1>
                            <ul class="crumb">
                                <li><a href="{{ url('/') }}">Home</a></li>
                                <li class="active">Area We Serve</li>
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
                <a href="contact.html">
                    <img src="{{ asset('assets/images/svg/phone-calling-svgrepo-com.svg') }}" class="border-white-6 fs-30 bg-color w-80px p-3 mb20 circle absolute abs-center sm-hide" alt="">
                </a>
            </div>

            <section>
                <div class="container">

                    <div class="row g-4">
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="relative">
                                <a href="#" class="rounded-1 hover p-4 py-3 border-gray de-flex align-items-center justify-content-start">
                                    <i class="fa fa-location-dot hover-bounce fs-40 id-color me-4"></i>
                                    <h4 class="fs-18 m-0">Los Angeles</h4>
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="relative">
                                <a href="#" class="rounded-1 hover p-4 py-3 border-gray de-flex align-items-center justify-content-start">
                                    <i class="fa fa-location-dot hover-bounce fs-40 id-color me-4"></i>
                                    <h4 class="fs-18 m-0">Pasadena</h4>
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="relative">
                                <a href="#" class="rounded-1 hover p-4 py-3 border-gray de-flex align-items-center justify-content-start">
                                    <i class="fa fa-location-dot hover-bounce fs-40 id-color me-4"></i>
                                    <h4 class="fs-18 m-0">Burbank</h4>
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="relative">
                                <a href="#" class="rounded-1 hover p-4 py-3 border-gray de-flex align-items-center justify-content-start">
                                    <i class="fa fa-location-dot hover-bounce fs-40 id-color me-4"></i>
                                    <h4 class="fs-18 m-0">Glendale</h4>
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="relative">
                                <a href="#" class="rounded-1 hover p-4 py-3 border-gray de-flex align-items-center justify-content-start">
                                    <i class="fa fa-location-dot hover-bounce fs-40 id-color me-4"></i>
                                    <h4 class="fs-18 m-0">Santa Monica</h4>
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="relative">
                                <a href="#" class="rounded-1 hover p-4 py-3 border-gray de-flex align-items-center justify-content-start">
                                    <i class="fa fa-location-dot hover-bounce fs-40 id-color me-4"></i>
                                    <h4 class="fs-18 m-0">Beverly Hills</h4>
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="relative">
                                <a href="#" class="rounded-1 hover p-4 py-3 border-gray de-flex align-items-center justify-content-start">
                                    <i class="fa fa-location-dot hover-bounce fs-40 id-color me-4"></i>
                                    <h4 class="fs-18 m-0">Long Beach</h4>
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="relative">
                                <a href="#" class="rounded-1 hover p-4 py-3 border-gray de-flex align-items-center justify-content-start">
                                    <i class="fa fa-location-dot hover-bounce fs-40 id-color me-4"></i>
                                    <h4 class="fs-18 m-0">Torrance</h4>
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="relative">
                                <a href="#" class="rounded-1 hover p-4 py-3 border-gray de-flex align-items-center justify-content-start">
                                    <i class="fa fa-location-dot hover-bounce fs-40 id-color me-4"></i>
                                    <h4 class="fs-18 m-0">Anaheim</h4>
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="relative">
                                <a href="#" class="rounded-1 hover p-4 py-3 border-gray de-flex align-items-center justify-content-start">
                                    <i class="fa fa-location-dot hover-bounce fs-40 id-color me-4"></i>
                                    <h4 class="fs-18 m-0">Santa Monica</h4>
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="relative">
                                <a href="#" class="rounded-1 hover p-4 py-3 border-gray de-flex align-items-center justify-content-start">
                                    <i class="fa fa-location-dot hover-bounce fs-40 id-color me-4"></i>
                                    <h4 class="fs-18 m-0">Irvine</h4>
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="relative">
                                <a href="#" class="rounded-1 hover p-4 py-3 border-gray de-flex align-items-center justify-content-start">
                                    <i class="fa fa-location-dot hover-bounce fs-40 id-color me-4"></i>
                                    <h4 class="fs-18 m-0">Huntington Beach</h4>
                                </a>
                            </div>
                        </div>


                    </div>
                </div>
            </section>
           
            
        </div>

    </div>
 </div>
 @endsection
