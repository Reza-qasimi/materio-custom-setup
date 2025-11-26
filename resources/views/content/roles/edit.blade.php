
@extends('layouts/contentNavbarLayout')

@section('title', 'Edit Role')

@section('page-style')
    <link href="{{ asset('assets/css/roles.css') }}" rel="stylesheet">
@endsection

@section('content')

    <div class="container">
        <div class="row justify-content-center">
            <div class="card col-12 col-lg-10 col-xl-9 mb-5 mt-4 p-4 pt-4">
                <h4 class="text-center fs-4 text-orange">
                    Edit <span class="text-blue">Role</span>
                </h4>

                <form action="{{ route('roles.update', $role->id) }}" method="POST" class="p-1">
                    @csrf
                    @method('PUT')

                    <!-- Name and Label in one row -->
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" value="{{ old('name', @$role->name) }}"
                                class="form-control @error('name') is-invalid @enderror" name="name"
                                placeholder="Enter The Name" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="label" class="form-label">Label</label>
                            <input type="text" value="{{ old('label', @$role->label) }}"
                                class="form-control @error('label') is-invalid @enderror" name="label"
                                placeholder="Enter The Label" required>
                            @error('label')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Permissions Section -->
                    <div class="mb-3">
                        <label class="form-label d-block mb-3">Assign Permissions</label>

                        <!-- Scrollable container for all devices -->
                        <div class="permissions-container">
                            @foreach ($permissions as $category => $perms)
                                <div class="permission-category mb-4">
                                    <div class="category-header mb-3">
                                        <h6 class="text-uppercase fw-bold text-primary mb-0 border-bottom pb-2">
                                            {{ $category }}
                                        </h6>
                                    </div>
                                    <div class="row g-2 gx-4 ps-2">
                                        @foreach ($perms as $permission)
                                            <div class="col-sm-6 col-lg-3">
                                                <div class="form-check p-2 border rounded bg-light">
                                                    <input class="form-check-input" type="checkbox" name="permissions[]"
                                                        value="{{ $permission->id }}" id="permission_{{ $permission->id }}"
                                                        {{ isset($selectedPermissions) && in_array($permission->id, $selectedPermissions) ? 'checked' : '' }}>
                                                    <label class="form-check-label w-100"
                                                        for="permission_{{ $permission->id }}">
                                                        <small class="d-block">{{ $permission->label }}</small>
                                                    </label>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @error('permissions')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger mt-4">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="mt-5 pb-2 d-flex justify-content-center gap-3">
                        <a href="{{ route('roles') }}" class="btn btn-secondary px-4">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>



@endsection
@section('page-script')

@endsection
