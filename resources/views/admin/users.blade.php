<x-app-admin>
        <div class="container mt-5">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="m-0">Users</h1>
                <p>List of registered users</p>
                <a href="{{ route('users.create') }}" class="btn btn-primary mb-3">Add User</a>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td class="text-center">
                                <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning btn-sm text-white">
                                    Edit
                                </a>
                                
                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                
                @if($users->isEmpty())
                    <div class="text-center py-4">
                        <p class="text-muted">Belum ada data user.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-admin>