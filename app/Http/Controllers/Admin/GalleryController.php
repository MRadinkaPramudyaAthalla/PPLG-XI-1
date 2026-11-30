<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        $galleries = Gallery::latest('event_date')->latest()->get();
        $albums = Gallery::select('album')->distinct()->orderBy('album')->pluck('album');
        return view('admin.galleries.index', compact('galleries', 'albums'));
    }

    public function create(): View
    {
        return view('admin.galleries.form', ['gallery' => new Gallery()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateGallery($request);

        foreach ($request->file('images', []) as $image) {
            Gallery::create([
                'title'      => $data['title'],
                'album'      => $data['album'],
                'event_date' => $data['event_date'] ?? null,
                'caption'    => $data['caption'] ?? null,
                'image_path' => $image->store('galleries', 'public'),
            ]);
        }

        return redirect()->route('admin.galleries.index')->with('success', 'Foto berhasil diupload!');
    }

    public function edit(Gallery $gallery): View
    {
        return view('admin.galleries.form', compact('gallery'));
    }

    public function update(Request $request, Gallery $gallery): RedirectResponse
    {
        $data = $request->validate([
            'title'      => ['required', 'string', 'max:255'],
            'album'      => ['required', 'string', 'max:100'],
            'event_date' => ['nullable', 'date'],
            'caption'    => ['nullable', 'string'],
        ]);

        $gallery->update($data);
        return redirect()->route('admin.galleries.index')->with('success', 'Info foto berhasil diperbarui!');
    }

    public function destroy(Gallery $gallery): RedirectResponse
    {
        Storage::disk('public')->delete($gallery->image_path);
        $gallery->delete();
        return back()->with('success', 'Foto berhasil dihapus.');
    }

    private function validateGallery(Request $request): array
    {
        return $request->validate([
            'title'      => ['required', 'string', 'max:255'],
            'album'      => ['required', 'string', 'max:100'],
            'event_date' => ['nullable', 'date'],
            'caption'    => ['nullable', 'string'],
            'images'     => ['required', 'array', 'min:1'],
            'images.*'   => ['image', 'max:5120'],
        ]);
    }
}
