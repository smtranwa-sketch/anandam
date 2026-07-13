@extends('layouts.webSite')
@section('title')
@section('content')
<div id="smooth-wrapper">
    <div id="smooth-content">

       <main>
		 <!-- 
			=============================================
				Theme Inner Banner
			============================================== 
			-->
            <div class="theme-inner-banner section-spacing" style="height: 400px;">
                <div class="overlay" style="height: 400px;">
                    <div class="container">
                        <h2>EXLUSIVE DEALS</h2>
                    </div> <!-- /.container -->
                </div> <!-- /.overlay -->
            </div> <!-- /.theme-inner-banner -->
    
    
            <!-- 
                =============================================
                    Our Solution
                ============================================== 
                -->
            <div class="container-fluid my-5">
                <div class="row justify-content-center">
                    <div class="col-12">
                        <div class="p-4 border rounded-3 shadow-sm bg-light text-center">
    
                            <p class="mb-2 fw-bold text-dark">
                                Handpicked financial opportunities, reserved for SS CAPITAL clients.
                            </p>
                            <p class="mb-2 fw-bold text-dark">
                                Gain access to exclusive investment deals, tailored for forward-thinking investors.
                            </p>
                            <p class="mb-2 fw-bold text-dark">
                                Each offer is thoroughly evaluated for growth, stability, and strategic value.
                            </p>
                            <p class="mb-0 fw-bold text-dark">
                                Private. Limited. Impactful.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
    
    
    
    
    
            <div class="text-center my-5">
                <h2>Our Best Deals</h2>
            </div>
    
    
    
    
    
            <div class="about-company section-spacing">
                <div class="container">
    
                    <!-- Prime Commercial Property (Image Left / Text Right) -->
                    <div class="row align-items-start" style="margin-top: 150px;">
                        <div class="col-lg-6 col-12">
                            <div class="image-container">
                                <img src="{{ asset('assets/images/home/deals/1.jpg') }}" alt="Blue Garage Door Builder Floor"  
                                    class="img-fluid shadow" style="height: 400px; width:500px;">
                            </div>
                        </div>
                        <div class="col-lg-6 col-12 mt-3">
                            <div class="px-4 text-start">
                                <h3 class="fw-bold">Prime Commercial Property</h3>
                                <p><strong>Location:</strong> Amar Colony, Lajpat Nagar-IV, New Delhi</p>
                                <p><strong>Type:</strong> 100% Commercial | Freehold Property</p>
                                <p><strong>Map Approved:</strong> Yes</p>
    
                                <h4 class="fw-bold mt-3">Property Highlights:</h4>
                                <ul class="ps-3">
                                    <li>Leased to a Reputed MNC</li>
                                    <li>Long-Term Lease: 12 Years</li>
                                    <li>Monthly Rental Income: ₹1.25 Lakh</li>
                                    <li>Investment Value: ₹2.75 Crore</li>
                                </ul>
                                <a href="{{ route('contact') }}"> <button class="theme-button-one my-3">Contact Us</button></a>
                            </div>
                        </div>
                    </div>
    
                    <!-- Grass Lawn Builder Floor (Image Right / Text Left) -->
                    <div class="row align-items-start flex-row-reverse" style="margin-top: 150px;">
                       <div class="col-lg-6 col-12">
                            <div class="image-container">
                                <img src="{{ asset('assets/images/home/deals/2.jpg') }}" alt="Blue Garage Door Builder Floor"
                                    class="img-fluid shadow"  style="height: 400px; width:500px;">
                            </div>
                        </div>
                        <div class="col-lg-6 col-12 mt-3">
                            <div class="px-4 text-start">
                                <h3 class="fw-bold">Grass Lawn – Newly Built Builder Floor with Terrace</h3>
                                <p><strong>Location:</strong> E Block, Amar Colony, Lajpat Nagar-IV, New Delhi</p>
                                <p><strong>Type:</strong> Residential | Newly Constructed</p>
    
                                <h4 class="fw-bold mt-3">Property Highlights:</h4>
                                <ul class="ps-3">
                                    <li>3rd Floor with Exclusive Terrace Access</li>
                                    <li>Newly Built with Modern Construction</li>
                                    <li>Prime Location in E Block, Amar Colony</li>
                                </ul>
                                <p>This premium builder floor offers a perfect blend of contemporary design and strategic
                                    location. Ideal for end-users or investors looking for a ready-to-move property in one
                                    of South Delhi’s most sought-after neighborhoods.</p>
                                <a href="{{ route('contact') }}"> <button class="theme-button-one my-3">Contact Us</button></a>
                            </div>
                        </div>
                    </div>
    
                    <!-- Villa 1 BHK (Image Left / Text Right) -->
                    <div class="row align-items-start" style="margin-top: 150px;">
                       <div class="col-lg-6 col-12">
                            <div class="image-container">
                                <img src="{{ asset('assets/images/home/deals/3.jpg') }}" alt="Blue Garage Door Builder Floor"
                                    class="img-fluid shadow"  style="height: 400px; width:500px;">
                            </div>
                        </div>
                        <div class="col-lg-6 col-12">
                            <div class="px-4 text-start mt-3">
                                <h3 class="fw-bold">Villa – Ready-to-Move 1 BHK Builder Floor</h3>
                                <p><strong>Location:</strong> E Block, Amar Colony, Lajpat Nagar-IV, New Delhi</p>
                                <p><strong>Type:</strong> Residential | Map Approved | With Lift Access</p>
    
                                <h4 class="fw-bold mt-3">Property Highlights:</h4>
                                <ul class="ps-3">
                                    <li>4th Floor Unit with 1 Spacious Bedroom</li>
                                    <li>Ready to Move-In</li>
                                    <li>Lift Facility Available</li>
                                    <li>Map Approved Construction</li>
                                    <li>Prime South Delhi Location</li>
                                </ul>
                                <p><strong>Price:</strong> ₹2.46 Crore (Final Price – Non-Negotiable)</p>
                                <p>A rare offering in the heart of Amar Colony, this fully approved 1 BHK unit on the 4th
                                    floor is perfect for individuals or couples seeking comfort, convenience, and long-term
                                    value in a prestigious neighborhood.</p>
                                <a href="{{ route('contact') }}"> <button class="theme-button-one my-3">Contact Us</button></a>
                            </div>
                        </div>
                    </div>
    
                    <!-- Blue Garage Door Builder Floor (Image Right / Text Left) -->
                    <div class="row align-items-start flex-row-reverse" style="margin-top: 150px;">
                        <div class="col-lg-6 col-12">
                            <div class="image-container">
                                <img src="{{ asset('assets/images/home/deals/4.jpg') }}" alt="Blue Garage Door Builder Floor"
                                    class="img-fluid shadow"  style="height: 400px; width:500px;">
                            </div>
                        </div>
                        <div class="col-lg-6 col-12 mt-3">
                            <div class="px-4 text-start">
                                <h3 class="fw-bold">Blue Garage Door – Freehold Builder Floor in Prime South Delhi</h3>
                                <p><strong>Location:</strong> D Block, Amar Colony, Lajpat Nagar-IV, New Delhi</p>
                                <p><strong>Type:</strong> Residential | Freehold | Map Approved</p>
    
                                <h4 class="fw-bold mt-3">Property Highlights:</h4>
                                <ul class="ps-3">
                                    <li>2nd Floor Unit</li>
                                    <li>Freehold Ownership</li>
                                    <li>Map Approved Construction</li>
                                    <li>Ready to Move-In</li>
                                    <li>Situated in a Well-Connected, Desirable Neighborhood</li>
                                </ul>
                                <p><strong>Price:</strong> ₹1.20 Crore (Final Price – Non-Negotiable)</p>
                                <p>This ready-to-move, freehold property offers a secure and hassle-free investment in the
                                    heart of South Delhi. Ideal for both end-users and investors looking for long-term
                                    appreciation and immediate usability.</p>
                                <a href="{{ route('contact') }}"> <button class="theme-button-one my-3">Contact Us</button></a>
                            </div>
                        </div>
                    </div>
    
                </div> <!-- /.container -->
            </div> <!-- /.about-company -->
    
    
    
   
   
    </div>
 </div>

@endsection
