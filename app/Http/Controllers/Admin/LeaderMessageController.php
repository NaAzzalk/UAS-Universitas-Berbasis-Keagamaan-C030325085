<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesPublicUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LeaderMessageRequest;
use App\Models\LeaderMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LeaderMessageController extends Controller
{
    use HandlesPublicUploads;

    public function edit(): View
    {
        $leaderMessage = LeaderMessage::query()->first() ?? new LeaderMessage();

        return view('admin.leader-messages.edit', compact('leaderMessage'));
    }

    public function update(LeaderMessageRequest $request): RedirectResponse
    {
        $leaderMessage = LeaderMessage::query()->first() ?? new LeaderMessage();
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('foto')) {
            $data['foto'] = $this->storePublicFile($request->file('foto'), 'leader', $leaderMessage->foto);
        }

        $leaderMessage->fill($data)->save();

        return redirect()
            ->route('admin.leader-messages.edit')
            ->with('success', 'Sambutan pimpinan berhasil diperbarui.');
    }
}
