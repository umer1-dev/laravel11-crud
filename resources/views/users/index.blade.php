<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Post') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h1>Users</h1>
                        <a href="{{ route('users.create') }}" class="btn btn-primary">Create User</a>
                    </div>

                    <table id="users-table" class="table table-striped table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
@push('scripts')
<script>
$(function() {
    $('#users-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route('users.data') }}',
        columns: [
            {data: 'id', name: 'id'},
            {data: 'name', name: 'name'},
            {data: 'email', name: 'email'},
            {
                data: 'id',
                render: function(id) {
                    return `
                        <a href="/users/${id}/edit" class="btn btn-sm btn-warning me-1">Edit</a>
                        <button data-id="${id}" class="btn btn-sm btn-danger delete-btn">Delete</button>
                    `;
                },
                orderable: false,
                searchable: false,
            }
        ]
    });

    $('#users-table').on('click', '.delete-btn', function() {
        if(confirm('Are you sure you want to delete this user?')) {
            let id = $(this).data('id');
            $.ajax({
                url: `/users/${id}`,
                type: 'DELETE',
                data: {_token: '{{ csrf_token() }}'},
                success: function() {
                    $('#users-table').DataTable().ajax.reload();
                }
            });
        }
    });
});
</script>
@endpush
</x-app-layout>


