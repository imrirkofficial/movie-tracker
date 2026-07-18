@extends('layout')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .login-wrapper {
        width: 100%;
        max-width: 900px;
        display: flex;
        background: rgba(255, 255, 255, 0.95);
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        animation: fadeInUp 0.6s ease-out;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .login-left {
        flex: 1;
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
        padding: 3rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        position: relative;
        overflow: hidden;
    }

    .login-left::before {
        content: '';
        position: absolute;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(102, 126, 234, 0.1) 0%, transparent 70%);
        animation: rotate 20s linear infinite;
    }

    @keyframes rotate {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    .login-left-content {
        position: relative;
        z-index: 1;
        text-align: center;
    }

    .brand-icon {
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        box-shadow: 0 20px 40px rgba(102, 126, 234, 0.4);
        animation: bounce 2s ease-in-out infinite;
    }

    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }

    .brand-icon i {
        font-size: 3rem;
        color: #fff;
    }

    .brand-title {
        font-size: 2.5rem;
        font-weight: 800;
        color: #fff !important;
        margin-bottom: 0.5rem;
        letter-spacing: -1px;
    }

    .brand-tagline {
        color: rgba(255, 255, 255, 0.7) !important;
        font-size: 1rem;
    }

    .login-right {
        flex: 1;
        padding: 3rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .login-header {
        margin-bottom: 2rem;
    }

    .login-title {
        font-size: 1.75rem;
        font-weight: 700;
        color: #1a1a2e !important;
        margin-bottom: 0.5rem;
    }

    .login-subtitle {
        color: #6b7280 !important;
        font-size: 0.95rem;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-label {
        font-weight: 600;
        color: #374151 !important;
        margin-bottom: 0.5rem;
        display: block;
        font-size: 0.875rem;
    }

    .input-group {
        position: relative;
    }

    .input-icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
        z-index: 2;
    }

    .form-control-lg {
        padding: 0.875rem 1rem 0.875rem 2.75rem;
        border-radius: 12px;
        border: 2px solid #e5e7eb;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: #f9fafb;
    }

    .form-control-lg:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        background: #fff;
    }

    .btn-login {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        border-radius: 12px;
        padding: 1rem;
        font-weight: 600;
        font-size: 1rem;
        color: #fff;
        transition: all 0.3s ease;
        box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        position: relative;
        overflow: hidden;
    }

    .btn-login::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.5s;
    }

    .btn-login:hover::before {
        left: 100%;
    }

    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 30px rgba(102, 126, 234, 0.4);
        color: #fff;
    }

    .error-message {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #dc2626;
        padding: 1rem;
        border-radius: 12px;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        animation: shake 0.5s ease;
    }

    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
    }

    .footer-text {
        text-align: center;
        margin-top: 2rem;
        color: #9ca3af !important;
        font-size: 0.8rem;
    }

    .features {
        margin-top: 2rem;
        display: flex;
        gap: 1.5rem;
        justify-content: center;
    }

    .feature-item {
        text-align: center;
        color: rgba(255, 255, 255, 0.7) !important;
        font-size: 0.75rem;
    }

    .feature-item i {
        display: block;
        font-size: 1.25rem;
        margin-bottom: 0.25rem;
        color: #667eea;
    }

    @media (max-width: 768px) {
        .login-wrapper {
            flex-direction: column;
            margin: 1rem;
        }

        .login-left {
            padding: 2rem;
        }

        .brand-icon {
            width: 70px;
            height: 70px;
        }

        .brand-icon i {
            font-size: 2rem;
        }

        .brand-title {
            font-size: 1.75rem;
        }

        .login-right {
            padding: 2rem;
        }
    }
</style>

<div class="login-wrapper">
    <div class="login-left">
        <div class="login-left-content">
            <div class="brand-icon">
                <i class="bi bi-collection-play"></i>
            </div>
            <h1 class="brand-title">Movie Tracker</h1>
            <p class="brand-tagline">Track your favorite movies & series</p>

            <div class="features">
                <div class="feature-item">
                    <i class="bi bi-speedometer2"></i>
                    Fast
                </div>
                <div class="feature-item">
                    <i class="bi bi-shield-check"></i>
                    Secure
                </div>
                <div class="feature-item">
                    <i class="bi bi-heart"></i>
                    Simple
                </div>
            </div>
        </div>
    </div>

    <div class="login-right">
        <div class="login-header">
            <h2 class="login-title">Sign In</h2>
            <p class="login-subtitle">Enter your credentials to access your watchlist</p>
        </div>

        @if($errors->any())
            <div class="error-message">
                <i class="bi bi-exclamation-circle-fill"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form action="{{ route('login.submit') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <div class="input-group">
                    <i class="bi bi-envelope-fill input-icon"></i>
                    <input type="email" name="email" class="form-control form-control-lg" placeholder="Enter your email" value="{{ old('email') }}" required autofocus>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <i class="bi bi-lock-fill input-icon"></i>
                    <input type="password" name="password" class="form-control form-control-lg" placeholder="Enter your password" required>
                </div>
            </div>

            <button type="submit" class="btn btn-login w-100">
                <i class="bi bi-box-arrow-in-right me-2"></i> Sign In
            </button>
        </form>

        <p class="footer-text">
            <i class="bi bi-shield-lock me-1"></i> Protected by secure encryption
        </p>
    </div>
</div>
@endsection
