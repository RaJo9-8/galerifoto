@php
    $level = Auth::user()->level ?? null;
@endphp

 
@if($level == 3)
 <aside class="main-sidebar sidebar-dark-primary elevation-4">
  <a href="{{ url('/') }}" class="brand-link">
      <img src="{{ asset('dist/img/AdminLTELogo.png') }}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">Monitoring Ekskul</span>
    </a>
    <div class="sidebar">
<ul class="nav nav-pills nav-sidebar flex-column">
    <li class="nav-item">
        <a href="{{ route('absensi.tampil') }}" class="nav-link">
            <i class="nav-icon fas fa-calendar-check"></i>
            <p>Lihat Absensi</p>
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('nilai.tampil') }}" class="nav-link">
            <i class="nav-icon fas fa-file-alt"></i>
            <p>Lihat Nilai</p>
        </a>
    </li>


    <li class="nav-item">
        <a href="{{ route('pendaftaran.input') }}" class="nav-link">
            <i class="nav-icon fas fa-edit"></i>
            <p>Daftar Ekskul</p>
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('pendaftaran.tampil') }}" class="nav-link">
            <i class="nav-icon fas fa-edit"></i>
            <p>Ekskul</p>
        </a>
    </li>
</ul>
    </div>
</aside>
@endif

