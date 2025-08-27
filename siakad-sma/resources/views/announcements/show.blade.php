<x-app-layout>
	<x-slot name="header">
		<h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $announcement->title }}</h2>
	</x-slot>
	<div class="py-6">
		<div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
			<div class="bg-white shadow rounded p-6">
				<div class="text-gray-700 whitespace-pre-line">{!! nl2br(e($announcement->body)) !!}</div>
				<div class="text-sm text-gray-500 mt-4">Diterbitkan: {{ optional($announcement->published_at)->format('d M Y H:i') }}</div>
				@role('Admin')
					<div class="mt-4 flex gap-2">
						<a href="{{ route('announcements.edit', $announcement) }}" class="px-3 py-2 bg-yellow-500 text-white rounded">Edit</a>
						<form action="{{ route('announcements.destroy', $announcement) }}" method="POST" onsubmit="return confirm('Hapus pengumuman?')">
							@csrf
							@method('DELETE')
							<button class="px-3 py-2 bg-red-600 text-white rounded">Hapus</button>
						</form>
					</div>
				@endrole
			</div>
		</div>
	</div>
</x-app-layout>
