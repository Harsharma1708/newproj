@extends('layouts.default')

@section('content')
<div id="content" class="site-content">
    <div class="page_header_default style_one">
        <div class="parallax_cover">
            <img src="{{ asset('assets/images/contact.png') }}" alt="bg_image" class="cover-parallax">
        </div>
        <div class="page_header_content">
            <div class="auto-container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="banner_title_inner">
                            <div class="title_page">Contact Us</div>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="breadcrumbs creote">
                            <ul class="breadcrumb m-auto">
                                <li><a href="{{ url('/home') }}">Home</a></li>
                                <li class="active">Contact Us</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="pd_top_90"></div>
    <section class="contact-section col-lg-12">
        <div class="pd_top_80"></div>
        <div class="container position-relative overflow-hidden">
            <div class="position-absolute top-0 start-0 w-100 h-100" style="background-size: cover; background-position: center; filter: blur(10px);"></div>
            <div class="pd_top_50"></div>

            <!-- Success message dikhao agar mile -->
            @if(session('success'))
            <div style="text-align:center; padding: 20px; background: #d4edda; border: 1px solid #c3e6cb; border-radius: 8px; color: #155724; font-size: 20px; margin-bottom: 20px;">
                {{ session('success') }}
            </div>
            @endif

            <!-- Centered message above contact info & form -->
            <div class="row">
                <div class="col-lg-12 text-center mb-4">
                    <h2>We love meeting new people and <br>helping them.</h2>
                </div>
                <br>
            </div>

            <div class="row">
                <!-- Left Contact Info -->
                <div class="col-lg-5 col-md-6 col-sm-6 col-xs-12">
                    <div class="footer_widgets get_in_touch_foo contact_details" style="padding: 20px; background: #f9f9f9; border-radius: 8px;">
                        <h4>Contact</h4>
                        <p><strong>Phone:</strong><br>
                            <i class="fa fa-phone"></i> +91 7208079856 <br>
                            <i class="fa fa-phone"></i> +91 9819079856
                        </p>
                        <p><strong>Email:</strong><br>
                            <i class="fa fa-envelope"></i> info@intersect4.com
                        </p>
                        <p><strong>Registered Office:</strong><br>
                            2202, Maple – Tower 2,<br>
                            Runwal Greens, Goregaon Mulund Link Road,<br>
                            Mulund, Mumbai, Maharashtra – 400 080
                        </p>
                        <p><strong>Head Office:</strong><br>
                            1107, Gera Imperium Rise,<br>
                            Opp. Wipro Circle, Hinjewadi Phase 2,<br>
                            Pune, Maharashtra - 411057
                        </p>
                        <p><strong>Nagpur Office:</strong><br>
                            14-A, Ayodhya Nagar,<br>
                            Nagpur, Maharashtra – 440 024
                        </p>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="col-lg-7 col-md-6 col-sm-6 col-xs-12">
                    <div class="contact_form_box_all type_two">
                        <form action="{{ route('contact.store') }}" method="POST" novalidate onsubmit="return showSubmitAlert()">
                            @csrf
                            <div class="row">
                                <div class="col-lg-6 mb-3">
                                    <input
                                        type="text"
                                        name="your-name"
                                        value="{{ session('success') ? '' : old('your-name') }}"
                                        required
                                        placeholder="Name"
                                        class="form-control @error('your-name') is-invalid @enderror">
                                    @error('your-name')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="col-lg-6 mb-3">
                                    <input
                                        type="email"
                                        name="your-email"
                                        value="{{ session('success') ? '' : old('your-email') }}"
                                        required
                                        placeholder="Email"
                                        class="form-control @error('your-email') is-invalid @enderror">
                                    @error('your-email')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="col-lg-6 mb-3">
                                    <input
                                        type="tel"
                                        name="number"
                                        value="{{ session('success') ? '' : old('number') }}"
                                        placeholder="Number"
                                        class="form-control @error('number') is-invalid @enderror">
                                    @error('number')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="col-lg-6 mb-3">
                                    <input
                                        type="text"
                                        name="your-subject"
                                        value="{{ session('success') ? '' : old('your-subject') }}"
                                        required
                                        placeholder="Subject"
                                        class="form-control @error('your-subject') is-invalid @enderror">
                                    @error('your-subject')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="col-lg-12 mb-3">
                                    <textarea
                                        name="your-message"
                                        rows="7"
                                        required
                                        placeholder="Message"
                                        class="form-control @error('your-message') is-invalid @enderror">{{ session('success') ? '' : old('your-message') }}</textarea>
                                    @error('your-message')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="d-flex justify-content-end mt-3 col-12">
                                    <button type="submit" class="contact-theme-btn theme-btn five">
                                        <span class="cta-button-text" style="font-family: 'Frame 33', sans-serif;">
                                            Get in tauch
                                        </span>
                                    </button>
                                </div>
                            </div>
                        </form>
                        @if(session('success'))
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                alert("{{ session('success') }}");

                                var successMessage = document.getElementById('success-message');
                                if (successMessage) {
                                    // Scroll with offset -80px (adjust if needed)
                                    var yOffset = -80;
                                    var y = successMessage.getBoundingClientRect().top + window.pageYOffset + yOffset;
                                    window.scrollTo({
                                        top: y,
                                        behavior: 'smooth'
                                    });
                                }
                            });

                            function showSubmitAlert() {
                                alert('Submitting your message...');
                                return true; // allow form submission
                            }
                        </script>
                        @endif


                        <div class="pd_bottom_90"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="pd_bottom_90"></div>
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <iframe
                    width="100%"
                    height="500"
                    id="gmap_canvas"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2762.2743218372107!2d73.71511373792144!3d18.596151666937377!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2bbb98e08c485%3A0x88605aadb7c213a6!2sGera%27s%20Imperium%20Rise!5e1!3m2!1sen!2sin!4v1690376338242!5m2!1sen!2sin"
                    frameborder="0"
                    scrolling="no"
                    marginheight="0"
                    marginwidth="0"
                    style="border-radius: 15px;"></iframe>
            </div>
        </div>
    </div>
</div>
@endsection