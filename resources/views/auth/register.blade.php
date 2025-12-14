@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="card shadow-lg border-0 animate__animated animate__fadeInUp">
                <div class="card-header bg-gradient-success text-white text-center position-relative overflow-hidden">
                    <div class="bg-pattern"></div>
                    <h3 class="mb-0 position-relative z-index-1">
                        <i class="fas fa-user-plus me-2"></i>{{ __('Create Account') }}
                    </h3>
                    <p class="mb-0 position-relative z-index-1 opacity-75">Join our canteen management system</p>
                </div>

                <div class="card-body p-5">
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show animate__animated animate__shakeX" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Please fix the following errors:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register') }}" class="animate__animated animate__fadeIn">
                        @csrf

                        <div class="row mb-4">
                            <div class="col-md-8 offset-md-2">
                                <label for="name" class="form-label fw-bold">
                                    <i class="fas fa-user me-1"></i>{{ __('Full Name') }}
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-signature"></i></span>
                                    <input id="name" type="text" class="form-control form-control-lg @error('name') is-invalid @enderror"
                                           name="name" value="{{ old('name') }}" required autocomplete="name" autofocus
                                           placeholder="Enter your full name">
                                    @error('name')
                                        <div class="invalid-feedback animate__animated animate__fadeIn">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-8 offset-md-2">
                                <label for="email" class="form-label fw-bold">
                                    <i class="fas fa-envelope me-1"></i>{{ __('Email Address') }}
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-at"></i></span>
                                    <input id="email" type="email" class="form-control form-control-lg @error('email') is-invalid @enderror"
                                           name="email" value="{{ old('email') }}" required autocomplete="email"
                                           placeholder="Enter your email address">
                                    @error('email')
                                        <div class="invalid-feedback animate__animated animate__fadeIn">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-8 offset-md-2">
                                <label for="password" class="form-label fw-bold">
                                    <i class="fas fa-lock me-1"></i>{{ __('Password') }}
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-key"></i></span>
                                    <input id="password" type="password" class="form-control form-control-lg @error('password') is-invalid @enderror"
                                           name="password" required autocomplete="new-password"
                                           placeholder="Create a strong password">
                                    @error('password')
                                        <div class="invalid-feedback animate__animated animate__fadeIn">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="form-text">
                                    <small class="text-muted">Password must be at least 8 characters long</small>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-8 offset-md-2">
                                <label for="password-confirm" class="form-label fw-bold">
                                    <i class="fas fa-check-double me-1"></i>{{ __('Confirm Password') }}
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-check"></i></span>
                                    <input id="password-confirm" type="password" class="form-control form-control-lg"
                                           name="password_confirmation" required autocomplete="new-password"
                                           placeholder="Confirm your password">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-8 offset-md-2">
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-success btn-lg animate__animated animate__pulse animate__infinite">
                                        <i class="fas fa-user-plus me-2"></i>{{ __('Create Account') }}
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="text-center mt-4">
                            <p class="mb-0">Already have an account?
                                <a href="{{ route('login') }}" class="text-decoration-none fw-bold">
                                    <i class="fas fa-sign-in-alt me-1"></i>Sign In
                                </a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Password confirmation validation
document.getElementById('password-confirm').addEventListener('input', function() {
    const password = document.getElementById('password').value;
    const confirmPassword = this.value;

    if (password !== confirmPassword) {
        this.classList.add('is-invalid');
        this.nextElementSibling?.remove();
        const feedback = document.createElement('div');
        feedback.className = 'invalid-feedback animate__animated animate__fadeIn';
        feedback.innerHTML = '<i class="fas fa-exclamation-circle me-1"></i>Passwords do not match';
        this.parentNode.appendChild(feedback);
    } else {
        this.classList.remove('is-invalid');
        this.classList.add('is-valid');
        const existingFeedback = this.nextElementSibling;
        if (existingFeedback && existingFeedback.classList.contains('invalid-feedback')) {
            existingFeedback.remove();
        }
    }
});

// Add loading animation to form submission
document.querySelector('form').addEventListener('submit', function(e) {
    const submitBtn = this.querySelector('button[type="submit"]');
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Creating Account...';
    submitBtn.disabled = true;
});
</script>

<style>
.bg-gradient-success {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
}

.bg-pattern {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    opacity: 0.1;
    background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.1'%3E%3Ccircle cx='30' cy='30' r='4'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
}

.z-index-1 {
    z-index: 1;
}

.form-control-lg {
    border-radius: 0.5rem;
    border: 2px solid #e9ecef;
    transition: all 0.3s ease;
}

.form-control-lg:focus {
    border-color: #28a745;
    box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
}

.input-group-text {
    border-radius: 0.5rem 0 0 0.5rem;
    border: 2px solid #e9ecef;
    background-color: #f8f9fa;
}

.btn-lg {
    border-radius: 0.5rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border: none;
    transition: all 0.3s ease;
}

.btn-lg:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
}

.card {
    border-radius: 1rem;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
}

.animate__infinite {
    animation-iteration-count: infinite;
}

.form-text {
    font-size: 0.875rem;
}
</style>
@endsection
