@extends('layouts/blankLayout')

@section('title', 'New Password')

@section('page-style')
  @vite(['resources/assets/vendor/scss/pages/page-auth.scss'])
@endsection

@section('content')
  <div class="position-relative">
    <div class="authentication-wrapper authentication-basic container-p-y">
      <div class="authentication-inner py-6 mx-4">

        <!-- Card -->
        <div class="card p-sm-7 p-2">

          <!-- Logo -->
          <div class="app-brand justify-content-center mt-5">
            <a href="{{ url('/') }}" class="app-brand-link gap-3">
              <span class="app-brand-logo demo">@include('_partials.macros')</span>
              <span class="app-brand-text demo text-heading fw-semibold">{{ config('variables.templateName') }}</span>
            </a>
          </div>
          <!-- /Logo -->

          <!-- Reset Password Form -->
          <div class="card-body mt-1">
            <h4 class="mb-1">Reset Your Password 🔑</h4>
            <p class="mb-5">Enter your new password below to reset your account password</p>

            <form class="mb-5" action="{{ route('password.update') }}" method="POST">
              @csrf

              <input type="hidden" name="token" value="{{ $token }}">

              <!-- Email -->
              <div class="form-control-validation mb-5">
                <div class="form-floating form-floating-outline">
                  <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                    name="email" value="{{ old('email') }}" placeholder="Enter your email" required />
                  <label for="email">Email</label>
                </div>
                @error('email')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>

              <!-- New Password -->
              <div class="mb-5">
                <div class="form-password-toggle form-control-validation">
                  <div class="input-group input-group-merge">
                    <div class="form-floating form-floating-outline">
                      <input type="password" id="password" class="form-control @error('password') is-invalid @enderror"
                        name="password"
                        placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" required />
                      <label for="password">New Password</label>
                    </div>
                    <span class="input-group-text cursor-pointer" id="togglePassword">
                      <i class="icon-base ri ri-eye-off-line icon-20px"></i>
                    </span>
                  </div>
                  @error('password')
                    <div class="text-danger mt-1">{{ $message }}</div>
                  @enderror
                </div>
              </div>


              @if (session('msg'))
                <div class="alert alert-success mb-3">{{ session('msg') }}</div>
              @endif

              @error('error')
                <div class="alert alert-danger">{{ $message }}</div>
              @enderror

              <button type="submit" class="btn btn-primary d-grid w-100 mb-5">Reset Password</button>
            </form>

            <div class="text-center">
              <a href="{{ route('login') }}" class="d-flex align-items-center justify-content-center">
                <i class="icon-base ri ri-arrow-left-s-line scaleX-n1-rtl icon-20px me-1_5"></i>
                Back to login
              </a>
            </div>
          </div>
        </div>
        <!-- /Card -->

        <!-- Decorations -->
        <img src="{{ asset('assets/img/illustrations/tree-3.png') }}" alt="auth-tree"
          class="authentication-image-object-left d-none d-lg-block" />
        <img src="{{ asset('assets/img/illustrations/auth-basic-mask-light.png') }}"
          class="authentication-image d-none d-lg-block scaleX-n1-rtl" height="172" alt="triangle-bg" />
        <img src="{{ asset('assets/img/illustrations/tree.png') }}" alt="auth-tree"
          class="authentication-image-object-right d-none d-lg-block" />
      </div>
    </div>
  </div>

@endsection
