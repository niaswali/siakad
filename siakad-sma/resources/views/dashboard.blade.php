<x-app-layout>
	<x-slot name="header">
		<h2 class="font-semibold text-xl text-gray-800 leading-tight">
			Dashboard
		</h2>
	</x-slot>

	<div class="py-6">
		<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
			<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
				<div class="p-6 text-gray-900">
					@if(auth()->user()->hasRole('Admin'))
						<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
							<a href="{{ route('students.index') }}" class="p-4 border rounded">Kelola Siswa</a>
							<a href="{{ route('teachers.index') }}" class="p-4 border rounded">Kelola Guru</a>
							<a href="{{ route('classes.index') }}" class="p-4 border rounded">Kelola Kelas</a>
							<a href="{{ route('subjects.index') }}" class="p-4 border rounded">Kelola Mapel</a>
							<a href="{{ route('schedules.index') }}" class="p-4 border rounded">Kelola Jadwal</a>
							<a href="{{ route('announcements.index') }}" class="p-4 border rounded">Pengumuman</a>
						</div>
					@elseif(auth()->user()->hasRole('Teacher'))
						<div class="space-y-3">
							<a href="{{ route('schedules.index') }}" class="p-4 border rounded block">Jadwal Mengajar</a>
							<a href="{{ route('grades.index') }}" class="p-4 border rounded block">Input Nilai</a>
							<a href="{{ route('announcements.index') }}" class="p-4 border rounded block">Pengumuman</a>
						</div>
					@else
						<div class="space-y-3">
							<a href="{{ route('schedules.index') }}" class="p-4 border rounded block">Jadwal Saya</a>
							<a href="{{ route('grades.index') }}" class="p-4 border rounded block">Nilai Saya</a>
							<a href="{{ route('announcements.index') }}" class="p-4 border rounded block">Pengumuman</a>
						</div>
					@endif
				</div>
			</div>
		</div>
	</div>
</x-app-layout>
