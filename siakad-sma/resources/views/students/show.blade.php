<x-app-layout>
	<x-slot name="header"><h2 class="font-semibold text-xl">Detail Siswa</h2></x-slot>
	<div class="py-6 max-w-3xl mx-auto space-y-4">
		<div class="bg-white p-6 shadow rounded">
			<div><span class="font-semibold">Nama:</span> {{ $student->name }}</div>
			<div><span class="font-semibold">NIS:</span> {{ $student->nis }}</div>
			<div><span class="font-semibold">Kelas:</span> {{ optional($student->classRoom)->name }}</div>
			<div><span class="font-semibold">Orang Tua:</span> {{ $student->parent_name }} ({{ $student->parent_phone }})</div>
		</div>
		<div class="flex gap-2">
			<a href="{{ route('students.edit', $student) }}" class="px-3 py-2 bg-yellow-500 text-white rounded">Edit</a>
			<form action="{{ route('students.destroy', $student) }}" method="POST" onsubmit="return confirm('Hapus siswa ini?')">
				@csrf
				@method('DELETE')
				<button class="px-3 py-2 bg-red-600 text-white rounded">Hapus</button>
			</form>
		</div>
	</div>
</x-app-layout>
