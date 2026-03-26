@extends('layouts.admin')

@section('title', 'Gestión de Usuarios')

@section('content')
<div class="card admin-card">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-people me-2"></i>Lista de Usuarios</h5>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle" id="usersTable">
                <thead class="bg-light">
                    <tr>
                        <th class="d-none d-md-table-cell">ID</th>
                        <th>Nombre / Email</th>
                        <th class="d-none d-lg-table-cell">Rol</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody id="usersBody">
                    <tr>
                        <td colspan="6" class="text-center py-4">
                            <div class="spinner-border spinner-border-sm text-secondary me-2"></div>
                            Cargando usuarios...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Cambiar Rol -->
<div class="modal fade" id="roleModal" tabindex="-1" aria-labelledby="roleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <h6 class="modal-title" id="roleModalLabel">
                    <i class="bi bi-person-gear me-2"></i>Cambiar Rol
                </h6>
                <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small mb-3">Selecciona el nuevo rol para este usuario:</p>
                <div class="d-grid gap-2">
                    <button class="btn btn-outline-warning" onclick="applyRole('admin')">
                        <i class="bi bi-shield-fill me-2"></i>Administrador
                    </button>
                    <button class="btn btn-outline-secondary" onclick="applyRole('cliente')">
                        <i class="bi bi-person me-2"></i>Cliente
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Editar Usuario -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <h6 class="modal-title" id="editUserModalLabel">
                    <i class="bi bi-pencil me-2"></i>Editar Usuario
                </h6>
                <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal"></button>
            </div>
            <form id="editUserForm">
                @csrf
                <input type="hidden" id="edit_user_id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_name" class="form-label small fw-bold">Nombre</label>
                        <input type="text" class="form-control" id="edit_name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_email" class="form-label small fw-bold">Email</label>
                        <input type="email" class="form-control" id="edit_email" name="email" required>
                    </div>

                    {{-- Sección de contraseña (visible solo si tiene permiso) --}}
                    <div id="passwordSection" style="display:none;">
                        <hr class="my-3">
                        <p class="small text-muted mb-2"><i class="bi bi-lock me-1"></i> Cambiar contraseña <span class="text-muted">(dejar en blanco para no cambiar)</span></p>
                        <div class="mb-3">
                            <label for="edit_password" class="form-label small fw-bold">Nueva Contraseña</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="edit_password" name="password" minlength="8" placeholder="Mínimo 8 caracteres">
                                <button type="button" class="btn btn-outline-secondary" onclick="togglePasswordVisibility('edit_password', this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="edit_password_confirmation" class="form-label small fw-bold">Confirmar Contraseña</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="edit_password_confirmation" name="password_confirmation" minlength="8" placeholder="Repite la contraseña">
                                <button type="button" class="btn btn-outline-secondary" onclick="togglePasswordVisibility('edit_password_confirmation', this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-sm btn-primary">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    let selectedUserId = null;

    $(document).ready(function () {
        loadUsers();

        // Event delegation for Edit button
        $(document).on('click', '.edit-user-btn', function(e) {
            e.preventDefault();
            const userId = $(this).data('id');
            editUser(userId);
        });

        // Form submission for Edit User
        $('#editUserForm').on('submit', function(e) {
            e.preventDefault();
            const userId = $('#edit_user_id').val();
            $.ajax({
                url: `{{ url('/admin/users') }}/${userId}/update`,
                type: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    if (response.success) {
                        $('#editUserModal').modal('hide');
                        loadUsers();
                    }
                },
                error: function(xhr) {
                    alert(xhr.responseJSON?.message ?? 'Error al actualizar el usuario.');
                }
            });
        });
    });

    let isLoadingUsers = false;
    function loadUsers() {
        if (isLoadingUsers) return;
        isLoadingUsers = true;
        
        $.get("{{ route('admin.users.data') }}", function (response) {
            isLoadingUsers = false;
            let html = '';
            if (response.data.length === 0) {
                html = '<tr><td colspan="6" class="text-center text-muted py-4">No hay usuarios registrados.</td></tr>';
            } else {
                response.data.forEach(user => {
                    html += `
                        <tr>
                            <td class="text-muted small d-none d-md-table-cell">${user.id}</td>
                            <td>
                                <div class="fw-bold text-dark">${user.name}</div>
                                <div class="text-muted small">${user.email}</div>
                                <div class="d-lg-none mt-1"><span class="badge bg-light text-dark border small">${user.role}</span></div>
                            </td>
                            <td class="d-none d-lg-table-cell">${user.role}</td>
                            <td>${user.status}</td>
                            <td class="text-end">${user.actions}</td>
                        </tr>
                    `;
                });
            }
            $('#usersBody').html(html);
        });
    }

    function editUser(userId) {
        $.get(`{{ url('/admin/users') }}/${userId}/edit`, function(response) {
            if (response.success) {
                $('#edit_user_id').val(response.user.id);
                $('#edit_name').val(response.user.name);
                $('#edit_email').val(response.user.email);

                // Limpiar campos de contraseña
                $('#edit_password').val('');
                $('#edit_password_confirmation').val('');

                // Mostrar u ocultar sección de contraseña según permiso
                if (response.user.can_change_password) {
                    $('#passwordSection').show();
                } else {
                    $('#passwordSection').hide();
                }

                $('#editUserModal').modal('show');
            }
        }).fail(function(xhr) {
            alert(xhr.responseJSON?.message ?? 'Error al cargar los datos del usuario.');
        });
    }

    function toggleUserStatus(userId) {
        if (confirm('¿Cambiar el estado de este usuario?')) {
            $.post("{{ url('/admin/users') }}/" + userId + "/toggle-status", {
                _token: "{{ csrf_token() }}"
            }, function (response) {
                if (response.success) loadUsers();
            }).fail(function(xhr) {
                alert(xhr.responseJSON?.message ?? 'Error al cambiar el estado.');
            });
        }
    }

    function changeRole(userId, currentRole) {
        selectedUserId = userId;
        $('#roleModal').modal('show');
    }

    function applyRole(role) {
        if (!selectedUserId) return;

        $.ajax({
            url: "{{ url('/admin/users') }}/" + selectedUserId + "/assign-role",
            type: 'POST',
            data: { _token: "{{ csrf_token() }}", role: role },
            success: function (response) {
                if (response.success) {
                    $('#roleModal').modal('hide');
                    loadUsers();
                }
            },
            error: function (xhr) {
                alert(xhr.responseJSON?.message ?? 'Error al cambiar el rol.');
            }
        });
    }

    function deleteUser(userId) {
        if (confirm('¿Eliminar este usuario permanentemente? Esta acción no se puede deshacer.')) {
            $.ajax({
                url: "{{ url('/admin/users') }}/" + userId,
                type: 'POST',
                data: { _token: "{{ csrf_token() }}", _method: 'DELETE' },
                success: function (response) {
                    loadUsers();
                },
                error: function (xhr) {
                    alert(xhr.responseJSON?.message ?? 'Error al eliminar el usuario.');
                }
            });
        }
    }

    function togglePasswordVisibility(fieldId, btn) {
        const input = document.getElementById(fieldId);
        if (input.type === 'password') {
            input.type = 'text';
            btn.innerHTML = '<i class="bi bi-eye-slash"></i>';
        } else {
            input.type = 'password';
            btn.innerHTML = '<i class="bi bi-eye"></i>';
        }
    }
</script>
@endpush
