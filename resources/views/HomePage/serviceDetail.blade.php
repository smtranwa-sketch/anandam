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
                  <h2>Tax Consultancy</h2>
               </div> <!-- /.container -->
            </div> <!-- /.overlay -->
         </div> <!-- /.theme-inner-banner -->
   
   
         <!-- 
            =============================================
               Service Details
            ============================================== 
            -->
         <div class="service-details section-spacing">
            <div class="container">
               <div class="row">
                  <div class="col-xl-9 col-lg-8 col-12">
                     <div class="service-content">
                        <img src="{{ asset('assets/images/home/tax.webp') }}" alt="" class="cover-img w-75">
                        <h3 class="main-title">Tax Consulting</h3>
                        <p>
                           Navigating the complexities of taxation can be overwhelming — whether you're an
                           individual, a startup, or a well-established business. At SS Capetal, we offer
                           comprehensive Tax Consultancy services designed to help you stay compliant, minimize
                           liabilities, and make smart financial decisions that support your long-term goals.
                        </p>
                        <p>Our Tax Services Include:</p>
   
                        <div>
                           <h5>Tax Planning & Strategy</h5>
                           <p>Proactive planning to optimize your tax position throughout the year — not just at
                              year-end. We help you legally reduce your tax burden while aligning with your
                              financial goals.</p>
                        </div>
   
                        <div>
                           <h5>Corporate & Business Tax Advisory</h5>
                           <p>Whether you’re a small business or a multinational corporation, we guide you through
                              corporate tax regulations, structure your transactions efficiently, and ensure
                              compliance.</p>
                        </div>
   
                        <div>
                           <h5>Personal Income Tax</h5>
                           <p>Expert support for salaried professionals, entrepreneurs, and high-net-worth
                              individuals. We assist with tax return filing, deductions, exemptions, and more.</p>
                        </div>
   
                        <div>
                           <h5>GST/Indirect Tax Advisory</h5>
                           <p>Guidance on GST registration, compliance, filings, and impact assessment to help you
                              avoid penalties and streamline operations.</p>
                        </div>
   
                        <div>
                           <h5>International Taxation</h5>
                           <p>Advice for individuals and businesses with cross-border operations. Our experts
                              ensure you meet both domestic and international tax obligations.</p>
                        </div>
   
                        <div>
                           <h5>Representation Before Tax Authorities</h5>
                           <p>In case of audits, assessments, or disputes, we represent you before tax authorities
                              to ensure your interests are protected.</p>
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
