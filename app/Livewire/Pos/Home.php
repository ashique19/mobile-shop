<?php

namespace App\Livewire\Pos;

use App\Models\Branch;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\Features\SupportRedirects\Redirector;

#[Layout('layouts.pos')]
class Home extends Component
{
    public function mount(): RedirectResponse|Redirector|null
    {
        $user = Auth::guard('tenant')->user();

        $branch = Branch::query()
            ->where('is_active', true)
            ->when($user?->branch_id, fn ($q) => $q->where('id', $user->branch_id))
            ->orderBy('id')
            ->first();

        if ($branch !== null) {
            return redirect()->to(localized_route('admin.pos.terminal', [$branch]));
        }

        return null;
    }

    public function render(): View
    {
        $user = Auth::guard('tenant')->user();

        $branches = Branch::query()
            ->where('is_active', true)
            ->when($user->branch_id, fn ($q) => $q->where('id', $user->branch_id))
            ->orderBy('name')
            ->get();

        return view('livewire.pos.home', ['branches' => $branches]);
    }
}
