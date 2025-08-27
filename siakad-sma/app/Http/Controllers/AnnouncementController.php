<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
	public function __construct()
	{
		$this->middleware(['auth']);
	}

	public function index()
	{
		$announcements = Announcement::query()->orderByDesc('published_at')->paginate(10);
		return view('announcements.index', compact('announcements'));
	}

	public function show(Announcement $announcement)
	{
		return view('announcements.show', compact('announcement'));
	}

	public function create()
	{
		$this->authorize('create', Announcement::class);
		return view('announcements.create');
	}

	public function store(Request $request)
	{
		$this->authorize('create', Announcement::class);
		$validated = $request->validate([
			'title' => 'required|string|max:255',
			'body' => 'required|string',
			'published_at' => 'nullable|date',
		]);
		Announcement::create($validated);
		return redirect()->route('announcements.index')->with('status', 'Pengumuman dibuat');
	}

	public function edit(Announcement $announcement)
	{
		$this->authorize('update', $announcement);
		return view('announcements.edit', compact('announcement'));
	}

	public function update(Request $request, Announcement $announcement)
	{
		$this->authorize('update', $announcement);
		$validated = $request->validate([
			'title' => 'required|string|max:255',
			'body' => 'required|string',
			'published_at' => 'nullable|date',
		]);
		$announcement->update($validated);
		return redirect()->route('announcements.index')->with('status', 'Pengumuman diperbarui');
	}

	public function destroy(Announcement $announcement)
	{
		$this->authorize('delete', $announcement);
		$announcement->delete();
		return redirect()->route('announcements.index')->with('status', 'Pengumuman dihapus');
	}
}
