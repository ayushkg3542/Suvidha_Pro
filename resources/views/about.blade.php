@extends('layouts.app')

@section('content')
<section class="about-banner">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="banner-text">
                    <h1>Leading Polish Lawyer<br><span class="text-primary"> In Your City</span></h1>
                </div>
                <div class="animated-button pt-3">
                    <a href="{{ route('contact') }}" class="btn btn-primary"><span><i class="fa-solid fa-arrow-right"></i></span>Make an
                        Appointment</a>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="our-skills">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="our-skills-img position-relative">
                    <img src="{{asset('assets/img/finest.png')}}" class="img-fluid" alt="">
                </div>
            </div>
            <div class="col-md-6">
                <div class="our-skills-text">
                    <h3 class="fw-bold">Finest And Strongest<br><span class="text-primary"> Law Firm Win The
                            World</span></h3>
                    <h6 class="pt-2">There are many variations of passages of available, but the majority
                        have suffered alteration insome form, by injected humour, or
                        randomised wordswhich don't look even slightly believable.</h6>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="our-skills">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="our-skills-text">
                    <h3 class="text-primary fw-bold">Our Lawyers</h3>
                    <h6>At Suvidha NRI, our dedicated team of legal experts is committed to delivering
                        unwavering advocacy and tailored solutions. With a passion for justice,
                        we stand by your side, ensuring your rights are protected and justice is served</h6>
                </div>
            </div>
            <div class="col-md-6">
                <div class="our-skills-img position-relative">
                    <img src="{{asset('assets/img/our-skills.png')}}" class="img-fluid" alt="">
                </div>
            </div>
        </div>
    </div>
</section>
<!-- <section class="get-in-touch">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="get-in-touch-img">
                    <img src="{{asset('assets/img/contact-us1.png')}}" class="img-fluid" alt="">
                </div>
            </div>
            <div class="col-md-6">
                <div class="get-in-touch-form">
                    <h2 class="text-center">Get In Touch With Us</h2>
                    <form action="">
                        <div class="row">
                            <div class="mb-3">
                                <input type="text" class="form-control" id="Name" name="Name" placeholder="Name">
                            </div>
                            <div class="mb-3">
                                <input type="email" class="form-control" name="email" id="email" placeholder="Email">
                            </div>
                            <div class="mb-3">
                                <input type="tel" class="form-control" name="phone" name="phone" id="phone"
                                    placeholder="Phone">
                            </div>
                            <div class="mb-3">
                                <input type="text" class="form-control" name="subject" name="subject" id="subject"
                                    placeholder="Subject">
                            </div>
                            <div class="mb-3">
                                <textarea name="message" name="message" id="message" class="form-control" rows="4"
                                    placeholder="Your Message"></textarea>
                            </div>
                            <div class="text-md-start text-end">
                                <button type="submit" class="btn btn-primary">Send Message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section> -->
@endsection

@section('customJS')

@endsection
