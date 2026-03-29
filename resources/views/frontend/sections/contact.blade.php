<div class="rbt-contact-area {{ $section->css_class ?? 'rbt-section-gap' }}">
    <!-- Contact Cards -->
    <div class="rbt-conatct-area bg-gradient-11 rbt-section-gap">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title text-center mb--60">
                        <span class="subtitle bg-secondary-opacity">{{ $section->subtitle ?? 'Contact Us' }}</span>
                        <h2 class="title">{!! $section->title ?? 'Contact Us <br> you can specify anything here.' !!}</h2>
                        <p class="description mt--20">{{ $section->description }}</p>
                    </div>
                </div>
            </div>
            <div class="row g-5">
                <div class="col-lg-4 col-md-6 col-sm-6 col-12 sal-animate" data-sal="slide-up" data-sal-delay="150" data-sal-duration="800">
                    <div class="rbt-address">
                        <div class="icon">
                            <i class="feather-headphones"></i>
                        </div>
                        <div class="inner">
                            <h4 class="title">Contact Phone Number</h4>
                            <p><a href="tel:{{ \App\Models\Setting::getByKey('contact_phone', '+444 555 666 777') }}">{{ \App\Models\Setting::getByKey('contact_phone', '+444 555 666 777') }}</a></p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6 col-12 sal-animate" data-sal="slide-up" data-sal-delay="200" data-sal-duration="800">
                    <div class="rbt-address">
                        <div class="icon">
                            <i class="feather-mail"></i>
                        </div>
                        <div class="inner">
                            <h4 class="title">Our Email Address</h4>
                            <p><a href="mailto:{{ \App\Models\Setting::getByKey('contact_email', 'admin@gmail.com') }}">{{ \App\Models\Setting::getByKey('contact_email', 'admin@gmail.com') }}</a></p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6 col-12 sal-animate" data-sal="slide-up" data-sal-delay="250" data-sal-duration="800">
                    <div class="rbt-address">
                        <div class="icon">
                            <i class="feather-map-pin"></i>
                        </div>
                        <div class="inner">
                            <h4 class="title">Our Location</h4>
                            <p>{!! nl2br(e(\App\Models\Setting::getByKey('contact_address', "5678 Main Road\ncities 580"))) !!}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Form & Image -->
    <div class="rbt-contact-address rbt-section-gapBottom">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6">
                    <div class="thumbnail">
                        @php
                            $formImage = \App\Models\Setting::getByKey('contact_form_image') ? \Illuminate\Support\Facades\Storage::url(\App\Models\Setting::getByKey('contact_form_image')) : asset('assets/images/about/contact.jpg');
                        @endphp
                        <img class="w-100 radius-6" src="{{ $formImage }}" alt="Contact Images">
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="rbt-contact-form contact-form-style-1 max-width-auto">
                        <div class="section-title text-start">
                            <span class="subtitle bg-primary-opacity">GET IN TOUCH</span>
                        </div>
                        <h3 class="title">Send Us a Message</h3>
                        
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form id="contact-form" method="POST" action="{{ route('contact.submit') }}" class="rainbow-dynamic-form max-width-auto">
                            @csrf
                            <div class="form-group">
                                <input name="name" id="name" type="text" required>
                                <label>Name</label>
                                <span class="focus-border"></span>
                            </div>
                            <div class="form-group">
                                <input name="email" id="email" type="email" required>
                                <label>Email</label>
                                <span class="focus-border"></span>
                            </div>
                            <div class="form-group">
                                <input type="text" id="subject" name="subject" required>
                                <label>Your Subject</label>
                                <span class="focus-border"></span>
                            </div>
                            <div class="form-group">
                                <textarea name="message" id="message" required></textarea>
                                <label>Message</label>
                                <span class="focus-border"></span>
                            </div>
                            <div class="form-submit-group">
                                <button name="submit" type="submit" id="submit" class="rbt-btn btn-md btn-gradient hover-icon-reverse w-100">
                                    <span class="icon-reverse-wrapper">
                                        <span class="btn-text">SEND MESSAGE</span>
                                    <span class="btn-icon"><i class="feather-arrow-right"></i></span>
                                    <span class="btn-icon"><i class="feather-arrow-right"></i></span>
                                    </span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Google Map -->
    <div class="rbt-google-map bg-color-white">
        @php
            $mapUrl = \App\Models\Setting::getByKey('google_map_embed_url', 'https://www.google.com/maps/embed?pb=!1m16!1m12!1m3!1d2965.0824050173574!2d-93.63905729999999!3d41.998507000000004!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!2m1!1sWebFilings%2C+University+Boulevard%2C+Ames%2C+IA!5e0!3m2!1sen!2sus!4v1390839289319');
        @endphp
        <iframe class="w-100" src="{{ $mapUrl }}" height="600" style="border:0" allowfullscreen="" loading="lazy"></iframe>
    </div>
</div>
