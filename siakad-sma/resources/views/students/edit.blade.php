<x-app-layout>
	<x-slot name="header"><h2 class="font-semibold text-xl">Edit Siswa</h2></x-slot>
	<div class="py-6 max-w-3xl mx-auto">
		<form method="POST" action="{{ route('students.update', $student) }}" class="bg-white p-6 shadow rounded">
			@csrf
			@method('PUT')
			<div class="mb-4">
				<label class="block mb-1">Nama</label>
				<input name="name" class="w-full border rounded p-2" value="{{ old('name', $student->name) }}" required />
			</div>
			<div class="mb-4">
				<label class="block mb-1">NIS</label>
				<input name="nis" class="w-full border rounded p-2" value="{{ old('nis', $student->nis) }}" required />
			</div>
			<div class="mb-4">
				<label class="block mb-1">Kelas</label>
				<select name="class_room_id" class="w-full border rounded p-2">
					<option value="">-</option>
					@foreach($classRooms as $c)
						<option value="{{ $c->id }}" @selected(old('class_room_id', $student->class_room_id)==$c->id)>{{ $c->name }}</option>
					@endforeach
				</select>
			</div>
			<div class="mb-4 grid grid-cols-1 md:grid-cols-2 gap-4">
				<div>
					<label class="block mb-1">Nama Orang Tua</label>
					<input name="parent_name" class="w-full border rounded p-2" value="{{ old('parent_name', $student->parent_name) }}" />
				</div>
				<div>
					<label class="block mb-1">HP Orang Tua</label>
					<input name="parent_phone" class="w-full border rounded p-2" value="{{ old('parent_phone', $student->parent_phone) }}" />
				</div>
			</div>
			<button class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
		</form>
	</div>
</x-app-layout>
