<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SystemLinkRequest;
use App\Models\SystemLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SystemLinkController extends Controller
{
    public function index(): View
    {
        $systemLinks = SystemLink::query()->ordered()->paginate(15);

        return view('admin.system-links.index', compact('systemLinks'));
    }

    public function create(): View
    {
        return view('admin.system-links.create');
    }

    public function store(SystemLinkRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['urutan'] = $data['urutan'] ?? ((int) SystemLink::query()->max('urutan') + 1);
        $data['is_active'] = $request->boolean('is_active', true);

        SystemLink::query()->create($data);

        return redirect()->route('admin.system-links.index')->with('success', 'Tautan sistem berhasil ditambahkan.');
    }

    public function edit(SystemLink $systemLink): View
    {
        return view('admin.system-links.edit', compact('systemLink'));
    }

    public function update(SystemLinkRequest $request, SystemLink $systemLink): RedirectResponse
    {
        $data = $request->validated();
        $data['urutan'] = $data['urutan'] ?? $systemLink->urutan;
        $data['is_active'] = $request->boolean('is_active');

        $systemLink->update($data);

        return redirect()->route('admin.system-links.index')->with('success', 'Tautan sistem berhasil diperbarui.');
    }

    public function destroy(SystemLink $systemLink): RedirectResponse
    {
        $systemLink->delete();

        return redirect()->route('admin.system-links.index')->with('success', 'Tautan sistem berhasil dihapus.');
    }

    public function toggleActive(SystemLink $systemLink): RedirectResponse
    {
        $systemLink->update(['is_active' => ! $systemLink->is_active]);

        return back()->with('success', 'Status tampil tautan sistem berhasil diperbarui.');
    }
}
