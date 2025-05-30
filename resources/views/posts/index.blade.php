<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Post') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h1>Posts</h1>
                        <a href="{{ route('posts.create') }}" class="btn btn-primary">Create Post</a>
                    </div>

                    <table id="posts-table" class="table table-striped table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Body</th>
                                <th>Status</th>
                                <th>User</th>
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
    $('#posts-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route('posts.data') }}',
        columns: [
            {data: 'id', name: 'id'},
            {data: 'title', name: 'title'},
            {data: 'body', name: 'body'},
            {data: 'status', name: 'status'},
            {data: 'user.name', name: 'user.name', defaultContent: ''},
            {
                data: 'id',
                render: function(id) {
                    return `
                        <a href="/posts/${id}/edit" class="btn btn-sm btn-warning me-1">Edit</a>
                        <button data-id="${id}" class="btn btn-sm btn-danger delete-btn">Delete</button>
                    `;
                },
                orderable: false,
                searchable: false,
            }
        ]
    });

    $('#posts-table').on('click', '.delete-btn', function() {
        if(confirm('Are you sure you want to delete this post?')) {
            let id = $(this).data('id');
            $.ajax({
                url: `/posts/${id}`,
                type: 'DELETE',
                data: {_token: '{{ csrf_token() }}'},
                success: function() {
                    $('#posts-table').DataTable().ajax.reload();
                }
            });
        }
    });
});
</script>
@endpush
</x-app-layout>
