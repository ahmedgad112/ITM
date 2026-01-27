@extends('layouts.app')

@section('title', 'تسجيل الدخول')

@push('styles')
<style>
.auth-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    overflow: hidden;
    border: none;
}

.auth-card-header {
    background: rgba(255,255,255,0.1);
    border: none;
    padding: 2rem;
}

.auth-card-body {
    background: white;
    padding: 2rem;
}
</style>
@endpush

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="col-md-5">
        <div class="card auth-card">
            <div class="card-header auth-card-header text-white text-center">
                <div class="mb-3">
                    <i class="bi bi-building" style="font-size: 3rem;"></i>
                </div>
                <h3 class="mb-0">Information technology management</h3>
                <p class="mb-0 opacity-75">تسجيل الدخول</p>
            </div>
            <div class="card-body auth-card-body form-modern">
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-4">
                        <label for="username" class="form-label fw-bold">
                            <i class="bi bi-person"></i> اسم المستخدم
                        </label>
                        <input type="text" class="form-control form-control-lg @error('username') is-invalid @enderror" 
                               id="username" name="username" value="{{ old('username') }}" required autofocus
                               placeholder="أدخل اسم المستخدم">
                        @error('username')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label fw-bold">
                            <i class="bi bi-lock"></i> كلمة المرور
                        </label>
                        <input type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" 
                               id="password" name="password" required placeholder="أدخل كلمة المرور">
                        @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-primary btn-lg" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                            <i class="bi bi-box-arrow-in-right"></i> تسجيل الدخول
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
