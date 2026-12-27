<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesPublicUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AnnouncementRequest;
use App\Models\Announcement;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    use HandlesPublicUploads;

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Announcement::class);

        $user = $request->user();
        $isSuperAdmin = $user->hasRole('super_admin');

        $query = Announcement::query()
            ->with('user')
            ->when(! $isSuperAdmin, fn (Builder $q) => $q->where('user_id', $user->id));

        if ($q = trim((string) $request->query('q', ''))) {
            $term = '%' . mb_strtolower($q) . '%';
            $query->where(function (Builder $sub) use ($term) {
                $sub->whereRaw('LOWER(judul) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(isi) LIKE ?', [$term]);
            });
        }

        if ($status = trim((string) $request->query('status', ''))) {
            $query->where('status', $status);
        }

        $announcements = $query->orderByDesc('tanggal_terbit')->paginate(10)->withQueryString();

        return view('admin.announcements.index', compact('announcements'));
    }

    public function create(): View
    {
        Gate::authorize('create', Announcement::class);

        return view('admin.announcements.create');
    }

    public function store(AnnouncementRequest $request): RedirectResponse
    {
        Gate::authorize('create', Announcement::class);

        $data = $request->validated();
        $data['slug'] = $this->generateUniqueSlug(Announcement::class, $data['judul']);
        $data['user_id'] = $request->user()->id;

        // Editor dipaksa berstatus draft di server-side
        $data['status'] = $request->user()->can('pengumuman.terbitkan')
            ? ($data['status'] ?? 'draft')
            : 'draft';

        if ($request->hasFile('lampiran')) {
            $data['lampiran'] = $this->storePublicFile($request->file('lampiran'), 'announcements');
        }

        Announcement::query()->create($data);

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Pengumuman baru berhasil disimpan.');
    }

    public function edit(Announcement $announcement): View
    {
        Gate::authorize('update', $announcement);

        return view('admin.announcements.edit', compact('announcement'));
    }

    public function update(AnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        Gate::authorize('update', $announcement);

        $data = $request->validated();
        if ($data['judul'] !== $announcement->judul) {
            $data['slug'] = $this->generateUniqueSlug(Announcement::class, $data['judul'], $announcement->id);
        }

        // Editor tidak dapat menerbitkan pengumuman
        $data['status'] = $request->user()->can('pengumuman.terbitkan')
            ? ($data['status'] ?? $announcement->status)
            : 'draft';

        if ($request->boolean('hapus_lampiran') && ! $request->hasFile('lampiran')) {
            $this->deletePublicFile($announcement->lampiran);
            $data['lampiran'] = null;
        }

        if ($request->hasFile('lampiran')) {
            $data['lampiran'] = $this->storePublicFile($request->file('lampiran'), 'announcements', $announcement->lampiran);
        }

        $announcement->update($data);

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        Gate::authorize('delete', $announcement);

        $this->deletePublicFile($announcement->lampiran);
        $announcement->delete();

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil dihapus.');
    }

    public function togglePublish(Announcement $announcement): RedirectResponse
    {
        Gate::authorize('publish', $announcement);

        $newStatus = $announcement->status === 'published' ? 'draft' : 'published';
        $announcement->update(['status' => $newStatus]);
        $msg = $newStatus === 'published' ? 'diterbitkan' : 'dikembalikan ke draf';

        return back()->with('success', "Pengumuman berhasil {$msg}.");
    }
}
