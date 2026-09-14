<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Role;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function index()
    {
        $this->ensureSuperAdmin();

        return view('admin.admins.index', [
            'roles' => Role::query()->where('status', true)->orderBy('name')->get(),
        ]);
    }

    public function data(Request $request): JsonResponse
    {
        $this->ensureSuperAdmin();

        $query = Admin::query()->latest('id');
        $search = trim((string) $request->input('search', ''));

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('role', 'like', "%{$search}%");
            });
        }

        $admins = $query->paginate(15)->withQueryString();

        return response()->json([
            'success' => true,
            'html' => view('admin.admins.partials.table', compact('admins'))->render(),
            'pagination' => view('admin.admins.partials.pagination', compact('admins'))->render(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $this->ensureSuperAdmin();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255', 'unique:admins,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'role' => [
                'required',
                Rule::exists('roles', 'slug')->where(fn ($query) => $query->where('status', true)),
            ],
            'password' => ['required', 'string', 'min:8', 'max:255'],
            'status' => ['required', 'boolean'],
        ]);

        Admin::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Admin created successfully.',
        ]);
    }

    public function update(Request $request, Admin $admin): JsonResponse
    {
        $this->ensureSuperAdmin();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('admins', 'email')->ignore($admin->id),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'role' => [
                'required',
                Rule::exists('roles', 'slug')->where(fn ($query) => $query->where('status', true)),
            ],
            'password' => ['nullable', 'string', 'min:8', 'max:255'],
            'status' => ['required', 'boolean'],
        ]);

        if ($validated['password'] === null || $validated['password'] === '') {
            unset($validated['password']);
        }

        if ($admin->is(Auth::guard('admin')->user()) && ! $validated['status']) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot deactivate your own account.',
            ], 422);
        }

        $admin->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Admin updated successfully.',
        ]);
    }

    public function destroy(Admin $admin): JsonResponse
    {
        $this->ensureSuperAdmin();

        if ($admin->is(Auth::guard('admin')->user())) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot delete your own account.',
            ], 422);
        }

        $admin->delete();

        return response()->json([
            'success' => true,
            'message' => 'Admin deleted successfully.',
        ]);
    }

    private function ensureSuperAdmin(): void
    {
        abort_unless(Auth::guard('admin')->user()?->role === 'super_admin', 403);
    }
}
