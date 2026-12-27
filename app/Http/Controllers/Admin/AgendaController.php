<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesPublicUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AgendaRequest;
use App\Models\Agenda;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AgendaController extends Controller
{
    use HandlesPublicUploads;

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Agenda::class);

        $user = $request->user();
        $isSuperAdmin = $user->hasRole('super_admin');

        $query = Agenda::query()
            ->with('user')
            ->when(! $isSuperAdmin, fn (Builder $q) => $q->where('user_id', $user->id));

        if ($q = trim((string) $request->query('q', ''))) {
            $term = '%' . mb_strtolower($q) . '%';
            $query->where(function (Builder $sub) use ($term) {
                $sub->whereRaw('LOWER(judul) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(pemateri) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(lokasi) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(kategori) LIKE ?', [$term]);
            });
        }

        if ($jenis = trim((string) $request->query('jenis', ''))) {
            $query->ofJenis($jenis);
        }

        if ($kategori = trim((string) $request->query('kategori', ''))) {
            $query->ofKategori($kategori);
        }

        if ($publikasi = trim((string) $request->query('publikasi', ''))) {
            $query->where('publikasi', $publikasi);
        }

        if ($status = trim((string) $request->query('status', ''))) {
            $query->ofStatus($status);
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', (bool) $request->query('is_active'));
        }

        $agendas = $query->ordered()->paginate(10)->withQueryString();
        $categories = Agenda::query()->distinct()->orderBy('kategori')->pluck('kategori');

        return view('admin.agendas.index', compact('agendas', 'categories'));
    }

    public function create(): View
    {
        Gate::authorize('create', Agenda::class);

        return view('admin.agendas.create');
    }

    public function store(AgendaRequest $request): RedirectResponse
    {
        Gate::authorize('create', Agenda::class);

        $data = $request->validated();
        $data['slug'] = $this->generateUniqueSlug(Agenda::class, $data['judul']);
        $data['user_id'] = $request->user()->id;
        $data['urutan'] = $data['urutan'] ?? ((int) Agenda::query()->max('urutan') + 1);

        // Editor dipaksa berstatus Draft dan tidak langsung aktif publik di server-side
        if ($request->user()->can('agenda.terbitkan')) {
            $data['publikasi'] = $data['publikasi'] ?? 'Draft';
            $data['is_active'] = $request->boolean('is_active');
            $data['is_featured'] = $request->boolean('is_featured');
        } else {
            $data['publikasi'] = 'Draft';
            $data['is_active'] = false;
            $data['is_featured'] = false;
        }

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->storePublicFile($request->file('gambar'), 'agendas');
        }

        Agenda::query()->create($data);

        return redirect()
            ->route('admin.agendas.index')
            ->with('success', 'Agenda baru berhasil ditambahkan.');
    }

    public function edit(Agenda $agenda): View
    {
        Gate::authorize('update', $agenda);

        return view('admin.agendas.edit', compact('agenda'));
    }

    public function update(AgendaRequest $request, Agenda $agenda): RedirectResponse
    {
        Gate::authorize('update', $agenda);

        $data = $request->validated();
        if ($data['judul'] !== $agenda->judul) {
            $data['slug'] = $this->generateUniqueSlug(Agenda::class, $data['judul'], $agenda->id);
        }
        $data['urutan'] = $data['urutan'] ?? $agenda->urutan;

        // Kunci status Draft & non-publik bila diubah oleh editor
        if ($request->user()->can('agenda.terbitkan')) {
            $data['publikasi'] = $data['publikasi'] ?? $agenda->publikasi;
            $data['is_active'] = $request->boolean('is_active');
            $data['is_featured'] = $request->boolean('is_featured');
        } else {
            $data['publikasi'] = 'Draft';
            $data['is_active'] = false;
            $data['is_featured'] = false;
        }

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->storePublicFile($request->file('gambar'), 'agendas', $agenda->gambar);
        }

        $agenda->update($data);

        return redirect()
            ->route('admin.agendas.index')
            ->with('success', 'Data agenda berhasil diperbarui.');
    }

    public function destroy(Agenda $agenda): RedirectResponse
    {
        Gate::authorize('delete', $agenda);

        $this->deletePublicFile($agenda->gambar);
        $agenda->delete();

        return redirect()
            ->route('admin.agendas.index')
            ->with('success', 'Agenda berhasil dihapus.');
    }

    /**
     * Mengubah status tampil publik (is_active) agenda.
     */
    public function toggleActive(Agenda $agenda): RedirectResponse
    {
        Gate::authorize('publish', $agenda);

        $agenda->update(['is_active' => ! $agenda->is_active]);
        $statusText = $agenda->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Status tampil publik agenda berhasil {$statusText}.");
    }

    /**
     * Mengubah status unggulan (is_featured) agenda.
     */
    public function toggleFeatured(Agenda $agenda): RedirectResponse
    {
        Gate::authorize('publish', $agenda);

        $agenda->update(['is_featured' => ! $agenda->is_featured]);
        $statusText = $agenda->is_featured ? 'ditandai unggulan' : 'dihapus dari unggulan';

        return back()->with('success', "Agenda berhasil {$statusText}.");
    }

    /**
     * Memindahkan urutan tampil agenda (naik/turun atau nilai urutan langsung).
     */
    public function updateOrder(Request $request, Agenda $agenda): RedirectResponse
    {
        Gate::authorize('publish', $agenda);

        $direction = $request->input('direction');
        if ($direction === 'up') {
            $agenda->update(['urutan' => max(1, $agenda->urutan - 1)]);
        } elseif ($direction === 'down') {
            $agenda->update(['urutan' => $agenda->urutan + 1]);
        } else {
            $validated = $request->validate([
                'urutan' => ['required', 'integer', 'min:1', 'max:9999'],
            ], [
                'urutan.required' => 'Nilai urutan wajib diisi.',
                'urutan.integer' => 'Nilai urutan harus berupa angka.',
            ]);
            $agenda->update(['urutan' => $validated['urutan']]);
        }

        return back()->with('success', 'Urutan agenda berhasil diperbarui.');
    }
}
