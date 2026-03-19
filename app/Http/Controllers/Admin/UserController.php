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
            $roleColor = $roleName === 'admin' ? 'warning' : 'secondary';
            $alphaBadge = $user->is_alpha ? ' <span class="badge bg-dark">Alpha</span>' : '';
            $roleBadge = '<span class="badge bg-' . $roleColor . ' text-dark">'
                . ucfirst($roleName) . '</span>' . $alphaBadge;

            $selfWarning = $isSelf
                ? '<span class="text-muted small fst-italic"><i class="bi bi-person-check me-1"></i>Tú</span>'
                : '';

            // Solo el Alpha puede editar a otros admins, o el propio admin a sí mismo
            $isAdmin = $user->hasRole('admin');
            $canEdit = $isSelf || !$isAdmin || $currentUser->is_alpha;

            $editBtn = $canEdit ?
                '<button type="button" class="btn btn-sm btn-outline-info me-1 edit-user-btn" title="Editar" data-id="' . $user->id . '">'
                . '<i class="bi bi-pencil-square"></i></button>' : '';

            $toggleBtn = ($isSelf || $user->is_alpha || ($isAdmin && !$currentUser->is_alpha)) ? '' :
                '<button type="button" class="btn btn-sm btn-outline-primary me-1" onclick="toggleUserStatus(' . $user->id . ')">'
                . $btnToggle . '</button>';

            // Solo el Alpha puede cambiar roles de admin, o asignar rol admin
            $canChangeRole = !$isSelf && ($roleName !== 'admin' || $currentUser->is_alpha);
            $roleBtn = $canChangeRole ?
                '<button class="btn btn-sm btn-outline-warning" title="Cambiar Rol" onclick="changeRole(' . $user->id . ', \'' . $roleName . '\')">'
                . '<i class="bi bi-person-gear"></i></button>' : '';

            // Los admin no se pueden borrar (según requerimiento)
            $isDeletable = !$isSelf && $roleName !== 'admin' && !$user->is_alpha;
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
        // Prevent self-deactivation or alpha deactivation
        if ($user->id === auth()->id() || $user->is_alpha) {
            return response()->json(['success' => false, 'message' => 'No puedes cambiar el estado de este usuario.'], 403);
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
        if ($user->hasRole('admin') && !$currentUser->is_alpha) {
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

        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ]
        ]);
    }

    public function update(Request $request, User $user)
    {
        $currentUser = auth()->user();

        // Check if regular admin is trying to update another admin
        if ($user->hasRole('admin') && !$currentUser->is_alpha && $user->id !== $currentUser->id) {
            return response()->json(['success' => false, 'message' => 'Solo el Administrador Alfa puede editar a otros administradores.'], 403);
        }

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        $user->update($request->only('name', 'email'));

        return response()->json(['success' => true, 'message' => 'Usuario actualizado correctamente.']);
    }

    public function destroy(User $user)
    {
        // Prevent self-deletion
        if ($user->id === auth()->id()) {
            return response()->json(['success' => false, 'message' => 'No puedes eliminar tu propia cuenta.'], 403);
        }

        // Los administradores no se pueden borrar
        if ($user->hasRole('admin') || $user->is_alpha) {
            return response()->json(['success' => false, 'message' => 'Los administradores no pueden ser eliminados.'], 403);
        }

        // Delete avatar if exists
        if ($user->avatar) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($user->avatar);
        }

        $user->delete();

        return response()->json(['success' => true, 'message' => 'Usuario eliminado correctamente.']);
    }
}
