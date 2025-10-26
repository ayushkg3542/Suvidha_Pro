<header>
    <div class="top_bar bg-primary p-2">
        <div class="container text-end">
            <a href="tel:+16478078604" class="text-white pe-4"><i class="fa-solid fa-phone text-primary"></i>+1 64780-78604</a>
            <a href="mailto:suvidha.nri@gmail.com" class="text-white"><i class="fa-regular fa-envelope text-primary"></i>suvidha.nri@gmail.com</a>
        </div>
    </div>
    <div class="container">
        <nav class="navbar navbar-expand-lg main_nav">
            <div class="container-fluid">
                <a class="navbar-brand" href="{{ route('home') }}"><img src="{{asset('assets/img/Logo.png')}}" class="img-fluid" alt=""></a>
                <!-- .......Clock........ -->
                <div class="clock-main">
                    <img src="{{asset('assets/img/india-flag.png')}}" class="img-fluid" alt="">
                    <div class="clock">
                        <div id="time"></div>
                        <div id="date"></div>
                    </div>
                </div>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                    <div class="col-xl-6 col-lg-7">
                        <ul class="navbar-nav">
                            <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="{{ route('home') }}">Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('about') }}">About Us</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('services') }}">Services</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link btn-primary rounded-5 px-4 conttact-btn" href="{{ route('contact') }}">Contact</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>
    </div>
</header>
