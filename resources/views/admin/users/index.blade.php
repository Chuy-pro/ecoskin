@extends('layouts.admin')

@section('title', 'Gestión de Usuarios')

@section('content')
<div class="card admin-card">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Lista de Usuarios</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle" id="usersTable">
                <thead class="bg-light">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody id="usersBody">
                    <!-- Cargado por JS -->
                    <tr>
                        <td colspan="5" class="text-center py-4">Cargando usuarios...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        loadUsers();
    });

    function loadUsers() {
        $.get("{{ route('admin.users.data') }}", function(response) {
            let html = '';
            response.data.forEach(user => {
                html += `
                    <tr>
                        <td>${user.id}</td>
                        <td>${user.name}</td>
                        <td>${user.email}</td>
                        <td>${user.status}</td>
                        <td class="text-end">
                            ${user.actions}
                        </td>
                    </tr>
                `;
            });
            $('#usersBody').html(html);
        });
    }

    function toggleUserStatus(userId) {
        if (confirm('¿Estás seguro de cambiar el estado de este usuario?')) {
            $.post("{{ url('/admin/users') }}/" + userId + "/toggle-status", {
                _token: "{{ csrf_token() }}"
            }, function(response) {
                if (response.success) {
                    loadUsers();
                }
            });
        }
    }
</script>
@endpush
