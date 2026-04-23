@extends('layouts.app')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-5 col-lg-4">
        <div class="card shadow border-0 rounded-4 mt-4">
            <div class="card-header bg-white border-0 text-center pt-4 pb-0">
                <div class="bg-primary text-white rounded-circle d-inline-flex justify-content-center align-items-center shadow-sm mb-3" style="width: 60px; height: 60px; font-size: 1.5rem;">
                    <i class="fa-solid fa-lock"></i>
                </div>
                <h4 class="fw-bold text-dark mb-0">Admin Login</h4>
                <p class="text-muted small">Sign in to manage employees</p>
            </div>
            <div class="card-body p-4 pt-2">
                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small text-uppercase">Email Address</label>
                        <div class="input-group shadow-sm">
                            <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-envelope text-muted"></i></span>
                            <input type="email" name="email" class="form-control border-start-0 ps-0 @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="admin@example.com" required autofocus>
                        </div>
                        @error('email') <div class="text-danger small mt-1"><i class="fa-solid fa-circle-exclamation me-1"></i>{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted small text-uppercase">Password</label>
                        <div class="input-group shadow-sm">
                            <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-key text-muted"></i></span>
                            <input type="password" name="password" class="form-control border-start-0 ps-0" placeholder="••••••••" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold shadow-sm rounded-3">
                        <i class="fa-solid fa-right-to-bracket me-2"></i>Login securely
                    </button>
                </form>
            </div>
        </div>
        
        <div class="text-center mt-4 text-muted small">
            <p>&copy; {{ date('Y') }} Employee Management System</p>
        </div>
    </div>
</div>
@endsection
