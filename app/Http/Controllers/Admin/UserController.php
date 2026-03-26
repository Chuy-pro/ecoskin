<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.users.index');
    }

    public function dataTable()
    {
        $currentUser = auth()->user();
        $currentUserId = $currentUser->id;
        $users = User::with('roles')->orderBy('created_at', 'desc')->get();

        $data = $users->map(function ($user) use ($currentUserId, $currentUser) {
            $isSelf     = $user->id === $currentUserId;
            $badgeColor = $user->is_active ? 'success' : 'danger';
            $badgeText  = $user->is_active ? 'Activo' : 'Inactivo';
            $btnToggle  = $user->is_active ? 'Desactivar' : 'Activar';

            // Role badge
            $roleName  = $user->getRoleNames()->first() ?? 'cliente';
            $roleColor = ($roleName === 'admin' || $roleName === 'alpha_admin') ? 'warning' : 'secondary';
            if ($roleName === 'alpha_admin') $roleColor = 'danger';
            
            $alphaBadge = $user->is_alpha ? ' <span class="badge bg-dark">Alpha</span>' : '';
            $roleBadge = '<span class="badge bg-' . $roleColor . ' text-dark">'
                . ucfirst(str_replace('_', ' ', $roleName)) . '</span>' . $alphaBadge;

            $selfWarning = $isSelf
                ? '<span class="text-muted small fst-italic"><i class="bi bi-person-check me-1"></i>Tú</span>'
                : '';

            // Rol Admin o Alpha?
            $isTargetAdmin = $user->hasAnyRole(['admin', 'alpha_admin']) || $user->is_alpha;
            
            // Solo el Alpha puede editar a otros admins, o el propio admin a sí mismo
            $canEdit = $isSelf || !$isTargetAdmin || $currentUser->is_alpha;

            $editBtn = $canEdit ?
                '<button type="button" class="btn btn-sm btn-outline-info me-1 edit-user-btn" title="Editar" data-id="' . $user->id . '">'
                . '<i class="bi bi-pencil-square"></i></button>' : '';

            $toggleBtn = ($isSelf || $user->is_alpha || ($isTargetAdmin && !$currentUser->is_alpha)) ? '' :
                '<button type="button" class="btn btn-sm btn-outline-primary me-1" onclick="toggleUserStatus(' . $user->id . ')">'
                . $btnToggle . '</button>';

            // Solo el Alpha puede cambiar roles de admin, o asignar rol admin
            $canChangeRole = !$isSelf && (!$isTargetAdmin || $currentUser->is_alpha);
            $roleBtn = $canChangeRole ?
                '<button class="btn btn-sm btn-outline-warning" title="Cambiar Rol" onclick="changeRole(' . $user->id . ', \'' . $roleName . '\')">'
                . '<i class="bi bi-person-gear"></i></button>' : '';

            // Los admin no se pueden borrar (según requerimiento)
            $isDeletable = !$isSelf && !$isTargetAdmin;
            $deleteBtn = $isDeletable ?
                '<button class="btn btn-sm btn-outline-danger ms-1" title="Eliminar" onclick="deleteUser(' . $user->id . ')">'
                . '<i class="bi bi-trash"></i></button>' : '';

            return [
                'id'      => $user->id,
                'name'    => $user->name . ($isSelf ? ' <span class="badge bg-info text-dark ms-1">Tú</span>' : '') . ($user->is_alpha ? ' <i class="bi bi-patch-check-fill text-primary ms-1" title="Alpha Admin"></i>' : ''),
                'email'   => $user->email,
                'role'    => $roleBadge,
                'status'  => '<span class="badge bg-' . $badgeColor . '">' . $badgeText . '</span>',
                'actions' => $selfWarning . $editBtn . $toggleBtn . $roleBtn . $deleteBtn,
            ];
        });

        return response()->json(['data' => $data]);
    }

    public function toggleStatus(User $user)
    {
        $currentUser = auth()->user();
        $isTargetAdmin = $user->hasAnyRole(['admin', 'alpha_admin']) || $user->is_alpha;

        // Prevent self-deactivation, alpha deactivation, or admin deactivation by non-alpha
        if ($user->id === $currentUser->id || $user->is_alpha || ($isTargetAdmin && !$currentUser->is_alpha)) {
            return response()->json(['success' => false, 'message' => 'No tienes permiso para cambiar el estado de este usuario.'], 403);
        }

        $user->is_active = !$user->is_active;
        $user->save();

        return response()->json(['success' => true]);
    }

    public function assignRole(Request $request, User $user)
    {
        $currentUser = auth()->user();

        // Prevent changing own role
        if ($user->id === $currentUser->id) {
            return response()->json(['success' => false, 'message' => 'No puedes cambiar tu propio rol.'], 403);
        }

        $request->validate(['role' => 'required|string|in:admin,cliente']);

        // Solo el Alpha puede asignar el rol 'admin'
        if ($request->role === 'admin' && !$currentUser->is_alpha) {
            return response()->json(['success' => false, 'message' => 'Solo el Administrador Alfa puede crear otros administradores.'], 403);
        }

        // Si el usuario ya es admin y se le quiere quitar, solo el Alpha puede hacerlo si es otro admin
        if ($user->hasAnyRole(['admin', 'alpha_admin']) && !$currentUser->is_alpha) {
             return response()->json(['success' => false, 'message' => 'Solo el Administrador Alfa puede revocar el rol de administrador.'], 403);
        }

        $user->syncRoles([$request->role]);

        return response()->json(['success' => true, 'role' => $request->role]);
    }

    public function edit(User $user)
    {
        $currentUser = auth()->user();

        // Check if regular admin is trying to edit another admin
        if ($user->hasRole('admin') && !$currentUser->is_alpha && $user->id !== $currentUser->id) {
            return response()->json(['success' => false, 'message' => 'Solo el Administrador Alfa puede editar a otros administradores.'], 403);
        }

        // Determinar si el usuario actual puede cambiar la contraseña del usuario objetivo:
        // - Alpha Admin: puede cambiar la contraseña de TODOS
        // - Admin regular: solo puede cambiar su propia contraseña (no la del Alpha ni la de otros admins)
        $targetIsAlpha   = $user->is_alpha;
        $targetIsAdmin   = $user->hasAnyRole(['admin', 'alpha_admin']);
        $currentIsAlpha  = $currentUser->is_alpha;

        $canChangePassword = $currentIsAlpha
            || ($user->id === $currentUser->id)
            || (!$targetIsAlpha && !$targetIsAdmin);

        return response()->json([
            'success' => true,
            'user' => [
                'id'                  => $user->id,
                'name'                => $user->name,
                'email'               => $user->email,
                'can_change_password' => $canChangePassword,
            ]
        ]);
    }

    public function update(Request $request, User $user)
    {
        $currentUser = auth()->user();

        // Bloquear edición de otro admin si no eres Alpha
        if ($user->hasAnyRole(['admin', 'alpha_admin']) && !$currentUser->is_alpha && $user->id !== $currentUser->id) {
            return response()->json(['success' => false, 'message' => 'Solo el Administrador Alfa puede editar a otros administradores.'], 403);
        }

        // Verificar permisos de cambio de contraseña
        $targetIsAlpha  = $user->is_alpha;
        $targetIsAdmin  = $user->hasAnyRole(['admin', 'alpha_admin']);
        $currentIsAlpha = $currentUser->is_alpha;
        $isSelf         = $user->id === $currentUser->id;

        $canChangePassword = $currentIsAlpha || $isSelf || (!$targetIsAlpha && !$targetIsAdmin);

        $rules = [
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ];

        if ($request->filled('password')) {
            if (!$canChangePassword) {
                return response()->json(['success' => false, 'message' => 'No tienes permiso para cambiar la contraseña de este usuario.'], 403);
            }
            $rules['password'] = 'required|string|min:8|confirmed';
        }

        $request->validate($rules);

        $data = $request->only('name', 'email');
        if ($request->filled('password') && $canChangePassword) {
            $data['password'] = bcrypt($request->password);
        }

        $user->update($data);

        return response()->json(['success' => true, 'message' => 'Usuario actualizado correctamente.']);
    }

    public function destroy(User $user)
    {
        // Prevent self-deletion
        if ($user->id === auth()->id()) {
            return response()->json(['success' => false, 'message' => 'No puedes eliminar tu propia cuenta.'], 403);
        }

        // Los administradores no se pueden borrar (según requerimiento)
        if ($user->is_alpha || $user->hasAnyRole(['admin', 'alpha_admin'])) {
            return response()->json(['success' => false, 'message' => 'Los administradores no pueden ser eliminados.'], 403);
        }

        // Delete avatar if exists
        if ($user->avatar) {
            $path = public_path($user->avatar);
            if (file_exists($path)) {
                unlink($path);
            }
        }

        $user->delete();

        return response()->json(['success' => true, 'message' => 'Usuario eliminado correctamente.']);
    }
}
