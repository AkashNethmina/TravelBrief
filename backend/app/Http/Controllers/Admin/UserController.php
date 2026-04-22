<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = User::withCount('itineraries')
            ->latest();

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(function ($q2) use ($q) {
                $q2->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('is_admin', $request->role === 'admin');
        }

        $users = $query->get(['id', 'name', 'email', 'is_admin', 'email_verified_at', 'created_at']);

        return response()->json($users);
    }

    public function toggleAdmin(User $user): JsonResponse
    {
        // Prevent removing own admin status
        if ($user->id === request()->user()->id) {
            return response()->json(['message' => 'You cannot change your own admin status.'], 403);
        }

        $user->update(['is_admin' => !$user->is_admin]);

        return response()->json($user->fresh());
    }

    public function destroy(User $user): JsonResponse
    {
        if ($user->id === request()->user()->id) {
            return response()->json(['message' => 'You cannot delete your own account.'], 403);
        }

        $user->delete();

        return response()->json(['message' => 'User deleted successfully.']);
    }
}
