<x-app-layout>
	<x-slot name="header">
		<h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Pengumuman</h2>
	</x-slot>
	<div class="py-6">
		<div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
			<div class="bg-white shadow rounded p-6">
				<form method="POST" action="{{ route('announcements.update', $announcement) }}">
					@csrf
					@method('PUT')
					<div class="mb-4">
						<label class="block mb-1">Judul</label>
						<input name="title" class="w-full border rounded p-2" value="{{ old('title', $announcement->title) }}" required />
					</div>
					<div class="mb-4">
						<label class="block mb-1">Isi</label>
						<textarea name="body" class="w-full border rounded p-2" rows="6" required>{{ old('body', $announcement->body) }}</textarea>
					</div>
					<div class="mb-4">
						<label class="block mb-1">Waktu Terbit (opsional)</label>
						<input type="datetime-local" name="published_at" class="w-full border rounded p-2" value="{{ old('published_at', optional($announcement->published_at)->format('Y-m-d\TH:i')) }}" />
					</div>
					<button class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
				</form>
			</div>
		</div>
	</div>
</x-app-layout>
