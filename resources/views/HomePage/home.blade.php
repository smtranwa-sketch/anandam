@extends('layouts.webSite')
@section('title')
@section('content')
    <!-- ================> Banner section start here <================== -->
    <section id="home" class="banner banner--overlay" style="background-image: url('assets/images/about/4.jpg')" >
        <div class="container">
            <div class="banner__wrapper">
                <div class="banner__content text-center" data-aos="zoom-in" data-aos-duration="900">
                     <h1 style="
            font-size: 42px;
            font-weight: 700;
            line-height: 1.3;
            margin-bottom: 20px;
        ">
          Build Teams That Don’t Just Perform —  
          
            They Dominate
       
        </h1>

        <h3 style="
            font-size: 22px;
            font-weight: 400;
            color: #f1f1f1;
            line-height: 1.8;
            margin-bottom: 10px;
        ">
          Psychology-backed training that transforms mindsets, strengthens leadership,  
          and drives measurable, lasting results across your organization.
        </h3>
                    <!-- <div class="banner__bottom">
                            <ul class="countdown justify-content-center" data-date="July 25, 2023 21:14:01" id="countdown">
                                <li class="countdown__item">
                                    <h3 class="countdown__number color--theme-color countdown__number-days">99</h3>
                                    <p class="countdown__text">Days</p>
                                </li>
                                <li class="countdown__item">
                                    <h3 class="countdown__number color--theme-color countdown__number-hours">18</h3>
                                    <p class="countdown__text">Hours</p>
                                </li>
                                <li class="countdown__item">
                                    <h3 class="countdown__number color--theme-color countdown__number-minutes">44</h3>
                                    <p class="countdown__text">Min</p>
                                </li>
                                <li class="countdown__item">
                                    <h3 class="countdown__number color--theme-color countdown__number-seconds">36</h3>
                                    <p class="countdown__text">Sec</p>
                                </li>
                            </ul>
        </div> -->
                    <a href="#" class="default-btn move-right"><span>Set Schedule <i
                                class="fa-solid fa-arrow-right"></i></span> </a>
                </div>
            </div>
        </div>
    </section> 





   

    <!-- ================> Banner section end here <================== -->




    <!-- ================> Register section start here <================== -->
    <div class="register register--uplifted" data-aos="fade-up" data-aos-duration="900">
        <div class="container">
            <div class="register__wrapper">
                <form action="#" class="register__form">
                    <div class="row g-4 align-items-center">
                        <div class="col-lg-3 col-sm-6">
                            <input type="text" class="form-control" placeholder="First Name">
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <input type="text" class="form-control" placeholder="Last Name">
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <input type="email" class="form-control" placeholder="example@gmail.com">
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <a href="" class="default-btn  default-btn--secondary move-right" style="width:100% ; text-align:center;"><span>Register
                                    <i class="fa-solid fa-arrow-right"></i></span></a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- ================> Register section end here <================== -->




    <!-- ================> About section start here <================== -->
    <section class="about padding-top padding-bottom">
        <div class="container">
            <div class="about__wrapper">
                <div class="row g-5">
                    <div class="col-lg-4">
                        <div class="about__thumb" data-aos="fade-up" data-aos-duration="1500" sty>
                            <img src="{{ asset('assets/images/about/2.jpg') }}" alt="About Image" width="350px" height="400px" style="border-radius:14px;object-fit:cover;height:400px;">
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="about__content" data-aos="fade-up" data-aos-duration="2000">
                            <!-- <p class="subtitle">About</p> -->
                            <h2 class="subtitle"> About Us</h2>
                            <p class="block mt-4">At Anandam Mindset Solutions, we believe that true organizational success begins with growth
                                that requires a mindset shift. Anandam Mindset Solutions Founded by Roli Shukla, a
                                postgraduate in psychology with UGC-NET qualification and extensive experience as a
                                university professor in Psychology & Behavioral Sciences.
                                With a proven track record of conducting impactful training sessions for prestigious
                                organizations including Delhi Police, CRPF, BSF,
                                government institutes, leading corporates, MBA colleges, we understand the unique challenges
                                that professionals face in today's fast-paced environment. Our approach goes beyond
                                traditional training; we create transformative experiences that deliver measurable results.
                                What sets us apart is our unique blend of academic rigor, corporate insight, and practical
                                application. Every program is carefully designed to address real-world challenges, combining
                                psychological principles with interactive methodologies. We don't just teach concepts; we
                                facilitate lasting behavioral change that drives organizational performance.
                            </p>

                            <!-- <div class="about__content-feature">
                                    <h5>Event Features</h5>
                                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Animi odio iusto atque
                                        reiciendis iure consequatur quidem sapiente deleniti, exercitationem cumque aperiam
                                        vel provident sunt magni, ad facilis voluptatum nulla deserunt?</p>

                                    <div class="btn-group">
                                        <a href="#" class="default-btn default-btn--secondary move-top"><span>Get
                                                Ticket</span> </a>
                                    </div>
                                </div> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ================> About section end here <================== -->




    <!-- ================> feature section start here <================== -->
    <!-- <section class="feature padding-top padding-bottom bg--white" id="feature">
        <div class="container">
            <div class="section-header text-center" data-aos="fade-up" data-aos-duration="900">
                <!-- <p class="subtitle">Features</p> -->
                <!-- <h2> Our Unique Approach</h2>
            </div>

            <div class="feature__wrapper">
                <div class="row g-4">
                    <div class="col-lg-3 col-sm-6">
                        <div class="feature__item" data-aos="fade-up" data-aos-duration="900">
                            <div class="feature__item-inner">
                                <div class="feature__item-thumb">
                                    <div class="icon">
                                        <i class="fa-solid fa-microphone"></i>
                                    </div>
                                </div>
                                <div class="feature__item-content text-center">
                                    <h4> Built For You, Not From a Template</h4>
                                    <div class="feature__item-text">
                                        <p>Your team has unique challenges. We assess your specific needs first, then design
                                            training that solves YOUR problems—not someone else's. Every session is tailored
                                            to your industry, culture, and goals.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="feature__item" data-aos="fade-up" data-aos-duration="900" data-aos-delay="100">
                            <div class="feature__item-inner">
                                <div class="feature__item-thumb">
                                    <div class="icon">
                                        <i class="fa-solid fa-boxes-stacked"></i>
                                    </div>
                                </div>
                                <div class="feature__item-content text-center">
                                    <h4> Real Results, Not Just Feel-Good Sessions
                                    </h4>
                                    <div class="feature__item-text">
                                        <p>We don't do training for training's sake. Every program has clear objectives:
                                            better communication, stronger leadership, higher productivity. We track
                                            progress and ensure the change sticks long after the session ends.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="feature__item" data-aos="fade-up" data-aos-duration="900" data-aos-delay="200">
                            <div class="feature__item-inner">
                                <div class="feature__item-thumb">
                                    <div class="icon">
                                        <i class="fa-solid fa-puzzle-piece"></i>
                                    </div>
                                </div>
                                <div class="feature__item-content text-center">
                                    <h4> Psychology That Works in the Real World
                                    </h4>
                                    <div class="feature__item-text">
                                        <p>Led by a UGC-NET qualified psychologist with university teaching experience, we
                                            blend proven psychological principles with practical business applications. No
                                            theory without practice. No jargon without clarity.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="feature__item" data-aos="fade-up" data-aos-duration="900" data-aos-delay="300">
                            <div class="feature__item-inner">
                                <div class="feature__item-thumb">
                                    <div class="icon">
                                        <i class="fa-solid fa-award"></i>
                                    </div>
                                </div>
                                <div class="feature__item-content text-center">
                                    <h4> Learn By Doing, Not Just Listening
                                    </h4>
                                    <div class="feature__item-text">
                                        <p>No boring lectures or endless PowerPoints. Our sessions use roleplays, real case
                                            studies, storytelling, and live feedback. Participants practice skills in
                                            real-time and leave ready to apply them immediately.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
    <!-- </section>  -->




    <section class="feature padding-top padding-bottom bg--white" id="feature">
    <div class="container">
        <div class="section-header text-center" data-aos="fade-up" data-aos-duration="900">
            <h2 style="color:#ef833a;">Our Unique Approach</h2>
        </div>

        <div class="feature__wrapper">
            <div class="row g-4">

                <!-- Feature Item 1 -->
                <div class="col-lg-3 col-sm-6">
                    <div class="feature__item" data-aos="fade-up" data-aos-duration="900">
                        <div class="feature__item-inner" 
                             style="padding: 25px; border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.1); height: 400px; display: flex; flex-direction: column; justify-content: space-between;">
                            
                            <div>
                                <div class="feature__item-thumb text-center mb-3">
                                    <div class="icon" style="font-size: 36px;">
                                        <i class="fa-solid fa-microphone"></i>
                                    </div>
                                </div>
                                <div class="feature__item-content text-center">
                                    <h4 style="color: #ef833a; margin-bottom: 12px;">Built For You, Not From a Template</h4>
                                    <div class="feature__item-text" style=" line-height: 1.7; max-height: 120px; overflow: hidden;">
                                        <p>Your team has unique challenges. We assess your specific needs first, then design
                                        ...</p>
                                    </div>
                                </div>
                            </div>

                            <div class="text-center mt-3">
                                <button class="read-more-btn" style="background-color: #ef833a; color:white; border: none; padding: 8px 12px; border-radius: 6px; cursor: pointer;">
                                    Read More
                                </button>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Feature Item 2 -->
                <div class="col-lg-3 col-sm-6">
                    <div class="feature__item" data-aos="fade-up" data-aos-duration="900" data-aos-delay="100">
                        <div class="feature__item-inner" 
                             style="padding: 25px; border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.1); height: 400px; display: flex; flex-direction: column; justify-content: space-between;">
                            
                            <div>
                                <div class="feature__item-thumb text-center mb-3">
                                    <div class="icon" style="font-size: 36px;">
                                        <i class="fa-solid fa-boxes-stacked"></i>
                                    </div>
                                </div>
                                <div class="feature__item-content text-center">
                                    <h4 style="color:#ef833a; margin-bottom: 12px;">Real Results, Not Just Feel-Good Sessions</h4>
                                    <div class="feature__item-text" style=" line-height: 1.7; max-height: 120px; overflow: hidden;">
                                        <p>We don't do training for training's sake. Every program has clear objectives...</p>
                                    </div>
                                </div>
                            </div>

                            <div class="text-center mt-3">
                                <button class="read-more-btn" style="background-color:#ef833a; color:white; border: none; padding: 8px 12px; border-radius: 6px; cursor: pointer;">
                                    Read More
                                </button>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Feature Item 3 -->
                <div class="col-lg-3 col-sm-6">
                    <div class="feature__item" data-aos="fade-up" data-aos-duration="900" data-aos-delay="200">
                        <div class="feature__item-inner" 
                             style="padding: 25px; border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.1); height: 400px; display: flex; flex-direction: column; justify-content: space-between;">
                            
                            <div>
                                <div class="feature__item-thumb text-center mb-3">
                                    <div class="icon" style="font-size: 36px; ">
                                        <i class="fa-solid fa-puzzle-piece"></i>
                                    </div>
                                </div>
                                <div class="feature__item-content text-center">
                                    <h4 style="color:#ef833a; margin-bottom: 12px;">Psychology That Works in the Real World</h4>
                                    <div class="feature__item-text" style=" line-height: 1.7; max-height: 120px; overflow: hidden;">
                                        <p>Led by a UGC-NET qualified psychologist with university teaching experience...</p>
                                    </div>
                                </div>
                            </div>

                            <div class="text-center mt-3">
                                <button class="read-more-btn" style="background-color:#ef833a; color:white; border: none; padding: 8px 12px; border-radius: 6px; cursor: pointer;">
                                    Read More
                                </button>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Feature Item 4 -->
                <div class="col-lg-3 col-sm-6">
                    <div class="feature__item" data-aos="fade-up" data-aos-duration="900" data-aos-delay="300">
                        <div class="feature__item-inner" 
                             style="padding: 25px; border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.1); height: 400px; display: flex; flex-direction: column; justify-content: space-between;">
                            
                            <div>
                                <div class="feature__item-thumb text-center mb-3">
                                    <div class="icon" style="font-size: 36px;">
                                        <i class="fa-solid fa-award"></i>
                                    </div>
                                </div>
                                <div class="feature__item-content text-center">
                                    <h4 style="color:#ef833a; margin-bottom: 12px;">Learn By Doing, Not Just Listening</h4>
                                    <div class="feature__item-text" style="line-height: 1.7; max-height: 120px; overflow: hidden;">
                                        <p>No boring lectures or endless PowerPoints. Our sessions use roleplays, real case...</p>
                                    </div>
                                </div>
                            </div>

                            <div class="text-center mt-3">
                                <button class="read-more-btn" style="background-color:#ef833a; color:white; border: none; padding: 8px 12px; border-radius: 6px; cursor: pointer;">
                                    Read More
                                </button>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- JS for Read More Toggle -->
<script>
document.querySelectorAll('.read-more-btn').forEach(button => {
    button.addEventListener('click', function() {
        const textDiv = this.closest('.feature__item-inner').querySelector('.feature__item-text');
        if(textDiv.style.maxHeight && textDiv.style.maxHeight !== 'none') {
            textDiv.style.maxHeight = '120px';
            this.innerText = 'Read More';
        } else {
            textDiv.style.maxHeight = 'none';
            this.innerText = 'Read Less';
        }
    });
});
</script>


    <!-- ================> feature section end here <================== -->




    <!-- ================> Event access section start here <================== -->
    <section class="event-access padding-top padding-bottom">
        <div class="mockup" data-aos="fade-up-left" data-aos-duration="900">
            <!-- <img class="mok-img" src="./assets/images/event/mobile.png" alt=""> -->
        </div>
        <div class="container">
            <div class="contact__wrapper">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="event-access-content" data-aos="fade-right" data-aos-duration="900">
                            <h2>Reach Us Anytime, Anywhere</h2>
                            <p style="color: white;">
                                Planning your next training session shouldn't be complicated. Whether you're in a meeting, traveling, or at your desk, you can easily reach Anandam Mindset Solutions through your mobile device. Book in-person training sessions, schedule consultations, discuss your team's development needs, or get quick answers to your questions—all with a simple call or message.

                            </p>
                            <a href="#" class="default-btn move-right"><span>Contact Us <i
                                        class="fa-solid fa-arrow-right"></i></span></a>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ================> Event access section end here <================== -->



    <!-- ================> Event schedule section start here <================== -->
    <!-- <section class="schedule padding-top padding-bottom">
        <div class="container">
            <div class="section-header text-center" data-aos="fade-up" data-aos-duration="900">
                <p class="subtitle">Monday 10AM - 06PM</p>
                <h2>Events Schdule</h2>
            </div>
            <div class="schedule__wrapper">
                <div class="row g-5">
                    <div class="col-lg-6">
                        <div class="schedule__item" data-aos="fade-up-left" data-aos-duration="1000">
                            <div class="schedule__item-inner">
                                <div class="schedule__item-time">
                                    <h6>10am - 12pm</h6>
                                </div>
                                <div class="schedule__item-content">
                                    <h4>Consectetur Adipisicing elit Eiusmod</h4>
                                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Fugiat perferendis
                                        officiis quae eius delectus, aliquid deserunt, repudiandae consectetur corporis,
                                        molestiae ipsam. Aut dolore iure excepturi!</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 offset-lg-6">
                        <div class="schedule__item schedule__item--right" data-aos="fade-up-right" data-aos-duration="1000">
                            <div class="schedule__item-inner">
                                <div class="schedule__item-time">
                                    <h6>12pm - 2pm</h6>
                                </div>
                                <div class="schedule__item-content">
                                    <h4>Consectetur Adipisicing elit Eiusmod</h4>
                                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Fugiat perferendis
                                        officiis quae eius delectus, aliquid deserunt, repudiandae consectetur corporis,
                                        molestiae ipsam. Aut dolore iure excepturi!</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="schedule__item" data-aos="fade-up-left" data-aos-duration="1000">
                            <div class="schedule__item-inner">
                                <div class="schedule__item-time">
                                    <h6>2pm - 4pm</h6>
                                </div>
                                <div class="schedule__item-content">
                                    <h4>Consectetur Adipisicing elit Eiusmod</h4>
                                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Fugiat perferendis
                                        officiis quae eius delectus, aliquid deserunt, repudiandae consectetur corporis,
                                        molestiae ipsam. Aut dolore iure excepturi!</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 offset-lg-6">
                        <div class="schedule__item schedule__item--right" data-aos="fade-up-right" data-aos-duration="1000">
                            <div class="schedule__item-inner">
                                <div class="schedule__item-time">
                                    <h6>4pm - 6pm</h6>
                                </div>
                                <div class="schedule__item-content">
                                    <h4>Consectetur Adipisicing elit Eiusmod</h4>
                                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Fugiat perferendis
                                        officiis quae eius delectus, aliquid deserunt, repudiandae consectetur corporis,
                                        molestiae ipsam. Aut dolore iure excepturi!</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="text-center mt-5">
                    <a href="#" class="default-btn default-btn--secondary move-right"><span>Book a Seat <i
                                class="fa-solid fa-arrow-right"></i></span></a>
                </div>
            </div>
        </div>
    </section> -->
    <!-- ================> Event schedule section end here <================== -->





    <!-- ================> CTA section start here <================== -->
    <!-- <section class="cta">
        <div class="container">
            <div class="cta__wrapper" data-aos="flip-up" data-aos-duration="1000"
                style="background-image:url(assets/images/cta/bg.png)">
                <div class="row">
                    <div class="col-12">
                        <div class="cta__content">
                            <h2>Download Events Schedule as PDF</h2>
                            <a href="#" class="default-btn default-btn--secondary move-bottom"><span>Download Now <i
                                        class="fa-solid fa-arrow-down"></i></span> </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->
    <!-- ================> CTA section end here <================== -->





    <!-- ================> Pricing section start here <================== -->
    <!-- <section class="pricing padding-top padding-bottom">
        <div class="container">
            <div class="section-header text-center" data-aos="fade-up" data-aos-duration="900">
                <p class="subtitle">Choose the Best one</p>
                <h2>Pricing Plan</h2>
            </div>
            <div class="pricing__wrapper">
                <div class="row g-4 justify-content-center row-cols-xl-4 row-cols-lg-3 row-cols-sm-2 row-cols-1">
                    <div class="col">
                        <div class="pricing__item" data-aos="fade-up" data-aos-duration="900">
                            <div class="pricing__inner">
                                <div class="pricing__head">
                                    <h4>$10</h4>
                                </div>
                                <div class="pricing__body">
                                    <h4>Basic</h4>
                                    <ul>
                                        <li>
                                            <p class="pricing__title"> <span>
                                                    <i class="fa-solid fa-circle-check"></i>
                                                </span> Unlimited Coffee </p>
                                        </li>
                                        <li>
                                            <p class="pricing__title"><span>
                                                    <i class="fa-solid fa-circle-xmark"></i>
                                                </span> One Tshirt </p>
                                        </li>

                                        <li>
                                            <p class="pricing__title"> <span><i
                                                        class="fa-solid fa-circle-xmark"></i></span>Quize Contest </p>
                                        </li>
                                        <li>
                                            <p class="pricing__title"> <span><i class="fa-solid fa-circle-xmark"></i></span>
                                                Envato Sticker </p>
                                        </li>
                                    </ul>
                                </div>
                                <div class="pricing__footer">
                                    <a href="login.html" class="default-btn move-top"><span>Select Plan</span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="pricing__item" data-aos="fade-up" data-aos-duration="900" data-aos-delay="100">
                            <div class="pricing__inner">
                                <div class="pricing__head">
                                    <h4>$20</h4>
                                </div>
                                <div class="pricing__body">
                                    <h4>Bronze</h4>
                                    <ul>
                                        <li>
                                            <p class="pricing__title"><span><i class="fa-solid fa-circle-check"></i></span>
                                                One Tshirt </p>
                                        </li>
                                        <li>
                                            <p class="pricing__title"> <span><i
                                                        class="fa-solid fa-circle-check"></i></span>Unlimited Coffee
                                            </p>
                                        </li>
                                        <li>
                                            <p class="pricing__title"> <span><i
                                                        class="fa-solid fa-circle-xmark"></i></span>Quize Contest </p>
                                        </li>
                                        <li>
                                            <p class="pricing__title"> <span><i class="fa-solid fa-circle-xmark"></i></span>
                                                Envato Sticker </p>
                                        </li>
                                    </ul>
                                </div>
                                <div class="pricing__footer">
                                    <a href="login.html" class="default-btn move-top"><span>Select Plan</span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="pricing__item" data-aos="fade-up" data-aos-duration="900" data-aos-delay="200">
                            <div class="pricing__inner">
                                <div class="pricing__head">
                                    <h4>$30</h4>
                                </div>
                                <div class="pricing__body">
                                    <h4>Gold</h4>
                                    <ul>
                                        <li>
                                            <p class="pricing__title"><span><i class="fa-solid fa-circle-check"></i></span>
                                                One Tshirt </p>
                                        </li>
                                        <li>
                                            <p class="pricing__title"> <span><i
                                                        class="fa-solid fa-circle-check"></i></span>Unlimited Coffee
                                            </p>
                                        </li>
                                        <li>
                                            <p class="pricing__title"> <span><i
                                                        class="fa-solid fa-circle-check"></i></span>Quize Contest </p>
                                        </li>
                                        <li>
                                            <p class="pricing__title"> <span><i class="fa-solid fa-circle-xmark"></i></span>
                                                Envato Sticker </p>
                                        </li>
                                    </ul>
                                </div>
                                <div class="pricing__footer">
                                    <a href="login.html" class="default-btn move-top"><span>Select Plan</span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="pricing__item" data-aos="fade-up" data-aos-duration="900" data-aos-delay="300">
                            <div class="pricing__inner">
                                <div class="pricing__head">
                                    <h4>$40</h4>
                                </div>
                                <div class="pricing__body">
                                    <h4>Platinum</h4>
                                    <ul>
                                        <li>
                                            <p class="pricing__title"><span><i class="fa-solid fa-circle-check"></i></span>
                                                One Tshirt </p>
                                        </li>
                                        <li>
                                            <p class="pricing__title"><span><i class="fa-solid fa-circle-check"></i></span>
                                                Unlimited Coffee
                                            </p>
                                        </li>
                                        <li>
                                            <p class="pricing__title"><span><i class="fa-solid fa-circle-check"></i></span>
                                                Quize Contest </p>
                                        </li>
                                        <li>
                                            <p class="pricing__title"> <span><i class="fa-solid fa-circle-check"></i></span>
                                                Envato Sticker </p>
                                        </li>
                                    </ul>
                                </div>
                                <div class="pricing__footer">
                                    <a href="login.html" class="default-btn move-top"><span>Select Plan</span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->
    <!-- ================> Pricing section end here <================== -->


      <!-- ================> About section start here <================== -->
    <section class="about padding-top padding-bottom">
        <div class="container">
            <div class="about__wrapper">
                <div class="row g-5">
                    <div class="col-lg-4">
                        <div class="about__thumb" data-aos="fade-up" data-aos-duration="1500">
                           <img src="{{ asset('assets/images/about/1.jpg') }}" alt="About Image" width="350px" height="500px" style="border-radius:14px">

                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="about__content" data-aos="fade-up" data-aos-duration="2000">
                            <!-- <p class="subtitle">About</p> -->
                            <h2 class="subtitle" style="30px"> Meet the Founder - </h2>
                            <h2 class="subtitle" style="20px">Roli Shukla</h2>
                            <div class="academic-excellence" style="margin-top: 20px;">
    <h3 style="font-size: 20px;">Academic Excellence:</h3>
    <ul style="list-style-type: disc; margin-left: 20px;">
        <li>Postgraduate in Psychology, UGC-NET Qualified.</li>
        <li>Former University Professor – Psychology & Behavioral Sciences.</li>
        <li>Specialist in Emotional Intelligence, Communication, Leadership Mindset, and Self-Development.</li>
    </ul>
</div>

<div class="professional-impact" style="margin-top: 10px;">
    <h3 style="font-size: 20px;">Professional Impact:</h3>
    <p>Conducted transformative sessions for a wide range of organizations, including:</p>
    <ul style="list-style-type: disc; margin-left: 20px;">
        <li>Leading Corporates.</li>
        <li>Government Institutes.</li>
        <li>Defence Personnel (e.g., Delhi Police, CRPF, BSF).</li>
        <li>MBA Colleges and IAS Aspirants.</li>
    </ul>
</div>

                            

                            <!-- <div class="about__content-feature">
                                    <h5>Event Features</h5>
                                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Animi odio iusto atque
                                        reiciendis iure consequatur quidem sapiente deleniti, exercitationem cumque aperiam
                                        vel provident sunt magni, ad facilis voluptatum nulla deserunt?</p>

                                    <div class="btn-group">
                                        <a href="#" class="default-btn default-btn--secondary move-top"><span>Get
                                                Ticket</span> </a>
                                    </div>
                                </div> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>




    



   <section class="cta-section padding-top padding-bottom" 
   style="background: #ffffff;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10 text-center" 
           data-aos="fade-up" 
           data-aos-duration="2000"
           style=" width:90%;background: #fff; box-shadow: 0 4px 20px rgba(0,0,0,0.1); border-radius: 12px; padding: 40px;">

        <h2 class="subtitle">Ready to Transform Your Team?</h2>

        <p style="margin-top: 15px; font-size: 17px; line-height: 1.8;">
          Take the first step toward building a high-performing, emotionally intelligent organization.
          Whether you're looking to develop leadership capabilities, enhance team collaboration, or
          create a culture of psychological strength, 
          <strong>Anandam Mindset Solutions</strong> is your trusted partner.
        </p>

        <div class="cta-steps" style="margin-top: 25px; text-align: left; display: inline-block;">
          <h4 style="font-size: 18px; margin-bottom: 10px;" class="subtitle">What Happens Next:</h4>
          <ul style="list-style: disc; margin-left: 25px; line-height: 1.8;">
            <li>Schedule a free consultation call.</li>
            <li>We assess your specific needs and challenges.</li>
            <li>Receive a customized program proposal.</li>
            <li>Begin your transformation journey.</li>
          </ul>
        </div>

        <div class="cta-buttons" style="margin-top: 35px;">
          <a href="#" 
             class="default-btn move-top" 
             style="background-color: #ef833a; border: none; color:white;">
            <span>Book Free Consultation</span>
          </a>
          <a href="#" 
             class="default-btn default-btn--secondary move-top" 
             style="margin-left: 12px; background-color: #fff; color:#ef833a; border: 1px solid #ef833a;">
            <span>Download Program Brochure</span>
          </a>
        </div>

      </div>
    </div>
  </div>
</section>


    <!-- ================>Team section start here <================== -->
     <!-- <section class="team padding-top padding-bottom" id="team" style="background-image:url(assets/images/team/bg.png)">
        <div class="container">
            <div class="section-header text-center" data-aos="fade-up" data-aos-duration="900">
                <p class="subtitle">Meet Envato Greaters!</p>
                <h2>Events Speakers</h2>
            </div>
            <div class="team__wrapper">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="team__item" data-aos="fade-left" data-aos-duration="900">
                            <div class="team__item-inner">
                                <div class="team__item-thumb">
                                    <img src="assets/images/team/01.jpg" alt="Team Image">
                                </div>
                                <div class="team__item-content">
                                    <div class="team__item-author">
                                        <h4><a href="speaker-single.html">Jacob brod</a> </h4>
                                        <p>Speaker</p>
                                    </div>
                                    <p>Bontrar info popular belief is not simp
                                        has roots info piece arei classica from
                                        looked upone info the more obsc latin
                                        cites of the word in</p>
                                    <ul class="social">
                                        <li><a href="#" class="social__link"><i class="fa-brands fa-twitter"></i></a>
                                        </li>
                                        <li><a href="#" class="social__link"><i class="fa-brands fa-facebook-f"></i></a>
                                        </li>
                                        <li><a href="#" class="social__link"><i class="fa-brands fa-linkedin-in"></i></a>
                                        </li>
                                        <li><a href="#" class="social__link"><i class="fa-brands fa-instagram"></i></a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="team__item" data-aos="fade-right" data-aos-duration="900">
                            <div class="team__item-inner">
                                <div class="team__item-thumb">
                                    <img src="assets/images/team/02.jpg" alt="Team Image">
                                </div>
                                <div class="team__item-content">
                                    <div class="team__item-author">
                                        <h4><a href="speaker-single.html">Andrez Tret</a> </h4>
                                        <p>Speaker</p>
                                    </div>
                                    <p>Bontrar info popular belief is not simp
                                        has roots info piece arei classica from
                                        looked upone info the more obsc latin
                                        cites of the word in</p>
                                    <ul class="social">
                                        <li><a href="#" class="social__link"><i class="fa-brands fa-twitter"></i></a>
                                        </li>
                                        <li><a href="#" class="social__link"><i class="fa-brands fa-facebook-f"></i></a>
                                        </li>
                                        <li><a href="#" class="social__link"><i class="fa-brands fa-linkedin-in"></i></a>
                                        </li>
                                        <li><a href="#" class="social__link"><i class="fa-brands fa-instagram"></i></a>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="team__item" data-aos="fade-left" data-aos-duration="900">
                            <div class="team__item-inner">
                                <div class="team__item-thumb">
                                    <img src="assets/images/team/03.jpg" alt="Team Image">
                                </div>
                                <div class="team__item-content">
                                    <div class="team__item-author">
                                        <h4><a href="speaker-single.html">Yean Young</a> </h4>
                                        <p>Speaker</p>
                                    </div>
                                    <p>Dontrar info popular belief is not simp
                                        has roots info piece arei classica from
                                        looked upone info the more obsc latin
                                        cites of the word in</p>
                                    <ul class="social">
                                        <li><a href="#" class="social__link"><i class="fa-brands fa-twitter"></i></a>
                                        </li>
                                        <li><a href="#" class="social__link"><i class="fa-brands fa-facebook-f"></i></a>
                                        </li>
                                        <li><a href="#" class="social__link"><i class="fa-brands fa-linkedin-in"></i></a>
                                        </li>
                                        <li><a href="#" class="social__link"><i class="fa-brands fa-instagram"></i></a>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="team__item" data-aos="fade-right" data-aos-duration="900">
                            <div class="team__item-inner">
                                <div class="team__item-thumb">
                                    <img src="assets/images/team/04.jpg" alt="Team Image">
                                </div>
                                <div class="team__item-content">
                                    <div class="team__item-author">
                                        <h4><a href="speaker-single.html">Vladimi zsek</a> </h4>
                                        <p>Speaker</p>
                                    </div>
                                    <p>Sontrar info popular belief is not simp
                                        has roots info piece arei classica from
                                        looked upone info the more obsc latin
                                        cites of the word in</p>
                                    <ul class="social">
                                        <li><a href="#" class="social__link"><i class="fa-brands fa-twitter"></i></a>
                                        </li>
                                        <li><a href="#" class="social__link"><i class="fa-brands fa-facebook-f"></i></a>
                                        </li>
                                        <li><a href="#" class="social__link"><i class="fa-brands fa-linkedin-in"></i></a>
                                        </li>
                                        <li>

                                            <a href="#" class="social__link"><i class="fa-brands fa-instagram"></i></a>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->
    <!-- ================>Team section end here <================== -->





    <!-- ================>Sponsor section start here <================== -->
    <section class="sponsor padding-top padding-bottom bg--white">
        <div class="container">
            <div class="section-header text-center" data-aos="fade-up" data-aos-duration="900">
                <p class="subtitle">Meet the Dream Builders</p>
                <h2>Powered by Believers</h2>
            </div>
            <div class="sponsor__wrapper">
                <div class="swiper sponsor__slider mb-4">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="sponsor__item">
                                <a href="#"><img src="{{ asset('assets/images/sponsor/1.png') }}" alt="sponsor image"></a>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="sponsor__item">
                                <a href="#"><img src="{{ asset('assets/images/sponsor/1.png') }}" alt="sponsor image"></a>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="sponsor__item">
                                <a href="#"><img src="{{ asset('assets/images/sponsor/1.png') }}" alt="sponsor image"></a>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="sponsor__item">
                                <a href="#"><img src="{{ asset('assets/images/sponsor/1.png') }}" alt="sponsor image"></a>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="sponsor__item">
                                <a href="#"><img src="{{ asset('assets/images/sponsor/1.png') }}" alt="sponsor image"></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper sponsor__slider2" dir="rtl">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="sponsor__item">
                                <a href="#"><img src="{{ asset('assets/images/sponsor/1.png') }}" alt="sponsor image"></a>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="sponsor__item">
                                <a href="#"><img src="{{ asset('assets/images/sponsor/1.png') }}" alt="sponsor image"></a>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="sponsor__item">
                                <a href="#"><img src="{{ asset('assets/images/sponsor/1.png') }}" alt="sponsor image"></a>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="sponsor__item">
                                <a href="#"><img src="{{ asset('assets/images/sponsor/1.png') }}" alt="sponsor image"></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-5 text-center">
                    <a class="default-btn move-right" href=""> <span>Inspire With Us</span></a>
                </div>
            </div>
        </div>
    </section>
    <!-- ================>Sponsor section end here <================== -->





    <!-- ================FAQ section start here <================== -->
    <section id="faq" class="faq padding-top padding-bottom">
        <div class="container">
            <div class="section-header text-center" data-aos="fade-up" data-aos-duration="900">
                <p class="subtitle">Questions & Answers</p>
                <h2> Frequently Asked Questions
              </h2>
            </div>
            <div class="faq__wrapper">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="accordion" id="faqAccordion1">
                            <div class="row g-4">
                                <div class="col-12">
                                    <div class="accordion__item" data-aos="fade-up" data-aos-duration="1000">
                                        <div class="accordion__header" id="faq1">
                                            <button class="accordion__button collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#faqBody1" aria-expanded="false"
                                                aria-controls="faqBody1">
                                                Q1: What makes Anandam Mindset Solutions different from other training providers?
 <span class="plus-icon"></span>
                                            </button>
                                        </div>
                                        <div id="faqBody1" class="accordion-collapse collapse" aria-labelledby="faq1"
                                            data-bs-parent="#faqAccordion1">
                                            <div class="accordion__body">
                                                We combine academic rigor with corporate practicality. Led by a UGC-NET qualified psychologist with university teaching experience and extensive corporate training background, our programs are grounded in psychological science while being intensely practical and outcome-focused.

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="accordion__item" data-aos="fade-up" data-aos-duration="1100">
                                        <div class="accordion__header" id="faq2">
                                            <button class="accordion__button" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#faqBody2" aria-expanded="true" aria-controls="faqBody2">
                                               Can programs be customized for our specific industry or organizational challenges?
 <span class="plus-icon"></span>
                                            </button>
                                        </div>
                                        <div id="faqBody2" class="accordion-collapse collapse show" aria-labelledby="faq2"
                                            data-bs-parent="#faqAccordion1">
                                            <div class="accordion__body">
                                                 Absolutely. We believe every organization is unique. All our programs begin with a thorough needs assessment to ensure complete customization and maximum relevance to your specific context.

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="accordion__item" data-aos="fade-up" data-aos-duration="1200">
                                        <div class="accordion__header" id="faq3">
                                            <button class="accordion__button collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#faqBody3" aria-expanded="false"
                                                aria-controls="faqBody3">
                                                 What is the typical duration of your training programs?<span class="plus-icon"></span>
                                            </button>
                                        </div>
                                        <div id="faqBody3" class="accordion-collapse collapse" aria-labelledby="faq3"
                                            data-bs-parent="#faqAccordion1">
                                            <div class="accordion__body">
                                                Program duration varies based on objectives and depth required. We offer everything from intensive half-day workshops to comprehensive multi-day programs and ongoing development initiatives.

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="accordion" id="faqAccordion2">
                            <div class="row g-4">
                                <div class="col-12">
                                    <div class="accordion__item" data-aos="fade-up" data-aos-duration="1000">
                                        <div class="accordion__header" id="faq1-two">
                                            <button class="accordion__button collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#faqBody1-two"
                                                aria-expanded="false" aria-controls="faqBody1-two">

                                                Do you offer both in-person and virtual training options? <span class="plus-icon"></span>
                                            </button>
                                        </div>
                                        <div id="faqBody1-two" class="accordion-collapse collapse"
                                            aria-labelledby="faq1-two" data-bs-parent="#faqAccordion2">
                                            <div class="accordion__body">
                                               Yes, we deliver programs in both formats. Our virtual sessions are highly interactive and engaging, utilizing breakout rooms, live polling, case discussions, and digital collaboration tools.

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="accordion__item" data-aos="fade-up" data-aos-duration="1100">
                                        <div class="accordion__header" id="faq2-two">
                                            <button class="accordion__button collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#faqBody2-two"
                                                aria-expanded="true" aria-controls="faqBody2-two">

                                                 How do you measure the effectiveness of your programs? 
 <span class="plus-icon"></span>
                                            </button>
                                        </div>
                                        <div id="faqBody2-two" class="accordion-collapse collapse"
                                            aria-labelledby="faq2-two" data-bs-parent="#faqAccordion2">
                                            <div class="accordion__body">
                                                We employ multiple assessment methods including pre and post-training evaluations, behavioral observation, feedback surveys, and follow-up impact assessments. We focus on measurable outcomes and sustainable behavioral change.

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="accordion__item" data-aos="fade-up" data-aos-duration="1200">
                                        <div class="accordion__header" id="faq3-two">
                                            <button class="accordion__button" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#faqBody3-two" aria-expanded="false"
                                                aria-controls="faqBody3-two">

                                                What is your experience with government and defence organizations?
<span class="plus-icon"></span>
                                            </button>
                                        </div>
                                        <div id="faqBody3-two" class="accordion-collapse collapse show"
                                            aria-labelledby="faq3-two" data-bs-parent="#faqAccordion2">
                                            <div class="accordion__body">
                                                 We have extensive experience conducting specialized programs for Delhi Police, CRPF, BSF, and other government organizations, focusing on stress management, leadership development, and emotional resilience.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ================FAQ section end here <================== -->





    <!-- ================Blog section start here <================== -->
    <section class="blog padding-top padding-bottom bg--white">
        <div class="container">
            <div class="section-header text-center" data-aos="fade-up" data-aos-duration="900">
                <p class="subtitle">Latest Articles</p>
                <h2>Our Recent Blog Post</h2>
            </div>
            <div class="blog__wrapper">
                <div class="row g-4">
                    <div class="col-lg-4 col-md-6">
                        <div class="blog__item" data-aos="fade-up" data-aos-duration="900">
                            <div class="blog__inner">
                                <div class="blog__thumb">
                                    <img src="https://thetork.com/demos/html/uevent/assets/images/blog/01.jpg" alt="Blog Images">
                                </div>
                                <div class="blog__content">
                                    <div class="blog__content-top">
                                        <span class="blog__meta-tag">Event</span>
                                        <h4><a href="">Distinct Resource Maximizing Conference</a></h4>
                                        <ul class="blog__meta d-flex flex-wrap align-items-center">
                                            <li class="blog__meta-author">
                                                <a href="#"><span><i class="fa-solid fa-user"></i></span> Jhon
                                                    Doe</a>
                                            </li>
                                            <li class="blog__meta-date">
                                                <a href="#"><span><i class="fa-solid fa-calendar-days"></i></span>
                                                    30
                                                    December 2023</a>
                                            </li>
                                        </ul>
                                    </div>
                                    <p>Contrar to popuar belieif loreme Ipsum is an not
                                        consectetur cites of the word in...</p>
                                    <div class="blog__content-bottom">
                                        <a href="" class="text-btn">Read More</a>
                                        <a href="#" class="blog__meta-comment">
                                            <i class="fa-solid fa-message"></i>
                                            <span class="position-absolute top-0 start-100 translate-middle rounded-circle">
                                                2
                                            </span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="blog__item" data-aos="fade-up" data-aos-duration="900" data-aos-delay="100">
                            <div class="blog__inner">
                                <div class="blog__thumb">
                                    <img src="https://thetork.com/demos/html/uevent/assets/images/blog/02.jpg" alt="Blog Images">
                                </div>
                                <div class="blog__content">
                                    <div class="blog__content-top">
                                        <span class="blog__meta-tag">Conference</span>
                                        <h4><a href="">Make 100% profit by Conference Event</a></h4>
                                        <ul class="blog__meta d-flex flex-wrap align-items-center">
                                            <li class="blog__meta-author">
                                                <a href="#"><span><i class="fa-solid fa-user"></i></span> rasselmrh
                                                </a>
                                            </li>
                                            <li class="blog__meta-date">
                                                <a href="#"><span><i class="fa-solid fa-calendar-days"></i></span>
                                                    30
                                                    December 2023</a>
                                            </li>
                                        </ul>
                                    </div>
                                    <p>Contrar to popuar belieif loreme Ipsum is an not
                                        consectetur cites of the word in...</p>
                                    <div class="blog__content-bottom">
                                        <a href="" class="text-btn">Read More</a>
                                        <a href="#" class="blog__meta-comment">
                                            <i class="fa-solid fa-message"></i>
                                            <span class="position-absolute top-0 start-100 translate-middle rounded-circle">
                                                2
                                            </span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="blog__item" data-aos="fade-up" data-aos-duration="900" data-aos-delay="200">
                            <div class="blog__inner">
                                <div class="blog__thumb">
                                    <img src="https://thetork.com/demos/html/uevent/assets/images/blog/03.jpg" alt="Blog Images">
                                </div>
                                <div class="blog__content">
                                    <div class="blog__content-top">
                                        <span class="blog__meta-tag">meetup</span>
                                        <h4><a href="">Purchase your 1st Event meetup here</a></h4>
                                        <ul class="blog__meta d-flex flex-wrap align-items-center">
                                            <li class="blog__meta-author">
                                                <a href="#"><span><i class="fa-solid fa-user"></i></span> Samon Bell</a>
                                            </li>
                                            <li class="blog__meta-date">
                                                <a href="#"><span><i class="fa-solid fa-calendar-days"></i></span>
                                                    30
                                                    December 2023</a>
                                            </li>
                                        </ul>
                                    </div>
                                    <p>Contrar to popuar belieif loreme Ipsum is an not
                                        consectetur cites of the word in...</p>
                                    <div class="blog__content-bottom">
                                        <a href="" class="text-btn">Read More</a>
                                        <a href="#" class="blog__meta-comment">
                                            <i class="fa-solid fa-message"></i>
                                            <span class="position-absolute top-0 start-100 translate-middle rounded-circle">
                                                2
                                            </span>

                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="mt-5 text-center">
                    <a href="" class="default-btn move-right"><span>View more</span></a>
                </div>
            </div>
        </div>
    </section>
    <!-- ================Blog section end here <================== -->




    <!-- ================Venue section start here <================== -->
    <!-- <section class="venue padding-top padding-bottom">=
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="venue__content">
                        <h3>Event Venue</h3>
                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Dignissimos hic neque iure eligendi
                            ipsum deserunt temporibus officiis provident cumque totam!</p>
                        <ul class="venue__list">
                            <li class="venue__list-item"><span><i class="fa-solid fa-location-dot"></i></span> 452, Park
                                Street, Brooklyn, New York, USA -
                                01152 </li>
                            <li class="venue__list-item"><span><i class="fa-solid fa-phone"></i></span> (01)555 9214,
                                (01)555 2345
                            </li>
                            <li class="venue__list-item"><span><i class="fa-solid fa-envelope"></i></span>
                                email@exmple.com </li>
                            <li class="venue__list-item"><span><i class="fa-solid fa-globe"></i></span>
                                www.exampleevent.com</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="venue__map">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d193595.15830894612!2d-74.11976383964465!3d40.69766374865766!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c24fa5d33f083b%3A0xc80b8f06e177fe62!2sNew%20York%2C%20NY%2C%20USA!5e0!3m2!1sen!2sbd!4v1667646866236!5m2!1sen!2sbd"
                loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </section> -->
    <!-- ================Venue section end here <================== -->
@endsection