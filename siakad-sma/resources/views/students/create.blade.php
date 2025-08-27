<x-app-layout>
	<x-slot name="header"><h2 class="font-semibold text-xl">Tambah Siswa</h2></x-slot>
	<div class="py-6 max-w-3xl mx-auto">
		<form method="POST" action="{{ route('students.store') }}" class="bg-white p-6 shadow rounded">
			@csrf
			<div class="mb-4">
				<label class="block mb-1">Nama</label>
				<input name="name" class="w-full border rounded p-2" value="{{ old('name') }}" required />
			</div>
			<div class="mb-4">
				<label class="block mb-1">NIS</label>
				<input name="nis" class="w-full border rounded p-2" value="{{ old('nis') }}" required />
			</div>
			<div class="mb-4">
				<label class="block mb-1">Kelas</label>
				<select name="class_room_id" class="w-full border rounded p-2">
					<option value="">-</option>
					@foreach($classRooms as $c)
						<option value="{{ $c->id }}">{{ $c->name }}</option>
					@endforeach
				</select>
			</div>
			<div class="mb-4 grid grid-cols-1 md:grid-cols-2 gap-4">
				<div>
					<label class="block mb-1">Nama Orang Tua</label>
					<input name="parent_name" class="w-full border rounded p-2" value="{{ old('parent_name') }}" />
				</div>
				<div>
					<label class="block mb-1">HP Orang Tua</label>
					<input name="parent_phone" class="w-full border rounded p-2" value="{{ old('parent_phone') }}" />
				</div>
			</div>
			<button class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
		</form>
	</div>
</x-app-layout>
