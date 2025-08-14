<?php

namespace App\Livewire\Tags\Manage;

use Livewire\Component;
use App\Models\Tag;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\WithPagination;

class Read extends Component
{
    use WithPagination;

    #[On('notify')]
    public function refreshList($action, $status)
    {
        if ($action === 'create' && $status === 'success') {
            // This will trigger a re-render
            $this->resetPage(); // Optional: reset to first page if paginated
        }
    }

    public function render()
    {
        $tags = Tag::where('user_id', auth()->id())
        ->withCount('bookmarks')
        ->latest()
        ->paginate(24);
        return view('livewire.tags.manage.read', [
            'tags' => $tags,
        ]);
    }
}
