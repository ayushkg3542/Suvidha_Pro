@extends('layouts.app')

@section('content')

<section class="service-banner">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="banner-text">
                    <h1>Legal Excellence, <br><span class="text-primary">Client Care.</span></h1>
                </div>
                <div class="animated-button pt-3">
                    <a href="{{ route('contact') }}" class="btn btn-primary"><span><i class="fa-solid fa-arrow-right"></i></span>Contact Us
                        For More Info</a>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="our-best-offer">
    <div class="container">
        <div class="heading-text text-center">
            <h5 class="sub-h5">Our Best Offer</h5>
            <h2 class="pb-3">We Offer Your Justice Need</h2>
        </div>
        <div class="row our-best-offer-inner">
            <div class="col-lg-6">
                <div class="heading-text">
                    <h2 class="pb-3">Property Disputes</h2>
                    <h3 class="fw-bold">Disputes</h3>
                    <ul class="ps-4">
                        <li>Residential Property Disputes</li>
                        <li>Commercial Property Disputes</li>
                        <li>Agricultural Property Disputes</li>
                        <li>Inherited Property Disputes</li>
                    </ul>
                    <h3 class="fw-bold">Sales Purchase</h3>
                    <ul class="ps-4">
                        <li>Residential</li>
                        <li>Commercial</li>
                        <li>Agricultural</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-6 order-first order-lg-last">
                <div class="Property-Disputes-img right">
                    <img src="{{asset('assets/img/disputes.png')}}" class="img-fluid" alt="">
                </div>
            </div>
        </div>
        <div class="row our-best-offer-inner">
            <div class="col-lg-6">
                <div class="Property-Disputes-img left">
                    <img src="{{asset('assets/img/Compensation.png')}}" class="img-fluid" alt="">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="heading-text">
                    <h2 class="pb-3">Compensation & Replacements</h2>
                    <ul class="ps-4">
                        <li>Medical/Accident</li>
                        <li>Travel/Stay</li>
                        <li>Product/ Usage</li>
                        <li>Defective Product</li>
                        <li>Defective Service</li>
                        <li>Defective or Incomplete Property Construction</li>
                        <li>Investments</li>
                        <li>Any Other Paid Service</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="row our-best-offer-inner">
            <div class="col-lg-6">
                <div class="heading-text">
                    <h2 class="pb-3">Property Management</h2>
                    <h4>We will help you to make your Barnland or a buildup which is currently of
                        no use to convert it into a handsome source of Income!</h4>
                    <li>Take advantage of our committed legal services to navigate the complexities
                        of land and property law. Our knowledgeable staff is here to offer professional
                        advice whether you're leasing, purchasing, selling, or handling property disputes.
</li>
                </div>
            </div>
            <div class="col-lg-6 order-first order-lg-last">
                <div class="Property-Disputes-img right">
                    <img src="{{asset('assets/img/property.jpg')}}" style="border-radius: 10px;" class="img-fluid" alt="">
                </div>
            </div>
        </div>
        <div class="row our-best-offer-inner">
            <div class="col-lg-6">
                <div class="Property-Disputes-img left">
                    <img src="{{asset('assets/img/Loan-Disputes.png')}}" class="img-fluid" alt="">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="heading-text">
                    <h2 class="pb-3">Loan Disputes</h2>
                    <h3 class="fw-bold">Apply Loan</h3>
                    <ul class="ps-4">
                        <li>For Residential</li>
                        <li>For Agricultural</li>
                    </ul>
                    <h3 class="fw-bold">Disputes</h3>
                    <ul class="ps-4">
                        <li>Loan Deferments and Reconstruction</li>
                        <li>One Time Settlements with bank agent against collateral security.</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="row our-best-offer-inner">
            <div class="col-lg-6">
                <div class="heading-text">
                    <h2 class="pb-3">Civil Matters</h2>
                    <ul class="ps-4">
                        <li>Law Suits</li>
                        <li>Claims</li>
                        <li>Litigations</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-6 order-first order-lg-last">
                <div class="Property-Disputes-img right">
                    <img src="{{asset('assets/img/civil-matters.png')}}" class="img-fluid" alt="">
                </div>
            </div>
        </div>
        <div class="row our-best-offer-inner">
            <div class="col-lg-6">
                <div class="Property-Disputes-img left">
                    <img src="{{asset('assets/img/criminal-matters.png')}}" class="img-fluid" alt="">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="heading-text">
                    <h2 class="pb-3">Criminal Matters & Offence</h2>
                    <h3 class="fw-bold">Types of Criminal Offence</h3>
                    <ul class="ps-4">
                        <li>Violent Crimes</li>
                        <li>Property Crimes</li>
                        <li>Sex Crimes</li>
                        <li>Traffic Offences</li>
                        <li>Drug Crimes</li>
                        <li>Public Order Crimes</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="row our-best-offer-inner">
            <div class="col-lg-6">
                <div class="heading-text">
                    <h2 class="pb-3">Matrimonial Disputes</h2>
                    <ul class="ps-4">
                        <li>Medical/Accident</li>
                        <li>Travel/Stay</li>
                        <li>Product/ Usage</li>
                    </ul>
                    <h5>Our committed legal services are designed to support mediation and the search
                        for cooperative solutions while assisting couples in navigating these complications.
                    </h5>
                </div>
            </div>
            <div class="col-lg-6 order-first order-lg-last">
                <div class="Property-Disputes-img right">
                    <img src="{{asset('assets/img/Matrimonial.png')}}" class="img-fluid" alt="">
                </div>
            </div>
        </div>
        <div class="row our-best-offer-inner">
            <div class="col-lg-6">
                <div class="Property-Disputes-img left">
                    <img src="{{asset('assets/img/NRI-Legal.png')}}" class="img-fluid" alt="">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="heading-text">
                    <h2 class="pb-3">NRI Legal Rights</h2>
                    <ul class="ps-4">
                        <li>Property Rights</li>
                        <li>Marriage & Divorce</li>
                        <li>Child Custody</li>
                        <li>Maintenance and Alimony</li>
                        <li>Citizenship and Immigration Rights</li>
                    </ul>
                    <h5>Our legal knowledge goes beyond resolving marital conflicts and property issues to
                        ensure just results for NRI men and women. We provide them with knowledgeable
                        legal advice and strategic advocacy that is catered to the specifics of their
                        international situation.</h5>
                </div>
            </div>
        </div>
        <div class="row our-best-offer-inner">
            <div class="col-lg-6">
                <div class="heading-text">
                    <h2 class="pb-3">Commercial Investments</h2>
                    <h5>As legal consultants, we are experts at negotiating the complex world of business
                        ventures, offering thorough advice to protect your rights. Your business
                        investments will be carried out precisely and in conformity with existing
                        regulations thanks to our, legal experience which covers everything from
                        contract negotiations and due diligence to compliance and risk management.
                    </h5>
                </div>
            </div>
            <div class="col-lg-6 order-first order-lg-last">
                <div class="Property-Disputes-img right">
                    <img src="{{asset('assets/img/Commercial.png')}}" class="img-fluid" alt="">
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
