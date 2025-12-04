@extends('layouts/contentNavbarLayout')

@section('title', 'Users List')

@section('content')
  <div class="card mb-5 p-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
      <h4 class="text-center fs-4 text-primary">Users List</h4>
      <a href="{{ route('users.create') }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-plus-lg me-1"></i>Add New
        User</a>
    </div>

    @error('error')
      <div class="alert alert-danger">{{ $message }}</div>
    @enderror

    <div class="table-responsive">
      {{ $dataTable->table(['class' => 'table nowrap']) }}
    </div>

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
          <p class="pt-2">Are you sure you want to delete this user?
          </p>
        </div>
        <div class="modal-footer">
          <form method="POST" id="deleteUserForm" class="d-flex justify-content-end gap-2">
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

  {!! $dataTable->scripts() !!}

  <script>
    document.addEventListener('click', function(e) {
      if (e.target.closest('.delete-user-btn')) {
        const button = e.target.closest('.delete-user-btn');
        const userId = button.getAttribute('data-user-id');
        const deleteForm = document.getElementById('deleteUserForm');
        deleteForm.action = `/users/${userId}/delete`;
      }
    });
  </script>
@endsection
