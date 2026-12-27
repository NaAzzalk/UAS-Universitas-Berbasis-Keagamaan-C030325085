<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesPublicUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HeroSlideRequest;
use App\Models\HeroSlide;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HeroSlideController extends Controller
{
    use HandlesPublicUploads;

    public function index(): View
    {
        $heroSlides = HeroSlide::query()->ordered()->paginate(10);

        return view('admin.hero-slides.index', compact('heroSlides'));
    }

    public function create(): View
    {
        return view('admin.hero-slides.create');
    }

    public function store(HeroSlideRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['urutan'] = $data['urutan'] ?? ((int) HeroSlide::query()->max('urutan') + 1);
        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->storePublicFile($request->file('gambar'), 'hero-slides');
        }

        HeroSlide::query()->create($data);

        return redirect()->route('admin.hero-slides.index')->with('success', 'Hero slide berhasil ditambahkan.');
    }

    public function edit(HeroSlide $heroSlide): View
    {
        return view('admin.hero-slides.edit', compact('heroSlide'));
    }

    public function update(HeroSlideRequest $request, HeroSlide $heroSlide): RedirectResponse
    {
        $data = $request->validated();
        $data['urutan'] = $data['urutan'] ?? $heroSlide->urutan;
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->storePublicFile($request->file('gambar'), 'hero-slides', $heroSlide->gambar);
        }

        $heroSlide->update($data);

        return redirect()->route('admin.hero-slides.index')->with('success', 'Hero slide berhasil diperbarui.');
    }

    public function destroy(HeroSlide $heroSlide): RedirectResponse
    {
        $this->deletePublicFile($heroSlide->gambar);
        $heroSlide->delete();

        return redirect()->route('admin.hero-slides.index')->with('success', 'Hero slide berhasil dihapus.');
    }

    public function toggleActive(HeroSlide $heroSlide): RedirectResponse
    {
        $heroSlide->update(['is_active' => ! $heroSlide->is_active]);

        return back()->with('success', 'Status tampil hero slide berhasil diperbarui.');
    }
}
