<x-app-layout>
	<x-slot name="header">
		<h2 class="font-semibold text-xl text-gray-800 leading-tight">Pengumuman</h2>
	</x-slot>
	<div class="py-6">
		<div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
			@if(session('status'))
				<div class="mb-4 text-green-600">{{ session('status') }}</div>
			@endif
			@role('Admin')
				<a href="{{ route('announcements.create') }}" class="mb-4 inline-block px-4 py-2 bg-blue-600 text-white rounded">Buat Pengumuman</a>
			@endrole
			<div class="bg-white shadow rounded divide-y">
				@forelse($announcements as $a)
					<a href="{{ route('announcements.show', $a) }}" class="block p-4 hover:bg-gray-50">
						<div class="font-semibold">{{ $a->title }}</div>
						<div class="text-sm text-gray-600">{{ optional($a->published_at)->format('d M Y H:i') }}</div>
					</a>
				@empty
					<div class="p-4">Belum ada pengumuman.</div>
				@endforelse
			</div>
			<div class="mt-4">{{ $announcements->links() }}</div>
		</div>
	</div>
</x-app-layout>
