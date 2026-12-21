<div>
    <!-- ======= Top Bar ======= -->
<section id="topbar" class="d-none d-lg-block">
    <div class="container d-flex">
      <div class="contact-info mr-auto">
        <ul>
          <li><i class="icofont-envelope"></i><a href="mailto:smkn.1.sepa@gmail.com">smkn.1.sepa@gmail.com</a></li>
          <li><i class="icofont-phone"></i> </li>
          <li><i class="icofont-clock-time icofont-flip-horizontal"></i> </li>
        </ul>

      </div>
      @php $sosmed = \App\Models\Pengaturan::first(); @endphp
      <div class="social-links">
        <a href="{{ filled($sosmed->facebook ?? null) ? $sosmed->facebook : '#' }}" class="facebook" target="_blank" rel="noopener" aria-label="Facebook"><i class="icofont-facebook"></i></a>
        <a href="{{ filled($sosmed->twitter ?? null) ? $sosmed->twitter : '#' }}" class="twitter" target="_blank" rel="noopener" aria-label="Twitter"><i class="icofont-twitter"></i></a>
        <a href="{{ filled($sosmed->instagram ?? null) ? $sosmed->instagram : '#' }}" class="instagram" target="_blank" rel="noopener" aria-label="Instagram"><i class="icofont-instagram"></i></a>
        <a href="{{ filled($sosmed->youtube ?? null) ? $sosmed->youtube : '#' }}" class="youtube" target="_blank" rel="noopener" aria-label="YouTube"><i class="icofont-youtube"></i></a>
      </div>
    </div>
  </section>

  <!-- ======= Header ======= -->
  <header id="header">
    <div class="container d-flex">

      <div class="logo mr-auto">
        
        <h1 class="text-light">
          <img width="40" height="40" src="{{ \App\Support\ImageOptimizer::url('images/LOGO_SMK.png', 96, 82) }}" alt="Logo SMKN 1 Seputih Agung" class="rounded-circle mr-2" loading="eager" decoding="async">
            <a href="home"><span>SMKN1-Sepa</span></a>
          </h1>
        <!-- Uncomment below if you prefer to use an image logo -->
        <!-- <a href="index.html"><img src="assets/img/logo.png" alt="" class="img-fluid"></a>-->
      </div>

      <nav class="nav-menu d-none d-lg-block">
        <ul>
          <li class="{{ Request::is('beranda') ? 'active' : '' }}">
              <a href="{{ url('beranda') }}">Beranda</a>
          </li>

          <li class="drop-down {{ Request::is('sejarah*') || Request::is('visi-misi*') || Request::is('portofolio*') || Request::is('struktur-organisasi*') || Request::is('denah*') || Request::is('logo*') || Request::is('akreditasi*') ? 'active' : '' }}">
              <a href="#">Profil</a>
              <ul>
                  <li class="{{ Request::is('sejarah*') ? 'active' : '' }}">
                      <a href="{{ url('sejarah') }}#sejarah">Sejarah</a>
                  </li>
                  <li class="{{ Request::is('sejarah*') ? 'active' : '' }}">
                      <a href="{{ url('sejarah') }}#visi-misi">Visi dan Misi</a>
                  </li>
                  <li class="{{ Request::is('portfolio*') ? 'active' : '' }}">
                      <a href="{{ url('portofolio') }}#portfolio">Portofolio</a>
                  </li>
                  <li class="{{ Request::is('struktur/organisasi*') ? 'active' : '' }}">
                      <a href="{{ url('struktur/organisasi') }}">Struktur Organisasi</a>
                  </li>
                  <li class="{{ Request::is('contact*') ? 'active' : '' }}">
                      <a href="{{ url('contact') }}#contact">Denah Sekolah</a>
                  </li>
                  <li class="{{ Request::is('logo*') ? 'active' : '' }}">
                      <a href="{{ url('logo') }}">Logo</a>
                  </li>
                  <li class="{{ Request::is('akreditasi*') ? 'active' : '' }}">
                      <a href="{{ url('akreditasi') }}">Akreditasi dan Penghargaan</a>
                  </li>
              </ul>
          </li>
          
          <li class="drop-down {{ Request::is('sejarah*') || Request::is('peraturan-akademik*') || Request::is('eskul*') || Request::is('prestasi-siswa*') || Request::is('produk-siswa*') || Request::is('alumni*') ? 'active' : '' }}">
              <a href="#">Kesiswaan</a>
            <ul>
              <li class="{{ Request::is('peraturan-akademik*') ? 'active' : '' }}">
                  <a href="{{ route('peraturan-akademik') }}">Peraturan Akademik</a>
              </li>
              <li class="{{ Request::is('eskul*') ? 'active' : '' }}">
                      <a href="{{ url('/eskul') }}">Ekstrakurikuler</a>
                  </li>
              <li class="{{ Request::is('prestasi-siswa*') ? 'active' : '' }}">
                  <a href="{{ route('prestasi.siswa') }}">Prestasi Siswa</a>
              </li>
              <li class="{{ Request::is('produk-siswa*') ? 'active' : '' }}">
                  <a href="{{ route('produk.siswa') }}">Produk Siswa</a>
              </li>
              <li class="{{ Request::is('alumni*') ? 'active' : '' }}">
                  <a href="{{ route('alumni.public') }}">Alumni</a>
              </li>
            </ul>
          </li>
          <li class="drop-down {{ Request::is('hki*') || Request::is('show-logo-mou*') ? 'active' : '' }}">
              <a href="#">HKI</a>
            <ul>
              <li class="{{ Request::is('hki/mou*') || Request::is('show-logo-mou*') ? 'active' : '' }}">
                  <a href="{{ route('hki.mou') }}">MoU Kerjasama</a>
              </li>
              <li class="{{ Request::is('hki/prakerin*') ? 'active' : '' }}">
                  <a href="{{ route('hki.prakerin') }}">Praktik Kerja Industri</a>
              </li>
              <li class="{{ Request::is('hki/kunjungan-industri*') ? 'active' : '' }}">
                  <a href="{{ route('hki.kunjungan') }}">Kunjungan Industri</a>
              </li>
              <li class="{{ Request::is('hki/magang*') ? 'active' : '' }}">
                  <a href="{{ route('hki.magang') }}">Magang</a>
              </li>
            </ul>
          </li>
          @php $navJurusans = \App\Models\Jurusan::where('status', 'publish')->orderBy('id')->get(['name', 'slug']); @endphp
          <li class="drop-down {{ Request::is('jurusan*') ? 'active' : '' }}"><a href="javascript:void(0)">P.Keahlian</a>
            <ul>
              @foreach ($navJurusans as $navJur)
                <li class="{{ Request::is('jurusan/' . $navJur->slug) ? 'active' : '' }}">
                  <a href="{{ route('jurusan', $navJur->slug) }}">{{ $navJur->name }}</a>
                </li>
              @endforeach
            </ul>
          </li>
          <li class="drop-down {{ Request::is('kalender-pendidikan*') || Request::is('kelas-industri*') || Request::is('lsp*') || Request::is('spektrum-kurikulum*') || Request::is('tefa*') ? 'active' : '' }}">
            <a href="#">Kurikulum</a>
            <ul>
              <li class="{{ Request::is('kalender-pendidikan*') ? 'active' : '' }}">
                <a href="{{ route('kalender-pendidikan') }}">Kalender Pendidikan</a>
              </li>
              <li class="{{ Request::is('kelas-industri*') ? 'active' : '' }}">
                <a href="{{ route('kelas-industri') }}">Kelas Industri</a>
              </li>
              <li class="{{ Request::is('lsp*') ? 'active' : '' }}">
                <a href="{{ route('lsp') }}">LSP</a>
              </li>
              <li class="{{ Request::is('spektrum-kurikulum*') ? 'active' : '' }}">
                <a href="{{ route('spektrum-kurikulum') }}">Spektrum Kurikulum</a>
              </li>
              <li class="{{ Request::is('tefa*') ? 'active' : '' }}">
                <a href="{{ route('tefa') }}">Tefa</a>
              </li>
            </ul>
          </li>
          <li class="drop-down {{ Request::is('berita*') || Request::is('pengumuman*')|| Request::is('agenda*') ? 'active' : '' }}"><a href="">Informasi</a>
            <ul>
              <li class="{{ Request::is('berita*') ? 'active' : '' }}">
                <a href="{{ url('berita') }}#berita">Berita Sekolah</a>
              </li>
              <li class="{{ Request::is('pengumuman*') ? 'active' : '' }}">
                <a href="{{ url('pengumuman') }}">Pengumuman Sekolah</a>
              </li>
              <li class="{{ Request::is('agenda*') ? 'active' : '' }}">
                <a href="{{ url('agenda') }}">Agenda Sekolah</a>
              </li>
              <li class="{{ Request::is('galeri_foto*') ? 'active' : '' }}">
                <a href="{{ route('galeri_foto') }}">Galeri Foto</a>
              </li>
              <li class="{{ Request::is('galeri_video*') ? 'active' : '' }}">
                <a href="{{ route('galeri_video') }}">Galeri Video</a>
              </li>
              <li class="{{ Request::is('contact*') ? 'active' : '' }}">
                <a href="{{ url('contact') }}#contact">Kontak</a>
              </li>
            </ul>
          </li>
          
          

        </ul>
      </nav><!-- .nav-menu -->

    </div>
  </header><!-- .header -->

  @php
    $teksBerjalan = \App\Models\TeksBerjalan::published()->orderBy('id')->pluck('teks')->filter()->values();
  @endphp
  @if ((request()->is('/') || request()->is('beranda')) && $teksBerjalan->isNotEmpty())
    @php
      $marqueeText = $teksBerjalan->implode('     •     ');
      $marqueeDuration = max(15, min(90, (int) ceil(mb_strlen($marqueeText) / 6)));
    @endphp
    <div id="marquee-bar">
      <div class="marquee-track" style="animation-duration: {{ $marqueeDuration }}s">{{ $marqueeText }}</div>
    </div>
  @endif
</div>