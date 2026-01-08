@extends('layouts.guest')

@section('content')
<div class="container text-center">

    <span class="badge bg-light text-dark px-4 py-2 rounded-pill mb-4">
        Saving Lives, One Cat at a Time
    </span>

    <h1 class="display-4 fw-bold mt-3">
        Welcome to <span class="text-orange">OnlyCats</span>
    </h1>

    <p class="text-muted fs-5 mt-3">
        Your trusted partner in cat rescue, adoption, and veterinary care.
        Every cat deserves a loving home and quality healthcare.
    </p>

    <a href="/cats" class="btn btn-orange btn-lg mt-4">
        Adopt a Cat Today
    </a>

    <div class="row mt-5 justify-content-center">
        <div class="col-md-3">
            <div class="card p-4">
                <h2 class="text-orange fw-bold">500+</h2>
                <p>Cats Rescued</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-4">
                <h2 class="text-orange fw-bold">350+</h2>
                <p>Adoptions</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-4">
                <h2 class="text-orange fw-bold">24/7</h2>
                <p>Emergency Care</p>
            </div>
        </div>
    </div>

</div>

<section id="about" class="section-about py-5">
    <div class="container">
        <div class="row align-items-center gy-5">

            {{-- LEFT --}}
            <div class="col-lg-6">
                <h2 class="fw-bold mb-4">
                    About <span class="text-orange">OnlyCats</span>
                </h2>

                <p class="text-muted">
                    Founded in 2015, OnlyCats has been dedicated to rescuing,
                    rehabilitating, and rehoming cats in need.
                </p>

                <p class="text-muted">
                    Our mission is to provide every cat with the love, care,
                    and medical attention they deserve. From rescue to adoption,
                    we are with them every step of the way.
                </p>

                <p class="text-muted">
                    From emergency rescue to medical treatment and adoption,
                    we provide a complete journey of care to ensure every cat
                    finds a safe and loving home.
                </p>

                <div class="d-flex flex-wrap gap-3 mt-4">
                    <div class="about-pill">🏆 Award Winning Care</div>
                    <div class="about-pill">👩‍⚕️ Expert Team</div>
                    <div class="about-pill">⏰ 24/7 Support</div>
                </div>
            </div>

            {{-- RIGHT --}}
            <div class="col-lg-6">
                <div class="row g-4">

                    <div class="col-6">
                        <img
                            src="{{ asset('images/about/about-cat-1.jpg') }}"
                            class="img-fluid rounded-4 shadow"
                            alt="About Cat 1">
                    </div>

                    <div class="col-6 position-relative">
                        <img
                            src="{{ asset('images/about/about-cat-2.jpg') }}"
                            class="img-fluid rounded-4 shadow"
                            alt="About Cat 2">

                        <div class="about-badge">
                            <h3 class="fw-bold mb-0">9+</h3>
                            <small>Years<br>of Dedicated Service</small>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>



<section id="services" class="py-5 bg-white">
    <div class="container text-center">
        <h2 class="fw-bold mb-4">
            Our <span class="text-orange">Services</span>
        </h2>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card p-4">🐾<h5>Cat Rescue</h5></div>
            </div>
            <div class="col-md-4">
                <div class="card p-4">❤️<h5>Cat Adoption</h5></div>
            </div>
            <div class="col-md-4">
                <div class="card p-4">🏥<h5>Cat Clinic</h5></div>
            </div>
        </div>
    </div>
</section>

<section id="cats" class="py-5">
    <div class="container text-center">

        <h2 class="fw-bold mb-3">
            Meet Our <span class="text-orange">Cats</span>
        </h2>

        <p class="text-muted mb-5">
            These adorable cats are waiting for their forever homes.
        </p>

        <div class="row g-4">

            {{-- LUNA --}}
            <div class="col-md-3">
                <div class="card p-3 h-100">
                    <img
                        src="{{ asset('images/cats/luna.jpg') }}"
                        class="img-cover"
                        alt="Luna">
                    <h5 class="fw-bold">Luna</h5>
                    <p class="text-muted small">
                        Playful & Affectionate
                    </p>
                    <a href="/login" class="btn btn-orange btn-sm mt-auto">
                        Adopt Luna
                    </a>
                </div>
            </div>

            {{-- OLIVER --}}
            <div class="col-md-3">
                <div class="card p-3 h-100">
                    <img
                        src="{{ asset('images/cats/oliver.jpg') }}"
                        class="img-cover"
                        alt="Oliver">
                    <h5 class="fw-bold">Oliver</h5>
                    <p class="text-muted small">
                        Calm & Gentle
                    </p>
                    <a href="/login" class="btn btn-orange btn-sm mt-auto">
                        Adopt Oliver
                    </a>
                </div>
            </div>

            {{-- MITTENS --}}
            <div class="col-md-3">
                <div class="card p-3 h-100">
                    <img
                        src="{{ asset('images/cats/mittens.jpg') }}"
                        class="img-cover"
                        alt="Mittens">
                    <h5 class="fw-bold">Mittens</h5>
                    <p class="text-muted small">
                        Independent & Sweet
                    </p>
                    <a href="/login" class="btn btn-orange btn-sm mt-auto">
                        Adopt Mittens
                    </a>
                </div>
            </div>

            {{-- WHISKERS --}}
            <div class="col-md-3">
                <div class="card p-3 h-100">
                    <img
                        src="{{ asset('images/cats/whiskers.jpg') }}"
                        class="img-cover"
                        alt="Whiskers">
                    <h5 class="fw-bold">Whiskers</h5>
                    <p class="text-muted small">
                        Energetic & Curious
                    </p>
                    <a href="/login" class="btn btn-orange btn-sm mt-auto">
                        Adopt Whiskers
                    </a>
                </div>
            </div>

        </div>

        <div class="mt-5">
            <a href="/login" class="btn btn-dark rounded-pill px-5">
                View All Available Cats
            </a>
        </div>

    </div>
</section>


<section id="contact" class="section-contact py-5">
    <div class="container">

        {{-- TITLE --}}
        <div class="text-center mb-5">
            <h2 class="fw-bold">
                Get in <span class="text-orange">Touch</span>
            </h2>
            <p class="text-muted">
                Have questions, want to adopt, or need help? We'd love to hear from you.
            </p>
        </div>

        <div class="row g-4 align-items-stretch">

            {{-- LEFT : FORM --}}
            <div class="col-lg-6">
                <div class="card contact-card p-4 h-100">
                    <h5 class="fw-bold mb-4">Send Us a Message</h5>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Full Name</label>
                        <input type="text" class="form-control rounded-pill px-4"
                               placeholder="Your name">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email Address</label>
                        <input type="email" class="form-control rounded-pill px-4"
                               placeholder="you@email.com">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Message</label>
                        <textarea class="form-control rounded-4 px-4 py-3"
                                  rows="4"
                                  placeholder="Tell us how we can help..."></textarea>
                    </div>

                    <button class="btn btn-orange rounded-pill py-2">
                        Send Message
                    </button>
                </div>
            </div>

            {{-- RIGHT : INFO --}}
            <div class="col-lg-6">
                <div class="d-flex flex-column gap-4">

                    {{-- PHONE --}}
                    <div class="card contact-info-card p-4">
                        <div class="d-flex align-items-start gap-3">
                            <div class="contact-icon">📞</div>
                            <div>
                                <h6 class="fw-bold mb-1">Phone</h6>
                                <p class="mb-0">+62 812-3456-7890</p>
                                <small class="text-muted">Mon – Fri, 9 AM – 6 PM</small>
                            </div>
                        </div>
                    </div>

                    {{-- EMAIL --}}
                    <div class="card contact-info-card p-4">
                        <div class="d-flex align-items-start gap-3">
                            <div class="contact-icon">✉️</div>
                            <div>
                                <h6 class="fw-bold mb-1">Email</h6>
                                <p class="mb-0">hello@onlycats.id</p>
                                <small class="text-muted">We reply within 24 hours</small>
                            </div>
                        </div>
                    </div>

                    {{-- LOCATION --}}
                    <div class="card contact-info-card p-4">
                        <div class="d-flex align-items-start gap-3">
                            <div class="contact-icon">📍</div>
                            <div>
                                <h6 class="fw-bold mb-1">Location</h6>
                                <p class="mb-0">
                                    Jl. Cat Lovers No. 12<br>
                                    Jakarta, Indonesia
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

@endsection
