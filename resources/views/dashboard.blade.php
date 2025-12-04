@extends('layouts.app')

@section('content')
<section class="hero d-flex align-items-center" style="height: 80vh; background-color: #f0f4ff; position: relative; overflow: hidden;">
    <div style="position: absolute; width: 200px; height: 200px; background: #2575fc; border-radius: 50%; top: -50px; right: -50px; opacity: 0.2;"></div>
    <div style="position: absolute; width: 300px; height: 300px; background: #6a11cb; border-radius: 50%; bottom: -100px; left: -100px; opacity: 0.15;"></div>

    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1 class="display-4 fw-bold mb-3" style="color: #2575fc;">Selamat datang, {{ auth()->user()->name }}!</h1>
                <p class="lead mb-4 text-secondary">Ini adalah landing page setelah login. Silakan pilih menu untuk memulai.</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('rumah-sakit.index') }}" class="btn btn-primary btn-lg px-4 fw-bold shadow">Kelola Rumah Sakit</a>
                    <a href="{{ route('pasien.index') }}" class="btn btn-outline-primary btn-lg px-4 fw-bold shadow">Kelola Pasien</a>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <div style="width: 100%; height: 300px; background: #2575fc; border-radius: 30px 0 0 30px; opacity: 0.1;"></div>
            </div>
        </div>
    </div>
</section>
@endsection
