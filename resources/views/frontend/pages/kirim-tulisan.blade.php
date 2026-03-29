@extends('frontend.layouts.app', ['title' => 'Kirim Tulisan'])

@section('content')

<!-- Start breadcrumb Area -->
<div class="rbt-breadcrumb-default ptb--100 ptb_md--50 ptb_sm--30 bg-gradient-1">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-inner text-center">
                    <h2 class="title">Kirim Tulisan</h2>
                    <ul class="page-list">
                        <li class="rbt-breadcrumb-item"><a href="{{ url('/') }}">Beranda</a></li>
                        <li>
                            <div class="icon-right"><i class="feather-chevron-right"></i></div>
                        </li>
                        <li class="rbt-breadcrumb-item active">Kirim Tulisan</li>
                    </ul>
                </div>
                <p class="text-center mt-3 text-white" style="font-size: 1.15rem; max-width: 600px; margin: 0 auto; line-height: 1.6;">Bagikan karya, gagasan, dan pengalaman Anda untuk dipublikasikan di website Pesantren An-Nur.</p>
            </div>
        </div>
    </div>
</div>
<!-- End Breadcrumb Area -->

<div class="rbt-contact-area rbt-contact-form bg-color-white rbt-section-gap">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <div class="rbt-address" style="height: 100%;">
                    <div class="icon">
                        <i class="feather-file-text"></i>
                    </div>
                    <div class="inner">
                        <h4 class="title">Ketentuan Penulisan</h4>
                        <p class="mb-2"><i class="feather-check-circle text-primary"></i> <strong>Orisinalitas:</strong> Karya wajib orisinal dan bukan hasil plagiasi.</p>
                        <p class="mb-2"><i class="feather-check-circle text-primary"></i> <strong>Tema General & Edukatif:</strong> Relevan dengan nilai-nilai keislaman, pendidikan secara global, maupun dinamika seputar dunia pesantren.</p>
                        <p class="mb-2"><i class="feather-check-circle text-primary"></i> <strong>Sopan & Bijak:</strong> Bebas dari unsur SARA, hoaks, provokasi, serta politik praktis.</p>
                        <p class="mb-2"><i class="feather-check-circle text-primary"></i> <strong>Penyuntingan:</strong> Redaksi berhak mengedit judul dan tata bahasa tanpa mengubah substansi.</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-8 col-md-12 col-sm-12 col-12">
                <div class="rbt-contact-form contact-form-style-1 max-width-auto">
                    <h3 class="title">Formulir Pengiriman</h3>
                    
                    @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>Berhasil!</strong> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif

                    <form id="submission-form" method="POST" action="{{ route('submission.store') }}" enctype="multipart/form-data" class="rainbow-dynamic-form row mt--15">
                        @csrf
                        <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                            <div class="form-group">
                                <input id="author_name" name="author_name" type="text" value="{{ old('author_name') }}" required>
                                <label>Nama Lengkap *</label>
                                @error('author_name') <small class="text-danger d-block mt-1">{{ $message }}</small> @enderror
                                <span class="focus-border"></span>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                            <div class="form-group">
                                <input id="author_email" name="author_email" type="email" value="{{ old('author_email') }}" required>
                                <label>Email Aktif *</label>
                                @error('author_email') <small class="text-danger d-block mt-1">{{ $message }}</small> @enderror
                                <span class="focus-border"></span>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                            <div class="form-group">
                                <input id="author_phone" name="author_phone" type="text" value="{{ old('author_phone') }}">
                                <label>No. WhatsApp</label>
                                @error('author_phone') <small class="text-danger d-block mt-1">{{ $message }}</small> @enderror
                                <span class="focus-border"></span>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                            <div class="form-group">
                                <input id="title" name="title" type="text" value="{{ old('title') }}" required>
                                <label>Judul Tulisan *</label>
                                @error('title') <small class="text-danger d-block mt-1">{{ $message }}</small> @enderror
                                <span class="focus-border"></span>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <textarea id="content" name="content" required rows="8">{{ old('content') }}</textarea>
                                <label>Ketik atau paste isi tulisan Anda di sini... *</label>
                                @error('content') <small class="text-danger d-block mt-1">{{ $message }}</small> @enderror
                                <span class="focus-border"></span>
                            </div>
                        </div>

                        <div class="col-12 mt--20">
                            <!-- For file inputs, standard bootstrap layout often works better than floating labels -->
                            <div class="mb-3">
                                <label for="attachment" class="form-label" style="font-size: 14px; font-weight: 500;">Lampiran Pendukung (Opsional - PDF/DOC/Gambar, Max 5MB)</label>
                                <input class="form-control" id="attachment" name="attachment" type="file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                @error('attachment') <small class="text-danger d-block mt-1">{{ $message }}</small> @enderror
                            </div>
                        </div>

                        <div class="col-12 mt--30">
                            <div class="form-submit-group">
                                <button type="submit" class="rbt-btn btn-md btn-gradient hover-icon-reverse w-100">
                                    <span class="icon-reverse-wrapper">
                                        <span class="btn-text">KIRIM SEKARANG</span>
                                        <span class="btn-icon"><i class="feather-send"></i></span>
                                        <span class="btn-icon"><i class="feather-send"></i></span>
                                    </span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
