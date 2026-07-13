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
            <div class="theme-inner-banner section-spacing">
                <div class="overlay">
                    <div class="container">
                        <h2>VIRTUAL OFFICE SERVICE</h2>
                    </div> <!-- /.container -->
                </div> <!-- /.overlay -->
            </div> <!-- /.theme-inner-banner -->
    
    
            <div class="service-details section-spacing">
        <div class="container">
            <div class="row">
                <div class="col-xl-9 col-lg-8 col-12">
                    <div class="service-content">
                        <img src="{{ asset('assets/images/home/vertual.webp') }}" alt="" class="cover-img w-75">
                        <h3 class="main-title">Virtual Office Service</h3>
                        <p>
                            In today’s fast-moving business environment, flexibility and professionalism are key. At SS Capitel, our Virtual Office Service provides businesses, freelancers, and entrepreneurs with a prestigious business address and essential office Services — without the cost and commitment of a physical office.
                        </p>
                        <p>
                            Whether you're a startup looking to establish a presence, an international company entering a new market, or a growing business optimizing operations, our Virtual Office service offers the perfect blend of convenience, compliance, and credibility.
                        </p>
                        <p>Our Virtual Office Services Include:</p>
    
                        <div>
                            <h5>Premium Business Address</h5>
                            <p>Use a prestigious commercial address for your business correspondence, marketing materials, and legal registration — enhancing your brand image and trustworthiness.</p>
                        </div>
    
                        <div>
                            <h5>Mail Handling & Forwarding</h5>
                            <p>Secure receipt, storage, and forwarding of all your business mail and packages according to your preferences.</p>
                        </div>
    
                        <div>
                            <h5>Dedicated Phone Number & Call Handling</h5>
                            <p>Professional call answering and forwarding services to ensure you never miss a business opportunity.</p>
                        </div>
    
                        <div>
                            <h5>Document Management & Scanning</h5>
                            <p>Digital access to important physical documents — scanned, stored, and sent securely to your inbox.</p>
                        </div>
    
                        <div>
                            <h5>Meeting Room Access (On Demand)</h5>
                            <p>Access to fully equipped meeting rooms or workspace when you need to host clients or conduct team meetings.</p>
                        </div>
    
                        <div>
                            <h5>Company Registration Support</h5>
                            <p>Assistance with using your virtual office address for business or tax registration purposes, including government and GST compliance.</p>
                        </div>
    
                        <div>
                            <h5>Add-on Business & Tax Services</h5>
                            <p>Seamlessly integrate your virtual office setup with our investment advisory, tax planning, and business management Services.</p>
                        </div>
                    </div> <!-- /.service-content -->
                </div> <!-- /.col- -->
    
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-8 col-12 theme-sidebar-one">
                    <div class="sidebar-box sidebar-contact">
                        <h5 class="title">Contact Form</h5>
                        <form action="#">
                            <input type="text" placeholder="Name">
                            <input type="email" placeholder="Email">
                            <textarea placeholder="Message"></textarea>
                            <button class="theme-button-one">SUBMIT</button>
                        </form>
                    </div> <!-- /.sidebar-contact -->
                </div> <!-- /.theme-sidebar-one -->
            </div> <!-- /.row -->
        </div> <!-- /.container -->
    </div> <!-- /.service-details -->
    
    

   
   
    </div>
 </div>

@endsection
