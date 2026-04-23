@extends('layouts.app')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-6 text-center">
        <div class="card border-0 shadow-sm p-4">
            <div class="card-body">
                <i class="fas fa-envelope-open-text fa-4x text-primary mb-4"></i>
                <h4 class="fw-bold">Verifikasi Email Kamu</h4>
                <p class="text-muted">Sebelum lanjut, silakan klik link verifikasi yang baru saja kami kirimkan ke email kamu.</p>
                
                @if (session('message'))
                    <div class="alert alert-success">Link verifikasi baru telah dikirim!</div>
                @endif

                <form action="{{ route('verification.send') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-primary px-4 mt-3">Kirim Ulang Email Verifikasi</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection