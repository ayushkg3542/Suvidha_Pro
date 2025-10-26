@extends('layouts.app')

@section('content')
<section class="get-in-touch">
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
                                <input type="tel" class="form-control" name="phone" name="phone" id="phone" placeholder="Phone">
                            </div>
                            <div class="mb-3">
                                <input type="text" class="form-control" name="subject" name="subject" id="subject" placeholder="Subject">
                            </div>
                            <div class="mb-3">
                                <textarea name="message" name="message" id="message" class="form-control" rows="4" placeholder="Your Message"></textarea>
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
                    $("#name").removeClass("is-invalid").siblings("p").removeClass("invalid-feedback").html('');
                    $("#email").removeClass("is-invalid").siblings("p").removeClass("invalid-feedback").html('');
                    $("#phone").removeClass("is-invalid").siblings("p").removeClass("invalid-feedback").html('');
                    $("#subject").removeClass("is-invalid").siblings("p").removeClass("invalid-feedback").html('');
                    $("#message").removeClass("is-invalid").siblings("p").removeClass("invalid-feedback").html('');
                } else {
                    if (errors.name) {
                        $("#name").addClass("is-invalid").siblings("p").addClass("invalid-feedback").html(errors.name);
                    } else {
                        $("#name").removeClass("is-invalid").siblings("p").removeClass("invalid-feedback").html('');
                    }
                    if (errors.email) {
                        $("#email").addClass("is-invalid").siblings("p").addClass("invalid-feedback").html(errors.email);
                    } else {
                        $("#email").removeClass("is-invalid").siblings("p").removeClass("invalid-feedback").html('');
                    }
                    if (errors.phone) {
                        $("#phone").addClass("is-invalid").siblings("p").addClass("invalid-feedback").html(errors.phone);
                    } else {
                        $("#phone").removeClass("is-invalid").siblings("p").removeClass("invalid-feedback").html('');
                    }
                    if (errors.subject) {
                        $("#subject").addClass("is-invalid").siblings("p").addClass("invalid-feedback").html(errors.subject);
                    } else {
                        $("#subject").removeClass("is-invalid").siblings("p").removeClass("invalid-feedback").html('');
                    }
                    if (errors.message) {
                        $("#message").addClass("is-invalid").siblings("p").addClass("invalid-feedback").html(errors.message);
                    } else {
                        $("#message").removeClass("is-invalid").siblings("p").removeClass("invalid-feedback").html('');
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
