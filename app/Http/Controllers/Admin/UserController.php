<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.users.index');
    }

    public function dataTable()
    {
        $users = User::orderBy('created_at', 'desc')->get();

        $data = $users->map(function ($user) {
            $badgeColor = $user->is_active ? 'success' : 'danger';
            $badgeText = $user->is_active ? 'Activo' : 'Inactivo';
            $btnText = $user->is_active ? 'Desactivar' : 'Activar';

            return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'status' => '<span class="badge bg-' . $badgeColor . '">' . $badgeText . '</span>',
            'actions' => '
                    <button class="btn btn-sm btn-outline-primary" onclick="toggleUserStatus(' . $user->id . ')">
                        ' . $btnText . '
                    </button>
                '
            ];
        });

        return response()->json(['data' => $data]);
    }

    public function toggleStatus(User $user)
    {
        $user->is_active = !$user->is_active;
        $user->save();

        return response()->json(['success' => true]);
    }
}
