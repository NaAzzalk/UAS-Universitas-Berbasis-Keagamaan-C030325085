<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VisionMissionRequest;
use App\Models\VisionMission;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class VisionMissionController extends Controller
{
    public function index(): View
    {
        $visionMissions = VisionMission::query()->orderBy('jenis')->ordered()->paginate(15);

        return view('admin.vision-missions.index', compact('visionMissions'));
    }

    public function create(): View
    {
        return view('admin.vision-missions.create');
    }

    public function store(VisionMissionRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['urutan'] = $data['urutan'] ?? ((int) VisionMission::query()->where('jenis', $data['jenis'])->max('urutan') + 1);
        $data['is_active'] = $request->boolean('is_active', true);

        VisionMission::query()->create($data);

        return redirect()->route('admin.vision-missions.index')->with('success', 'Data visi/misi/tujuan berhasil ditambahkan.');
    }

    public function edit(VisionMission $visionMission): View
    {
        return view('admin.vision-missions.edit', compact('visionMission'));
    }

    public function update(VisionMissionRequest $request, VisionMission $visionMission): RedirectResponse
    {
        $data = $request->validated();
        $data['urutan'] = $data['urutan'] ?? $visionMission->urutan;
        $data['is_active'] = $request->boolean('is_active');

        $visionMission->update($data);

        return redirect()->route('admin.vision-missions.index')->with('success', 'Data visi/misi/tujuan berhasil diperbarui.');
    }

    public function destroy(VisionMission $visionMission): RedirectResponse
    {
        $visionMission->delete();

        return redirect()->route('admin.vision-missions.index')->with('success', 'Data visi/misi/tujuan berhasil dihapus.');
    }

    public function toggleActive(VisionMission $visionMission): RedirectResponse
    {
        $visionMission->update(['is_active' => ! $visionMission->is_active]);

        return back()->with('success', 'Status tampil berhasil diperbarui.');
    }
}
