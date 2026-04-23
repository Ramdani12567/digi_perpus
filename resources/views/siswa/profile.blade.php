@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm text-center py-4">
            <div class="card-body">
                <div class="bg-primary text-white rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; font-size: 30px;">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <h5 class="fw-bold">{{ Auth::user()->name }}</h5>
                <p class="text-muted small">{{ Auth::user()->role }}</p>
                <hr>
                <div class="text-start">
                    <label class="small text-muted">NISN</label>
                    <p class="fw-bold">{{ Auth::user()->member->nisn }}</p>
                    <label class="small text-muted">Username</label>
                    <p class="fw-bold">{{ Auth::user()->username }}</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="fw-bold mb-4">Pengaturan Akun</h5>
                <form action="#" method="POST"> @csrf @method('PUT')
                    <div class="mb-3">
                        <label>Nama Lengkap</label>
                        <input type="text" class="form-control" value="{{ Auth::user()->name }}">
                    </div>
                    <div class="mb-3">
                        <label>Password Baru (Kosongkan jika tidak ganti)</label>
                        <input type="password" name="password" class="form-control">
                    </div>
                    <button class="btn btn-primary">Update Profil</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection