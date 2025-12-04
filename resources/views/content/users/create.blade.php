@extends('layouts/contentNavbarLayout')

@section('title', 'Add User')

@section('content')
  <form id="usersForm" method="POST" class="card mb-6" action="{{ route('users.store') }}" enctype="multipart/form-data"
    autocomplete="off">
    @csrf
    <div class="card-body">
      <div class="d-flex align-items-start align-items-sm-center gap-6">
        <img src="{{ asset('assets/img/avatars/1.png') }}" alt="user-avatar" class="d-block w-px-100 h-px-100 rounded"
          id="uploadedAvatar" />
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
    </div>

    <div class="card-body pt-0 mb-4">
      <div class="row pt-4">
        {{-- Name --}}
        <div class="col-md-6 form-control-validation mb-5">
          <div class="form-floating form-floating-outline">
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
              placeholder="Enter your name" value="{{ old('name') }}" autofocus />
            <label for="name">Name</label>
          </div>
          @error('name')
            <div class="text-danger mt-1">{{ $message }}</div>
          @enderror
        </div>

        {{-- Email --}}
        <div class="col-md-6 form-control-validation mb-5">
          <div class="form-floating form-floating-outline">
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
              placeholder="Enter your email" value="{{ old('email') }}" />
            <label for="email">Email</label>
          </div>
          @error('email')
            <div class="text-danger mt-1">{{ $message }}</div>
          @enderror
        </div>

        {{-- Password --}}
        <div class="col-md-6 form-password-toggle form-control-validation mb-5">
          <div class="input-group input-group-merge">
            <div class="form-floating form-floating-outline">
              <input type="password" id="password" class="form-control  @error('password') is-invalid @enderror"
                name="password" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                aria-describedby="password" />
              <label for="password">Password</label>
            </div>
            <span class="input-group-text cursor-pointer"><i class="icon-base ri ri-eye-off-line icon-20px"></i></span>
          </div>
          @error('password')
            <div class="text-danger mt-1">{{ $message }}</div>
          @enderror
        </div>

        {{-- Role Dropdown --}}
        <div class="col-md-6 form-control-validation mb-5">
          <div class="form-floating form-floating-outline">
            <select id="role" name="role" class="form-select @error('role') is-invalid @enderror">
              <option value="">Select Role</option>
              @foreach ($roles as $role)
                <option value="{{ $role->id }}" {{ old('role') == $role->id ? 'selected' : '' }}>
                  {{ $role->name }}
                </option>
              @endforeach
            </select>
            <label for="role">Role</label>
          </div>
          @error('role')
            <div class="text-danger mt-1">{{ $message }}</div>
          @enderror
        </div>
      </div>

      @error('error')
        <div class="alert alert-danger">{{ $message }}</div>
      @enderror

      <div class="mt-6 text-center">
        <button type="submit" class="btn btn-primary px-5 me-3">Save</button>
        <button type="reset" class="btn btn-outline-danger me-3">Reset</button>
        <a href="{{route('users')}}" class="btn btn-outline-secondary">Cancel</a>
      </div>
    </div>

  </form>
@endsection

<!-- Page Scripts -->
@section('page-script')
  @vite(['resources/assets/js/users.js'])
@endsection
