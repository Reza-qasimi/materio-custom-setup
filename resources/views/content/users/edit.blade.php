@extends('layouts/contentNavbarLayout')

@section('title', 'Edit User')

@section('content')
  <form id="usersForm" method="POST" class="card mb-6" action="{{ route('users.update', $user->id) }}"
    enctype="multipart/form-data">

    @csrf
    @method('PUT')

    <div class="card-body">
      <div class="d-flex align-items-start align-items-sm-center gap-6">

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
    </div>

    <div class="card-body pt-0 mb-4">
      <div class="row pt-4">

        {{-- Name --}}
        <div class="col-md-6 form-control-validation mb-5">
          <div class="form-floating form-floating-outline">
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
              value="{{ old('name', $user->name) }}" placeholder="Enter name" autofocus />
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
              value="{{ old('email', $user->email) }}" placeholder="Enter email" />
            <label for="email">Email</label>
          </div>
          @error('email')
            <div class="text-danger mt-1">{{ $message }}</div>
          @enderror
        </div>

        {{-- Role --}}
        <div class="col-md-6 form-control-validation mb-5">
          <div class="form-floating form-floating-outline">
            <select id="role" name="role" class="form-select @error('role') is-invalid @enderror">
              <option value="">Select Role</option>
              @foreach ($roles as $role)
                <option value="{{ $role->id }}" {{ old('role', $user->role_id) == $role->id ? 'selected' : '' }}>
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
        <button type="submit" class="btn btn-primary px-5 me-3">Update</button>
        <a href="{{ route('users') }}" class="btn btn-outline-secondary">Cancel</a>
      </div>

    </div>

  </form>
@endsection

@section('page-script')
  @vite(['resources/assets/js/users.js'])
@endsection
