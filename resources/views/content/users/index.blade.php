@extends('layouts/contentNavbarLayout')

@section('title', 'Users')

@section('content')
  <div class="container-xxl flex-grow-1 container-p-y">

    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Users List</h5>
        <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm">
          <i class="ti ti-plus"></i> Add User
        </a>
      </div>

      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-striped" id="users-table" width="100%">
            <thead class="table-light">
              <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Created</th>
                <th class="text-center">Actions</th>
              </tr>
            </thead>
          </table>
        </div>
      </div>
    </div>

  </div>
@endsection

@push('scripts')
  <script>
    $(function() {
      $('#users-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('users.index') }}",
        columns: [{
            data: 'id'
          },
          {
            data: 'name'
          },
          {
            data: 'email'
          },
          {
            data: 'role',
            defaultContent: ''
          },
          {
            data: 'created_at'
          },
          {
            data: 'actions',
            orderable: false,
            searchable: false,
            className: 'text-center'
          }
        ]
      });
    });

    // DELETE
    $(document).on('click', '.delete-user', function() {
      let id = $(this).data('id');
      if (!confirm('Delete this user?')) return;

      $.ajax({
        url: "/users/" + id,
        type: "DELETE",
        data: {
          _token: "{{ csrf_token() }}"
        },
        success: res => {
          if (res.success) $('#users-table').DataTable().ajax.reload();
        }
      });
    });
  </script>
@endpush
