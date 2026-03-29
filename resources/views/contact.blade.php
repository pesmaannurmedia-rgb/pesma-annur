@extends('frontend.layouts.app')

@section('meta_title', 'Hubungi Kami')

@section('content')
<div class="rbt-breadcrumb-default ptb--100 ptb_md--50 ptb_sm--30 bg-gradient-1">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-inner text-center">
                    <h2 class="title">Hubungi Kami</h2>
                    <ul class="page-list">
                        <li class="rbt-breadcrumb-item"><a href="/">Beranda</a></li>
                        <li>
                            <div class="icon-right"><i class="feather-chevron-right"></i></div>
                        </li>
                        <li class="rbt-breadcrumb-item active">Kontak</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="rbt-contact-area rbt-section-gap bg-color-white">
    <div class="container">
        {{-- Success / Error Messages --}}
        @if(session('success'))
            <div class="row justify-content-center mb--40">
                <div class="col-lg-8">
                    <div class="rbt-callto-action rbt-cta-default style-3 bg-gradient-6 p-4 text-center" style="border-radius: 12px;">
                        <i class="feather-check-circle" style="font-size: 24px; color: #27ae60;"></i>
                        <p class="mb-0 mt-2" style="font-weight: 600;">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        @endif

        <div class="row g-5">
            {{-- Contact Info Side --}}
            <div class="col-lg-5 col-12">
                <div class="contact-address-section" style="background: linear-gradient(135deg, var(--color-primary) 0%, #6c5ce7 100%); border-radius: 16px; padding: 40px 30px; color: #fff; height: 100%;">
                    <h3 style="color: #fff; font-weight: 700; margin-bottom: 12px;">Mari Berkomunikasi</h3>
                    <p style="opacity: 0.85; margin-bottom: 30px; font-size: 15px; line-height: 1.6;">Silakan kirimkan pertanyaan, keluhan, atau masukan Anda. Tim kami akan segera merespons.</p>

                    @if(isset($settings['contact_phone']) && $settings['contact_phone'])
                    <div class="d-flex align-items-center mb-4">
                        <div style="background: rgba(255,255,255,0.15); width: 48px; height: 48px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 16px; flex-shrink: 0;">
                            <i class="feather-phone" style="color: #fff; font-size: 18px;"></i>
                        </div>
                        <div>
                            <small style="opacity: 0.7; display: block;">Telepon</small>
                            <a href="tel:{{ $settings['contact_phone'] }}" style="color: #fff; text-decoration: none; font-weight: 600; font-size: 16px;">{{ $settings['contact_phone'] }}</a>
                        </div>
                    </div>
                    @endif

                    @if(isset($settings['contact_email']) && $settings['contact_email'])
                    <div class="d-flex align-items-center mb-4">
                        <div style="background: rgba(255,255,255,0.15); width: 48px; height: 48px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 16px; flex-shrink: 0;">
                            <i class="feather-mail" style="color: #fff; font-size: 18px;"></i>
                        </div>
                        <div>
                            <small style="opacity: 0.7; display: block;">Email</small>
                            <a href="mailto:{{ $settings['contact_email'] }}" style="color: #fff; text-decoration: none; font-weight: 600; font-size: 16px;">{{ $settings['contact_email'] }}</a>
                        </div>
                    </div>
                    @endif

                    @if(isset($settings['contact_address']) && $settings['contact_address'])
                    <div class="d-flex align-items-start mb-4">
                        <div style="background: rgba(255,255,255,0.15); width: 48px; height: 48px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 16px; flex-shrink: 0;">
                            <i class="feather-map-pin" style="color: #fff; font-size: 18px;"></i>
                        </div>
                        <div>
                            <small style="opacity: 0.7; display: block;">Alamat</small>
                            <span style="font-weight: 600; font-size: 16px;">{{ $settings['contact_address'] }}</span>
                        </div>
                    </div>
                    @endif

                    {{-- Social Icons --}}
                    <div class="d-flex gap-2 mt--20 flex-wrap">
                        @if(isset($settings['social_facebook']) && $settings['social_facebook'])
                        <a href="{{ $settings['social_facebook'] }}" target="_blank" rel="noopener" style="background: rgba(255,255,255,0.15); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: all 0.3s;">
                            <i class="feather-facebook" style="color: #fff; font-size: 16px;"></i>
                        </a>
                        @endif
                        @if(isset($settings['social_instagram']) && $settings['social_instagram'])
                        <a href="{{ $settings['social_instagram'] }}" target="_blank" rel="noopener" style="background: rgba(255,255,255,0.15); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: all 0.3s;">
                            <i class="feather-instagram" style="color: #fff; font-size: 16px;"></i>
                        </a>
                        @endif
                        @if(isset($settings['social_youtube']) && $settings['social_youtube'])
                        <a href="{{ $settings['social_youtube'] }}" target="_blank" rel="noopener" style="background: rgba(255,255,255,0.15); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: all 0.3s;">
                            <i class="feather-youtube" style="color: #fff; font-size: 16px;"></i>
                        </a>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Contact Form Side --}}
            <div class="col-lg-7 col-12">
                <div style="background: #f8f9fb; border-radius: 16px; padding: 40px;">
                    <h4 style="font-weight: 700; margin-bottom: 24px;">Kirim Pesan</h4>

                    <form action="{{ route('contact.submit') }}" method="POST">
                        @csrf

                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="name" style="font-weight: 500; font-size: 14px; color: #666; display: block; margin-bottom: 6px;">Nama Lengkap</label>
                                <input type="text" name="name" id="name" value="{{ old('name') }}" 
                                       placeholder="Masukkan nama Anda" required
                                       style="width: 100%; border: 1px solid #e0e0e0; border-radius: 10px; padding: 12px 16px; background: #fff; font-size: 14px; outline: none; transition: border-color 0.3s;">
                                @error('name')
                                    <div style="color: #e74c3c; font-size: 12px; margin-top: 4px;">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="contact-email" style="font-weight: 500; font-size: 14px; color: #666; display: block; margin-bottom: 6px;">Alamat Email</label>
                                <input type="email" name="email" id="contact-email" value="{{ old('email') }}" 
                                       placeholder="contoh@email.com" required
                                       style="width: 100%; border: 1px solid #e0e0e0; border-radius: 10px; padding: 12px 16px; background: #fff; font-size: 14px; outline: none; transition: border-color 0.3s;">
                                @error('email')
                                    <div style="color: #e74c3c; font-size: 12px; margin-top: 4px;">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="subject" style="font-weight: 500; font-size: 14px; color: #666; display: block; margin-bottom: 6px;">Subjek</label>
                                <input type="text" name="subject" id="subject" value="{{ old('subject') }}"
                                       placeholder="Perihal pesan Anda" required
                                       style="width: 100%; border: 1px solid #e0e0e0; border-radius: 10px; padding: 12px 16px; background: #fff; font-size: 14px; outline: none; transition: border-color 0.3s;">
                                @error('subject')
                                    <div style="color: #e74c3c; font-size: 12px; margin-top: 4px;">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="message" style="font-weight: 500; font-size: 14px; color: #666; display: block; margin-bottom: 6px;">Isi Pesan</label>
                                <textarea name="message" id="message" rows="5" 
                                          placeholder="Tuliskan pesan Anda di sini..." required
                                          style="width: 100%; border: 1px solid #e0e0e0; border-radius: 10px; padding: 12px 16px; background: #fff; font-size: 14px; outline: none; resize: vertical; transition: border-color 0.3s;">{{ old('message') }}</textarea>
                                @error('message')
                                    <div style="color: #e74c3c; font-size: 12px; margin-top: 4px;">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <button type="submit" 
                                        style="background: linear-gradient(135deg, var(--color-primary) 0%, #6c5ce7 100%); color: #fff; border: none; border-radius: 50px; padding: 14px 36px; font-size: 15px; font-weight: 600; cursor: pointer; transition: all 0.3s; box-shadow: 0 4px 15px rgba(108, 92, 231, 0.3);">
                                    <i class="feather-send" style="margin-right: 8px;"></i> Kirim Pesan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Google Maps --}}
        @if(isset($settings['google_maps_embed']) && $settings['google_maps_embed'])
        <div class="row mt--60">
            <div class="col-12">
                <div style="border-radius: 16px; overflow: hidden; height: 350px;">
                    {!! $settings['google_maps_embed'] !!}
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
