<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if (! $user || (! $user->isSuperAdmin() && ! $user->isEditor())) {
            return redirect()->route('admin.login');
        }
        if ($user->isEditor() && $request->route('resource') && $request->route('resource') !== 'posts') {
            abort(403, 'Editors can only access blog posts.');
        }
        return $next($request);
    }
}
