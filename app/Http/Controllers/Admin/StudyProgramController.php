<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesPublicUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    use HandlesPublicUploads;

    public function index(): View
    {
        $studyPrograms = StudyProgram::query()->ordered()->paginate(10);

        return view('admin.study-programs.index', compact('studyPrograms'));
    }

    public function create(): View
    {
        return view('admin.study-programs.create');
    }

    public function store(StudyProgramRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->generateUniqueSlug(StudyProgram::class, $data['nama']);
        $data['urutan'] = $data['urutan'] ?? ((int) StudyProgram::query()->max('urutan') + 1);
        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->storePublicFile($request->file('gambar'), 'study-programs');
        }

        StudyProgram::query()->create($data);

        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        return view('admin.study-programs.edit', compact('studyProgram'));
    }

    public function update(StudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $data = $request->validated();
        if ($data['nama'] !== $studyProgram->nama) {
            $data['slug'] = $this->generateUniqueSlug(StudyProgram::class, $data['nama'], $studyProgram->id);
        }
        $data['urutan'] = $data['urutan'] ?? $studyProgram->urutan;
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->storePublicFile($request->file('gambar'), 'study-programs', $studyProgram->gambar);
        }

        $studyProgram->update($data);

        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        $this->deletePublicFile($studyProgram->gambar);
        $studyProgram->delete();

        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi berhasil dihapus.');
    }

    public function toggleActive(StudyProgram $studyProgram): RedirectResponse
    {
        $studyProgram->update(['is_active' => ! $studyProgram->is_active]);

        return back()->with('success', 'Status tampil program studi berhasil diperbarui.');
    }
}
