@extends('layouts.app')

@section('content')
<section class="banner-section">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="banner-text">
                    <h5 class="sub-h5">WE FIGHT FOR JUSTICE</h5>
                    <h1>Always Uphold The Truth & <span class="text-primary">Justice Of The Law</span></h1>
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
                    <img src="{{ asset('assets/img/our-skills.png') }}" class="img-fluid" alt="">
                </div>
            </div>
            <div class="col-md-6">
                <div class="our-skills-text">
                    <h5 class="sub-h5">EXPERTS IN THE FIELD OF LAW</h5>
                    <h3 class="text-primary">Our Skills & Experience</h3>
                    <h6>Legal mastery necessitates a thorough comprehension of the development
                        of the law, flexibility in the face of change, and a dedication to
                        establishing a legal environment that promotes equity.</h6>
                    <!-- <ul class="ps-4">
                        <li>ਸਫਲ ਕੇਸ</li>
                        <li>ਜਿੰਮੇਵਾਰ ਉਠਾਇਆ</li>
                        <li>ਪੇਸ਼ੇਵਰ ਵਕੀਲ</li>
                    </ul> -->
                    <div class="button mt-5">
                        <a href="{{ route('about') }}" class="btn btn-primary">Read More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="our-services">
    <div class="container">
        <div class="heading-text text-center">
            <h2>Our Services</h2>
        </div>
        <div class="row pt-4 slidee">
            <div class="col-lg-3 col-sm-6">
                <div class="service-cards">
                    <div class="card-image">
                        <img src="{{asset('assets/img/property-1.png')}}" class="w-100" alt="">
                    </div>
                    <div class="card_text">
                        <h5 class="mb-0">Property Disputes</h5>
                        <div class="card-button">
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#modal1" class="btn btn-primary">Read More</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="service-cards">
                    <div class="card-image">
                        <img src="{{asset('assets/img/property-2.png')}}" class="w-100" alt="">
                    </div>
                    <div class="card_text">
                        <h5 class="mb-0">Loan Disputes/<br>Settlements</h5>
                        <div class="card-button">
                            <button data-bs-toggle="modal" data-bs-target="#modal2" class="btn btn-primary">Read
                                More</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="service-cards">
                    <div class="card-image">
                        <img src="{{asset('assets/img/property-3.png')}}" class="w-100" alt="">
                    </div>
                    <div class="card_text">
                        <h5 class="mb-0">Compensation and Replacements</h5>
                        <div class="card-button">
                            <button data-bs-toggle="modal" data-bs-target="#modal3" class="btn btn-primary">Read
                                More</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="service-cards">
                    <div class="card-image">
                        <img src="{{asset('assets/img/property-4.png')}}" class="w-100" alt="">
                    </div>
                    <div class="card_text">
                        <h5 class="mb-0">Property Management</h5>
                        <div class="card-button">
                            <button data-bs-toggle="modal" data-bs-target="#modal4" class="btn btn-primary">Read
                                More</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="service-cards">
                    <div class="card-image">
                        <img src="{{asset('assets/img/civil-card.png')}}" class="w-100" alt="">
                    </div>
                    <div class="card_text">
                        <h5 class="mb-0">Civil Matters</h5>
                        <div class="card-button">
                            <button data-bs-toggle="modal" data-bs-target="#modal5" class="btn btn-primary">Read
                                More</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="service-cards">
                    <div class="card-image">
                        <img src="{{asset('assets/img/criminal.png')}}" class="w-100" alt="">
                    </div>
                    <div class="card_text">
                        <h5 class="mb-0">Criminal Matters & Offence</h5>
                        <div class="card-button">
                            <button data-bs-toggle="modal" data-bs-target="#modal6" class="btn btn-primary">Read
                                More</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="service-cards">
                    <div class="card-image">
                        <img src="{{asset('assets/img/Matrimonial-card.png')}}" class="w-100" alt="">
                    </div>
                    <div class="card_text">
                        <h5 class="mb-0">Matrimonial
                            Disputes</h5>
                        <div class="card-button">
                            <button data-bs-toggle="modal" data-bs-target="#modal7" class="btn btn-primary">Read
                                More</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="service-cards">
                    <div class="card-image">
                        <img src="{{asset('assets/img/nri-card.png')}}" class="w-100" alt="">
                    </div>
                    <div class="card_text">
                        <h5 class="mb-0">NRI Legal
                            Rights</h5>
                        <div class="card-button">
                            <button data-bs-toggle="modal" data-bs-target="#modal8" class="btn btn-primary">Read
                                More</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center pt-4">
            <a href="" class="btn btn-primary">View All</a>
        </div>
    </div>
</section>
<section class="about-us">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="about-text">
                    <div class="heading-text">
                        <h2 class="pb-3">About us</h2>
                        <h5 class="sub-h5">ABOUT CORPORATE</h5>
                        <h3 class="text-primary">The Easy Decision:
                            Defend Your Justice</h3>
                        <p>Ensuring at the law acts a shield or those who seek equity,
                            empowering the downtrodden, and safeguarding the weak are all
                            essential components of justice.
                        </p>
                    </div>
                    <div class="animated-button pt-3">
                        <a href="{{ route('about') }}" class="btn btn-primary"><span><i
                                    class="fa-solid fa-arrow-right"></i></span>About
                            Us</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="about-img">
                    <img src="{{ asset('assets/img/About-Us.png') }}" class="img-fluid" alt="">
                </div>
            </div>
        </div>
    </div>
</section>
<section class="our-experience">
    <div class="container">
        <div class="heading-text text-center">
            <h5 class="sub-h5">FIELD OF EXPERTISE</h5>
            <h2 class="pb-3">Let Our Experience Be Your Guide</h2>
            <p>Achieving mastery in a field requires teamwork and the application
                of the aggregate knowledge of individuals committed to greatness.</p>
        </div>
        <div class="row">
            <div class="col-lg-3 col-sm-6">
                <div class="experience-card">
                    <div class="card-image">
                        <img src="{{ asset('assets/img/village-1.png') }}" class="w-100" alt="">
                    </div>
                    <div class="card_text">
                        <h5 class="mb-0">NRI Constitutional</h5>
                        <p class="text-secondary">Legal Advice</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="experience-card">
                    <div class="card-image">
                        <img src="{{ asset('assets/img/village-2.png') }}" class="w-100" alt="">
                    </div>
                    <div class="card_text">
                        <h5 class="mb-0">Disputed Land</h5>
                        <p class="text-secondary">Foreclosure</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="experience-card">
                    <div class="card-image">
                        <img src="{{ asset('assets/img/village-3.png') }}" class="w-100" alt="">
                    </div>
                    <div class="card_text">
                        <h5 class="mb-0">Loan Services</h5>
                        <p class="text-secondary">Human Rights</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="experience-card">
                    <div class="card-image">
                        <img src="{{ asset('assets/img/village-4.png') }}" class="w-100" alt="">
                    </div>
                    <div class="card_text">
                        <h5 class="mb-0">Tenders</h5>
                        <p class="text-secondary">Government</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="Legal-Assistance">
    <div class="container">
        <div class="heading-text text-center">
            <h5 class="sub-h5">WHY CHOOSE JUSTIC</h5>
            <h2 class="pb-3">Legal Assistance For Everyone</h2>
            <p>Legal aid has an impact that goes beyond the courtroom; it is a
                constructive change agent that promotes a society in which
                everyone can find protection in the law.
            </p>
        </div>
        <div class="row Legal">
            <div class="col-lg-3">
                <div class="Assistance-cards sky-blue">
                    <span><img src="{{ asset('assets/img/hammer.png') }}" alt=""></span>
                    <h5>Law Firms</h5>
                    <p>Defending law one lawsuit at a time. Where advocacy and knowledge, honesty informs every
                        decision.</p>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="Assistance-cards pink">
                    <span><img src="{{ asset('assets/img/private.png') }}" alt=""></span>
                    <h5>Private Service</h5>
                    <p>Savor a world of exclusive service where your delight is our goal and secrecy is our virtue.
                    </p>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="Assistance-cards sky-blue">
                    <span><img src="{{ asset('assets/img/solved.png') }}" alt=""></span>
                    <h5>Solved Cases</h5>
                    <p>Tackling problems one instance at a time. Our history is one of success; our legacy is one of
                        justice.</p>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="Assistance-cards pink">
                    <span><img src="{{ asset('assets/img/individual.png') }}" alt=""></span>
                    <h5>Individual Service</h5>
                    <p>Accept the customized brilliance of our one-on-one service, where your special requirements are
                        first priority.</p>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="Assistance-cards sky-blue">
                    <span><img src="{{ asset('assets/img/property.png') }}" alt=""></span>
                    <h5>Property Management</h5>
                    <p>Enhanced property management can make your stay enjoyable, small details add up to worry-free
                        home</p>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="Assistance-cards pink">
                    <span><img src="{{ asset('assets/img/legel.png') }}" alt=""></span>
                    <h5>Legal Protection</h5>
                    <p>Legal protection: Your bulwark in the fight for justice, guarantee that rights are defended with
                        determination.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="get-in-touch">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="get-in-touch-img">
                    <img src="{{ asset('assets/img/contact-us1.png') }}" class="img-fluid" alt="">
                </div>
            </div>
            <div class="col-md-6">
                <div class="get-in-touch-form">
                    <h2 class="text-center">Get In Touch With Us</h2>
                    <form method="post" id="contactForm" name="contactForm">
                        @csrf
                        <div class="row">
                            <div class="mb-3">
                                <input type="text" class="form-control" id="name" name="name" placeholder="Name">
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
</section>

<!-- Service Modals -->
<!-- Modal 1 -->
<div class="modal fade" id="modal1" tabindex="-1" aria-labelledby="modal1Label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <img src="{{ asset('assets/img/modal-img-3.png') }}" class="img-fluid" alt="">
                <h4>Property <br>Disputes</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center our-best-offer">
                <div class="d-flex text-start flex-wrap">
                    <div class="modal-ul">
                        <h3 class="fw-bold">Disputes</h3>
                        <ul class="ps-4">
                            <li>Residential Property Disputes</li>
                            <li>Commercial Property Disputes</li>
                            <li>Agricultural Property Disputes</li>
                            <li>Inherited Property Disputes</li>
                        </ul>
                    </div>
                    <div class="modal-ul">
                        <h3 class="fw-bold">Sales Purchase</h3>
                        <ul class="ps-4">
                            <li>Residential</li>
                            <li>Commercial</li>
                            <li>Agricultural</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal 2 -->
<div class="modal fade" id="modal2" tabindex="-1" aria-labelledby="modal1Label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <img src="{{ asset('assets/img/modal-img-2.png') }}" class="img-fluid" alt="">
                <h4>Loan Disputes/<br>Settlements</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center our-best-offer">
                <div class="d-flex text-start flex-wrap">
                    <div class="modal-ul">
                        <h3 class="fw-bold">Apply Loan</h3>
                        <ul class="ps-4">
                            <li>For Residential</li>
                            <li>For Agricultural</li>
                        </ul>
                    </div>
                    <div class="modal-ul">
                        <h3 class="fw-bold">Disputes</h3>
                        <ul class="ps-4">
                            <li>Loan Deferments and Reconstruction</li>
                            <li>One Time Settlements with bank agent against collateral security.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal 3 -->
<div class="modal fade" id="modal3" tabindex="-1" aria-labelledby="modal1Label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <img src="{{ asset('assets/img/modal-img-4.png') }}" class="img-fluid" alt="">
                <h4>Compensation <br>& Replacements</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center our-best-offer">
                <div class="d-flex text-start flex-wrap">
                    <div class="modal-ul">
                        <h3 class="fw-bold">Apply Loan</h3>
                        <ul class="ps-4">
                            <li>Medical/Accident</li>
                            <li>Travel/Stay</li>
                            <li>Product/ Usage</li>
                            <li>Defective Product</li>
                        </ul>
                    </div>
                    <div class="modal-ul">
                        <ul class="ps-4 pt-5">
                            <li>Defective Service</li>
                            <li>Defective or Incomplete Property Construction</li>
                            <li>Investments</li>
                            <li>Any Other Paid Service</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal 4 -->
<div class="modal fade" id="modal4" tabindex="-1" aria-labelledby="modal1Label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <img src="{{ asset('assets/img/modal-img-1.png') }}" class="img-fluid" alt="">
                <h4>Property <br>Management</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center our-best-offer">
                <h5>We will help you to make your Barnland or a buildup which is currently of no use to
                    convert it into a hnadsome source of Income!
                </h5>
                <p>Take advantage of our committed legal services to navigate the complexities of land
                    and property law. Our knowledgeable staff is here to offer professional advice
                    whether you're leasing, purchasing, selling, or handling property disputes.
                </p>
            </div>
        </div>
    </div>
</div>
<!-- Modal 5 -->
<div class="modal fade" id="modal5" tabindex="-1" aria-labelledby="modal1Label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <img src="{{ asset('assets/img/modal-img-5.png') }}" class="img-fluid" alt="">
                <h4>Civil Matters</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center our-best-offer">
                <div class="d-flex text-start flex-wrap justify-content-center">
                    <div class="modal-ul w-25">
                        <ul class="ps-4">
                            <li>Law Suits</li>
                            <li>Claims</li>
                            <li>Litigations</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal 6 -->
<div class="modal fade" id="modal6" tabindex="-1" aria-labelledby="modal1Label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <img src="{{ asset('assets/img/modal-img-6.png') }}" class="img-fluid" alt="">
                <h4>Criminal Matters<br> & Offence</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center our-best-offer">
                <h3 class="fw-bold">Types of Criminal Offence</h3>
                <div class="d-flex text-start flex-wrap">
                    <div class="modal-ul">
                        <ul class="ps-4">
                            <li>Violent Crimes</li>
                            <li>Property Crimes</li>
                            <li>Sex Crimes</li>
                        </ul>
                    </div>
                    <div class="modal-ul">
                        <ul class="ps-4">
                            <li>Traffic Offences</li>
                            <li>Drug Crimes</li>
                            <li>Public Order Crimes</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal 7 -->
<div class="modal fade" id="modal7" tabindex="-1" aria-labelledby="modal1Label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <img src="{{ asset('assets/img/modal-img-7.png') }}" class="img-fluid" alt="">
                <h4>Matrimonial <br>Disputes</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center our-best-offer">
                <h3 class="fw-bold">Types of Criminal Offence</h3>
                <div class="d-flex text-start flex-wrap">
                    <div class="modal-ul w-25">
                        <ul class="ps-4">
                            <li>Medical/Accident</li>
                            <li>Travel/Stay</li>
                            <li>Product/ Usage</li>
                        </ul>
                    </div>
                    <div class="modal-ul w-75 pt-2">
                        <p>Our committed legal services are designed to support mediation and the search
                            for cooperative solutions while assisting couples in navigating these complications.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal 8 -->
<div class="modal fade" id="modal8" tabindex="-1" aria-labelledby="modal1Label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <img src="{{ asset('assets/img/modal-img-8.png') }}" class="img-fluid" alt="">
                <h4>NRI <br> Legal Rights</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center our-best-offer">
                <h3 class="fw-bold">Types of Criminal Offence</h3>
                <div class="d-flex text-start flex-wrap">
                    <div class="modal-ul">
                        <ul class="ps-4">
                            <li>Property Rights</li>
                            <li>Marriage & Divorce</li>
                            <li>Child Custody</li>
                        </ul>
                    </div>
                    <div class="modal-ul">
                        <ul class="ps-4">
                            <li>Maintenance and Alimony</li>
                            <li>Citizenship and Immigration Rights</li>
                        </ul>
                    </div>
                    <div class="modal-ul w-100 pt-2">
                        <p>Our legal knowledge goes beyond resolving marital conflicts and property issues
                            to ensure just results for NRI men and women. We provide them with knowledgeable
                            legal advice and strategic advocacy that is catered to the specifics of their
                            international situation.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('customJS')
<script>
    $("#contactForm").submit(function (event) {
        event.preventDefault();
        $("button[type='submit']").prop('disabled', true);
        $.ajax({
            url: '{{ route("contact.sendMail") }}',
            type: 'post',
            data: $(this).serializeArray(),
            dataType: 'json',
            success: function (response) {
                $("button[type='submit']").prop('disabled', false);
                var errors = response.errors;
                if (response.status == true) {
                    window.location.href = "{{ route('home') }}";
                    $("#name").removeClass("is-invalid").siblings("p").removeClass(
                        "invalid-feedback").html('');
                    $("#email").removeClass("is-invalid").siblings("p").removeClass(
                        "invalid-feedback").html('');
                    $("#phone").removeClass("is-invalid").siblings("p").removeClass(
                        "invalid-feedback").html('');
                    $("#subject").removeClass("is-invalid").siblings("p").removeClass(
                        "invalid-feedback").html('');
                    $("#message").removeClass("is-invalid").siblings("p").removeClass(
                        "invalid-feedback").html('');
                } else {
                    if (errors.name) {
                        $("#name").addClass("is-invalid").siblings("p").addClass("invalid-feedback")
                            .html(errors.name);
                    } else {
                        $("#name").removeClass("is-invalid").siblings("p").removeClass(
                            "invalid-feedback").html('');
                    }
                    if (errors.email) {
                        $("#email").addClass("is-invalid").siblings("p").addClass(
                            "invalid-feedback").html(errors.email);
                    } else {
                        $("#email").removeClass("is-invalid").siblings("p").removeClass(
                            "invalid-feedback").html('');
                    }
                    if (errors.phone) {
                        $("#phone").addClass("is-invalid").siblings("p").addClass(
                            "invalid-feedback").html(errors.phone);
                    } else {
                        $("#phone").removeClass("is-invalid").siblings("p").removeClass(
                            "invalid-feedback").html('');
                    }
                    if (errors.subject) {
                        $("#subject").addClass("is-invalid").siblings("p").addClass(
                            "invalid-feedback").html(errors.subject);
                    } else {
                        $("#subject").removeClass("is-invalid").siblings("p").removeClass(
                            "invalid-feedback").html('');
                    }
                    if (errors.message) {
                        $("#message").addClass("is-invalid").siblings("p").addClass(
                            "invalid-feedback").html(errors.message);
                    } else {
                        $("#message").removeClass("is-invalid").siblings("p").removeClass(
                            "invalid-feedback").html('');
                    }
                }
            },
            error: function (jQXHR, exception) {
                console.log("Something went wrong");
            }
        });
    });

</script>
@endsection
