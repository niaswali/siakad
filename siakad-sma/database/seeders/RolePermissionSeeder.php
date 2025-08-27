<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
	/**
	 * Run the database seeds.
	 */
	public function run(): void
	{
		app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

		$permissions = [
			'manage users',
			'manage classes',
			'manage subjects',
			'manage schedules',
			'manage grades',
			'manage announcements',
		];

		foreach ($permissions as $name) {
			Permission::firstOrCreate(['name' => $name]);
		}

		$admin = Role::firstOrCreate(['name' => 'Admin']);
		$teacher = Role::firstOrCreate(['name' => 'Teacher']);
		$student = Role::firstOrCreate(['name' => 'Student']);

		$admin->syncPermissions($permissions);

		$teacher->syncPermissions([
			'manage grades',
			'manage schedules',
		]);

		$student->syncPermissions([]);
	}
}
