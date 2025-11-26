@php
    $isMenu = false;
    $navbarHideToggle = false;
@endphp

@extends('layouts/contentNavbarLayout')

@section('title', 'Users List')
@section('content')
    <div class="no-shadow card mb-5 p-5">

        <h4 class="text-center fs-4 text-orange">Roles <span class="text-blue">List</span>
        </h4>

        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('roles.create') }}" class="btn btn-sm btn-outline-primary">Add New Role</a>
        </div>

        @if ($errors->any())
            <ul class="alert alert-danger px-5 mt-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        {{ $dataTable->table() }}
    </div>

    <!-- Confirmation Modal -->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Confirmation</h5>
                    <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-0">
                    <p class="pt-2">Are you sure you want to delete this role?
                    </p>
                </div>
                <div class="modal-footer">
                    <form method="POST" id="deleteRoleForm" class="d-flex justify-content-end gap-2">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm px-4">Delete</button>
                        <button type="button" class="btn btn-secondary btn-sm px-4" data-bs-dismiss="modal">Cancel</button>
                    </form>
                </div>
            </div>
        </div>
    </div>



@endsection
@section('page-script')
    @include('layouts/sections/scripts/datatable')
    {{ $dataTable->scripts() }}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                const deleteButtons = document.querySelectorAll('.delete-role-btn');
                const deleteForm = document.getElementById('deleteRoleForm');

                deleteButtons.forEach(button => {
                    button.addEventListener('click', function() {
                        const roleId = this.getAttribute('data-role-id');
                        const action = `/roles/${roleId}/delete`;
                        deleteForm.setAttribute('action', action);
                    });
                });
            }, 500);


        });
    </script>
@endsection
