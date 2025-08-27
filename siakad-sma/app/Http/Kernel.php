<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
	/**
	 * The application's global HTTP middleware stack.
	 *
	 * These middleware are run during every request to your application.
	 *
	 * @var array<int, class-string|string>
	 */
	protected $middleware = [
		// ... existing code ...
	];

	/**
	 * The application's route middleware groups.
	 *
	 * @var array<string, array<int, class-string|string>>
	 */
	protected $middlewareGroups = [
		'web' => [
			// ... existing code ...
		],

		'api' => [
			// ... existing code ...
		],
	];

	/**
	 * The application's middleware aliases.
	 *
	 * Aliases may be used to conveniently assign middleware to routes and groups.
	 *
	 * @var array<string, class-string|string>
	 */
	protected $middlewareAliases = [
		'auth' => \App\Http\Middleware\Authenticate::class,
		// ... existing code ...
		'role' => \Spatie\Permission\Middlewares\RoleMiddleware::class,
		'permission' => \Spatie\Permission\Middlewares\PermissionMiddleware::class,
		'roles' => \Spatie\Permission\Middlewares\RoleMiddleware::class,
		'permissions' => \Spatie\Permission\Middlewares\PermissionMiddleware::class,
	];
}