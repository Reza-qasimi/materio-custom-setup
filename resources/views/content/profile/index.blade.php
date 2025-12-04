@extends('layouts/contentNavbarLayout')

@section('title', 'My Profile')

@section('content')

  <form method="POST" action="{{ route('profile.update') }}" class="card mb-6 pb-4" enctype="multipart/form-data">
    @csrf
    <div class="card-body">
      <div class="d-flex align-items-start align-items-sm-center gap-6 mb-4">
        <img src="{{ $user->profile_img ? asset($user->profile_img) : asset('assets/img/avatars/1.png') }}"
          alt="user-avatar" class="d-block w-px-100 h-px-100 rounded" id="uploadedAvatar" />
        <div class="button-wrapper">
          <label for="upload" class="btn btn-sm btn-primary me-3 mb-4" tabindex="0">
            <span class="d-none d-sm-block">Upload new photo</span>
            <i class="icon-base ri ri-upload-2-line d-block d-sm-none"></i>
            <input type="file" id="upload" class="profile-hidden-input" name="profile_img" hidden
              accept="image/png, image/jpeg" />
          </label>
          <button type="button" class="btn btn-sm btn-outline-danger profile-image-reset mb-4">
            <i class="icon-base ri ri-refresh-line d-block d-sm-none"></i>
            <span class="d-none d-sm-block">Reset</span>
          </button>
          <div>Allowed JPG, GIF or PNG.</div>
        </div>
      </div>

      <div class="row pt-5">
        <div class="col-md-4 form-control-validation mb-5">
          <div class="form-floating form-floating-outline">
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
              placeholder="Enter your name" value="{{ old('name', $user->name) }}" />
            <label for="name">Name</label>
          </div>
          @error('name')
            <div class="text-danger mt-1">{{ $message }}</div>
          @enderror
        </div>

        {{-- Email --}}
        <div class="col-md-4 form-control-validation mb-5">
          <div class="form-floating form-floating-outline">
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
              placeholder="Enter your email" value="{{ old('email', $user->email) }}" />
            <label for="email">Email</label>
          </div>
          @error('email')
            <div class="text-danger mt-1">{{ $message }}</div>
          @enderror
        </div>

        <div class="col-md-4 form-control-validation mb-5">
          <div class="form-floating form-floating-outline">
            <input type="text" class="form-control" value="{{ $user->role->label ?? '' }}" disabled />
            <label>Role</label>
          </div>
        </div>

      </div>

      @error('msg')
        <div class="alert alert-danger">{{ $message }}</div>
      @enderror

      <div class="mt-4 text-center">
        <button type="submit" class="btn btn-primary px-5">Save Changes</button>
      </div>
    </div>
  </form>

  {{-- Password Change --}}
  <form method="POST" action="{{ route('profile.password') }}" class="card mt-4 mb-6 pb-4">
    @csrf
    <div class="card-body">
      <h5>Change Password</h5>
      <div class="row pt-3">

        <div class="col-md-4 form-password-toggle form-control-validation mb-5">
          <div class="input-group input-group-merge">
            <div class="form-floating form-floating-outline">
              <input type="password" id="current_password"
                class="form-control  @error('current_password') is-invalid @enderror" name="current_password"
                placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                aria-describedby="current_password" />
              <label for="current_password">Current Password</label>
            </div>
            <span class="input-group-text cursor-pointer"><i class="icon-base ri ri-eye-off-line icon-20px"></i></span>
          </div>
          @error('current_password')
            <div class="text-danger mt-1">{{ $message }}</div>
          @enderror
        </div>

        <div class="col-md-4 form-password-toggle form-control-validation mb-5">
          <div class="input-group input-group-merge">
            <div class="form-floating form-floating-outline">
              <input type="password" id="password" class="form-control  @error('password') is-invalid @enderror"
                name="password" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                aria-describedby="password" />
              <label for="password">New Password</label>
            </div>
            <span class="input-group-text cursor-pointer"><i class="icon-base ri ri-eye-off-line icon-20px"></i></span>
          </div>
          @error('password')
            <div class="text-danger mt-1">{{ $message }}</div>
          @enderror
        </div>

        <div class="col-md-4 form-password-toggle form-control-validation mb-5">
          <div class="input-group input-group-merge">
            <div class="form-floating form-floating-outline">
              <input type="password" id="password_confirmation"
                class="form-control  @error('password_confirmation') is-invalid @enderror" name="password_confirmation"
                placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                aria-describedby="password_confirmation" />
              <label for="password_confirmation">Confirm New Password</label>
            </div>
            <span class="input-group-text cursor-pointer"><i class="icon-base ri ri-eye-off-line icon-20px"></i></span>
          </div>
          @error('password_confirmation')
            <div class="text-danger mt-1">{{ $message }}</div>
          @enderror
        </div>

      </div>

      @error('error')
        <div class="alert alert-danger">{{ $message }}</div>
      @enderror

      <div class="mt-5 text-center">
        <button type="submit" class="btn btn-warning">Change Password</button>
      </div>
    </div>
  </form>
@endsection
@section('page-script')
  @vite(['resources/assets/js/users.js'])
@endsection
