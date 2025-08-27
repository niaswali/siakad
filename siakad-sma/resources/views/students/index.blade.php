<x-app-layout>
	<x-slot name="header">
		<h2 class="font-semibold text-xl">Data Siswa</h2>
	</x-slot>
	<div class="py-6 max-w-7xl mx-auto">
		<a href="{{ route('students.create') }}" class="px-3 py-2 bg-blue-600 text-white rounded">Tambah Siswa</a>
		<div class="mt-4 bg-white shadow rounded">
			<table class="min-w-full">
				<thead><tr><th class="p-3 text-left">NIS</th><th class="p-3 text-left">Nama</th><th class="p-3 text-left">Kelas</th><th class="p-3">Aksi</th></tr></thead>
				<tbody>
					@foreach($students as $s)
						<tr class="border-t"><td class="p-3">{{ $s->nis }}</td><td class="p-3">{{ $s->name }}</td><td class="p-3">{{ optional($s->classRoom)->name }}</td><td class="p-3 text-right"><a href="{{ route('students.show',$s) }}" class="underline">Detail</a></td></tr>
					@endforeach
				</tbody>
			</table>
		</div>
		<div class="mt-4">{{ $students->links() }}</div>
	</div>
</x-app-layout>
