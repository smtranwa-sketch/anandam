@extends('layouts.webSite')
@section('title')
@section('content')
<div id="smooth-wrapper">
    <div id="smooth-content">

       <main>
        <div class="theme-inner-banner section-spacing">
			<div class="overlay">
				<div class="container">
					<h2>INVESTMENT ADVISORY</h2>
				</div> <!-- /.container -->
			</div> <!-- /.overlay -->
		</div> <!-- /.theme-inner-banner -->


		<div class="service-details section-spacing">
	<div class="container">
		<div class="row">
			<div class="col-xl-9 col-lg-8 col-12">
				<div class="service-content">
					<img src="{{ asset('assets/images/home/invest.webp') }}" alt="" class="cover-img">
					<h3 class="main-title">Investment Advisory</h3>
					<p>
						We offer personalized Investment Advisory services designed to help individuals and businesses make informed, tax-efficient, and growth-oriented investment decisions.
					</p>
					<p>
						We take a holistic approach — understanding your financial goals, risk appetite, and tax situation — to create an investment strategy that delivers long-term value. Whether you're planning for retirement, wealth creation, business expansion, or capital preservation, we provide expert guidance every step of the way.
					</p>
					<p>Our Investment Advisory Services Include:</p>

					<div>
						<h5>Personalized Investment Planning</h5>
						<p>Tailored strategies based on your financial goals, timeline, income level, and future aspirations — with a strong focus on risk-adjusted returns.</p>
					</div>

					<div>
						<h5>Portfolio Management & Diversification</h5>
						<p>We build and manage diversified portfolios across asset classes such as equities, bonds, mutual funds, real estate, and alternative investments to minimize risk and maximize performance.</p>
					</div>

					<div>
						<h5>Tax-Efficient Investing</h5>
						<p>Structuring your investments to reduce tax liability, optimize post-tax returns, and comply with applicable tax regulations.</p>
					</div>

					<div>
						<h5>Retirement & Wealth Planning</h5>
						<p>Helping you build a secure financial future through retirement-focused investments, wealth transfer strategies, and legacy planning.</p>
					</div>

					<div>
						<h5>Business Investment Advisory</h5>
						<p>Assisting businesses in identifying high-return investment opportunities, analyzing financial viability, and aligning investments with business goals.</p>
					</div>

					<div>
						<h5>Market Analysis & Research</h5>
						<p>Providing data-driven insights and in-depth market research to support smarter, evidence-based investment decisions.</p>
					</div>

					<div>
						<h5>Regulatory Compliance & Risk Management</h5>
						<p>Ensuring your investments comply with legal requirements and are aligned with your risk profile and regulatory obligations.</p>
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
