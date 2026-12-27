<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesPublicUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FacilityRequest;
use App\Models\Facility;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FacilityController extends Controller
{
    use HandlesPublicUploads;

    public function index(): View
    {
        $facilities = Facility::query()->ordered()->paginate(10);

        return view('admin.facilities.index', compact('facilities'));
    }

    public function create(): View
    {
        return view('admin.facilities.create');
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['urutan'] = $data['urutan'] ?? ((int) Facility::query()->max('urutan') + 1);
        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->storePublicFile($request->file('gambar'), 'facilities');
        }

        Facility::query()->create($data);

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas kampus berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.edit', compact('facility'));
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $data = $request->validated();
        $data['urutan'] = $data['urutan'] ?? $facility->urutan;
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->storePublicFile($request->file('gambar'), 'facilities', $facility->gambar);
        }

        $facility->update($data);

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas kampus berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $this->deletePublicFile($facility->gambar);
        $facility->delete();

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas kampus berhasil dihapus.');
    }

    public function toggleActive(Facility $facility): RedirectResponse
    {
        $facility->update(['is_active' => ! $facility->is_active]);

        return back()->with('success', 'Status tampil fasilitas berhasil diperbarui.');
    }
}
