@php
    $level = Auth::user()->level ?? null;
@endphp

@if($level == 2)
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
            <p>Absensi</p>
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('nilai.tampil') }}" class="nav-link">
            <i class="nav-icon fas fa-pen"></i>
            <p>Input Nilai</p>
        </a>
    </li>

</ul>
</div>
</aside>
@endif
