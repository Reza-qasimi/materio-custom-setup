@extends('layouts/blankLayout')

@section('title', 'Login')

@section('page-style')
  @vite(['resources/assets/vendor/scss/pages/page-auth.scss'])
@endsection

@section('content')
  <div class="position-relative">
    <div class="authentication-wrapper authentication-basic container-p-y">
      <div class="authentication-inner py-6 mx-4">
        <!-- Login -->
        <div class="card p-sm-7 p-2">
          <!-- Logo -->
          <div class="app-brand justify-content-center mt-5 mb-3">
            <a href="{{ url('/') }}" class="app-brand-link gap-3">
              <span class="app-brand-logo demo">@include('_partials.macros')</span>
              <span class="app-brand-text demo text-heading fw-semibold">{{ config('variables.templateName') }}</span>
            </a>
          </div>
          <!-- /Logo -->

          <div class="card-body mt-5">

            <form id="formAuthentication" class="mb-5" action="{{ route('login.post') }}" method="POST">
              @csrf
              <div class=" form-control-validation mb-5">
                <div class="form-floating form-floating-outline">
                  <input type="text" class="form-control @error('email') is-invalid @enderror" id="email"
                    name="email" placeholder="Enter your email" />
                  <label for="email">Email</label>
                </div>
                @error('email')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>

              <div class="mb-5">
                <div class="form-password-toggle form-control-validation">
                  <div class="input-group input-group-merge">
                    <div class="form-floating form-floating-outline">
                      <input type="password" id="password" class="form-control" name="password"
                        placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                        aria-describedby="password" />
                      <label for="password">Password</label>
                    </div>
                    <span class="input-group-text cursor-pointer"><i
                        class="icon-base ri ri-eye-off-line icon-20px"></i></span>
                  </div>
                </div>
              </div>

              @if (session('msg'))
                <div class="alert alert-info">{{ session('msg') }}</div>
              @endif

              @error('error')
                <div class="alert alert-danger">{{ $message }}</div>
              @enderror

              <div class="mb-5 pb-2 d-flex justify-content-between pt-2 align-items-center">
                <div class="form-check mb-0">
                  <input class="form-check-input" type="checkbox" id="remember-me" />
                  <label class="form-check-label" for="remember-me"> Remember Me </label>
                </div>
                <a href="{{ route('password.request') }}" class="float-end mb-1">
                  <span>Forgot Password?</span>
                </a>
              </div>
              <div class="mb-5">
                <button class="btn btn-primary d-grid w-100" type="submit">login</button>
              </div>
            </form>

          </div>
        </div>
        <!-- /Login -->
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
