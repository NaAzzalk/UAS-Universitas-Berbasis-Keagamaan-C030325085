<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesPublicUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\NewsRequest;
use App\Models\News;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class NewsController extends Controller
{
    use HandlesPublicUploads;

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', News::class);

        $user = $request->user();
        $isSuperAdmin = $user->hasRole('super_admin');

        $query = News::query()
            ->with('user')
            ->when(! $isSuperAdmin, fn (Builder $q) => $q->where('user_id', $user->id));

        if ($q = trim((string) $request->query('q', ''))) {
            $term = '%' . mb_strtolower($q) . '%';
            $query->where(function (Builder $sub) use ($term) {
                $sub->whereRaw('LOWER(judul) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(ringkasan) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(kategori) LIKE ?', [$term]);
            });
        }

        if ($status = trim((string) $request->query('status', ''))) {
            $query->where('status', $status);
        }

        $news = $query->latest('id')->paginate(10)->withQueryString();

        return view('admin.news.index', compact('news'));
    }

    public function create(): View
    {
        Gate::authorize('create', News::class);

        return view('admin.news.create');
    }

    public function store(NewsRequest $request): RedirectResponse
    {
        Gate::authorize('create', News::class);

        $data = $request->validated();
        $data['slug'] = $this->generateUniqueSlug(News::class, $data['judul']);
        $data['user_id'] = $request->user()->id;

        // Editor dipaksa berstatus draft di server-side
        if ($request->user()->can('berita.terbitkan')) {
            $data['status'] = $data['status'] ?? 'draft';
            if ($data['status'] === 'published' && empty($data['tanggal_terbit'])) {
                $data['tanggal_terbit'] = now()->toDateString();
            }
        } else {
            $data['status'] = 'draft';
            $data['tanggal_terbit'] = null;
        }

        if ($request->hasFile('gambar_sampul')) {
            $data['gambar_sampul'] = $this->storePublicFile($request->file('gambar_sampul'), 'news');
        }

        News::query()->create($data);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita baru berhasil disimpan.');
    }

    public function edit(News $news): View
    {
        Gate::authorize('update', $news);

        return view('admin.news.edit', compact('news'));
    }

    public function update(NewsRequest $request, News $news): RedirectResponse
    {
        Gate::authorize('update', $news);

        $data = $request->validated();
        if ($data['judul'] !== $news->judul) {
            $data['slug'] = $this->generateUniqueSlug(News::class, $data['judul'], $news->id);
        }

        // Editor tidak dapat menerbitkan berita
        if ($request->user()->can('berita.terbitkan')) {
            $data['status'] = $data['status'] ?? $news->status;
            if ($data['status'] === 'published' && empty($data['tanggal_terbit']) && ! $news->tanggal_terbit) {
                $data['tanggal_terbit'] = now()->toDateString();
            }
        } else {
            $data['status'] = 'draft';
            $data['tanggal_terbit'] = null;
        }

        if ($request->hasFile('gambar_sampul')) {
            $data['gambar_sampul'] = $this->storePublicFile($request->file('gambar_sampul'), 'news', $news->gambar_sampul);
        }

        $news->update($data);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        Gate::authorize('delete', $news);

        $this->deletePublicFile($news->gambar_sampul);
        $news->delete();

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita berhasil dihapus.');
    }

    public function togglePublish(News $news): RedirectResponse
    {
        Gate::authorize('publish', $news);

        $newStatus = $news->status === 'published' ? 'draft' : 'published';
        $news->update([
            'status' => $newStatus,
            'tanggal_terbit' => $newStatus === 'published' ? ($news->tanggal_terbit ?? now()->toDateString()) : $news->tanggal_terbit,
        ]);

        $msg = $newStatus === 'published' ? 'diterbitkan' : 'dikembalikan ke draf';

        return back()->with('success', "Berita berhasil {$msg}.");
    }
}
