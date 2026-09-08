<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {

        if (!Auth::guard('admin')->check()) {

            if ($request->expectsJson()) {

                return response()->json([
                    'success' => false,
                    'message' => 'Unauthenticated.',
                    'redirect' => route('admin.login'),
                ], 401);
            }

            return redirect()->route('admin.login');
        }

        if (!Auth::guard('admin')->user()->status) {

            Auth::guard('admin')->logout();

            return redirect()
                ->route('admin.login')
                ->with(
                    'error',
                    'Your admin account is inactive.'
                );
        }

            /** @var Admin $admin */
            $admin = Auth::guard('admin')->user();
            $permission = $this->permissionFor($request);

            if ($permission && !$admin->hasPermission($permission)) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'You do not have permission to perform this action.',
                    ], 404);
                }

                abort(404);
            }

        return $next($request);
    }

        private function permissionFor(Request $request): ?string
        {
            $routeName = (string) $request->route()?->getName();

            if (!str_starts_with($routeName, 'admin.') || in_array($routeName, ['admin.login', 'admin.login.store', 'admin.logout'], true)) {
                return null;
            }

            $parts = explode('.', $routeName);
            $module = $parts[1] ?? null;

            if (!$module || in_array($module, ['dashboard'], true) && $request->method() === 'GET') {
                return $module ? $module . '.view' : null;
            }

            $action = match (true) {
                $request->isMethod('DELETE') => 'delete',
                in_array($request->method(), ['PUT', 'PATCH'], true) => 'edit',
                str_contains($routeName, '.shiprocket.') => 'shiprocket',
                str_ends_with($routeName, '.status.update') => 'edit',
                str_ends_with($routeName, '.toggle-status') => 'toggle_status',
                str_ends_with($routeName, '.invoice') => 'invoice',
                str_ends_with($routeName, '.store'),
                str_ends_with($routeName, '.add') => 'add',
                str_ends_with($routeName, '.update'),
                str_ends_with($routeName, '.toggle-approval') => 'edit',
                str_ends_with($routeName, '.destroy') => 'delete',
                str_ends_with($routeName, '.create') => 'add',
                str_ends_with($routeName, '.edit') => 'edit',
                default => 'view',
            };

            return $module . '.' . $action;
        }
}
