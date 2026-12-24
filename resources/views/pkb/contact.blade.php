@extends('layouts.public')

@section('module_nav')
<li class="{{ request()->is('pkb') ? 'active' : '' }}"><a href="{{ url('/pkb') }}">Beranda</a></li>
<li class="{{ request()->is('pkb/pengajuan') ? 'active' : '' }}"><a href="{{ url('/pkb/pengajuan') }}">Pengajuan</a></li>
<li class="{{ request()->is('pkb/cek-status') ? 'active' : '' }}"><a href="{{ url('/pkb/cek-status') }}">Cek Status</a></li>
@endsection

@section('title', 'Kontak — PKB ' . $instansi->nama_singkat . '')
@section('meta_description', 'Hubungi ' . $instansi->nama_singkat . ' — alamat, telepon, email, dan formulir kontak.')

@section('content')
    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
        <div class="heading">
            <div class="container">
                <div class="row d-flex justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1>Kontak</h1>
                        <p class="mb-0">{{ $instansi->nama_singkat }} selalu berusaha untuk memberikan pelayanan terbaik bagi masyarakat. Kami menyediakan berbagai kanal komunikasi untuk memudahkan Anda dalam menghubungi kami.</p>
                    </div>
                </div>
            </div>
        </div>
        <nav class="breadcrumbs">
            <div class="container">
                <ol>
                    <li><a href="{{ url('/pkb') }}">Beranda</a></li>
                    <li class="current">Kontak</li>
                </ol>
            </div>
        </nav>
    </div><!-- End Page Title -->

    <!-- Contact Section -->
    <section id="contact" class="contact section">

        <div class="mb-5" data-aos="fade-up" data-aos-delay="200">
            <iframe style="border:0; width: 100%; height: 300px;" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3958.2550599425804!2d112.56915807574296!3d-7.2117177708061435!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e780156b04382cf%3A0xfa7755d435604d4f!2sUPT%20Pengujian%20Kendaraan%20Bermotor%20Kabupaten%20Fakfak!5e0!3m2!1sid!2sid!4v1720000566683!5m2!1sid!2sid" frameborder="0" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div><!-- End Google Maps -->

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row gy-4">

                <div class="col-lg-4">
                    <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
                        <i class="bi bi-geo-alt flex-shrink-0"></i>
                        <div>
                            <h3>Alamat</h3>
                            <p>{{ $instansi->alamat . ', ' . $instansi->kode_pos }}</p>
                        </div>
                    </div><!-- End Info Item -->

                    <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
                        <i class="bi bi-telephone flex-shrink-0"></i>
                        <div>
                            <h3>Telepon</h3>
                            <p>{{ $instansi->telepon }}</p>
                        </div>
                    </div><!-- End Info Item -->

                    <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="500">
                        <i class="bi bi-envelope flex-shrink-0"></i>
                        <div>
                            <h3>Email</h3>
                            <p>{{ $instansi->email }}</p>
                        </div>
                    </div><!-- End Info Item -->

                    <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="600">
                        <i class="bi bi-google-play flex-shrink-0"></i>
                        <div>
                            <h3>Siap Kir {{ $instansi->nama_daerah }}</h3>
                            <p>
                                Unduh aplikasi resmi Siap Kir {{ $instansi->nama_daerah }} untuk kemudahan layanan pengujian kendaraan bermotor.
                                <a href="https://play.google.com/store/apps/details?id=com.inotafstudio.kirfakfak&pcampaignid=web_share" target="_blank">Klik di sini untuk mengunduh</a>.
                            </p>
                        </div>
                    </div><!-- End Info Item -->
                </div>


                <div class="col-lg-8">
                    <form action="{{ url('/pkb/contact') }}" method="post" class="php-email-form" data-aos="fade-up" data-aos-delay="200">@csrf
                        <div class="row gy-4">

                            <div class="col-md-6">
                                <input type="text" name="name" class="form-control" placeholder="Nama Anda" required="">
                            </div>

                            <div class="col-md-6 ">
                                <input type="email" class="form-control" name="email" placeholder="Email Anda" required="">
                            </div>

                            <div class="col-md-12">
                                <input type="text" class="form-control" name="subject" placeholder="Subjek" required="">
                            </div>

                            <div class="col-md-12">
                                <textarea class="form-control" name="message" rows="6" placeholder="Pesan" required=""></textarea>
                            </div>

                            <div class="col-md-12 text-center">
                                <div class="loading">Memuat</div>
                                <div class="error-message"></div>
                                <div class="sent-message">Pesan Anda telah terkirim. Terima kasih!</div>

                                <button type="submit">Kirim Pesan</button>
                            </div>

                        </div>
                    </form>
                </div><!-- End Contact Form -->

            </div>

        </div>

    </section><!-- /Contact Section -->
@endsection
