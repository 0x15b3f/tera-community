<?php

namespace App\Livewire;

use App\Models\Post;
use Livewire\Component;

class CommunityPage extends Component
{
    public string $filter = 'all';

    public function setFilter(string $filter): void
    {
        $this->filter = $filter;
    }

    public function render()
    {
        $query = Post::published();

        if ($this->filter !== 'all') {
            $query->where('kind', $this->filter);
        }

        return view('livewire.community-page', [
            'posts' => $query->take(30)->get(),
            'filters' => ['all' => 'الكل'] + Post::KINDS,
        ])->layout('components.layouts.app', [
            'title' => 'المجتمع',
            'description' => 'أخبار قرية تيره: إعلانات ومفقودات ووظائف وأخبار مجتمع أهل تيره (تيرة) أولًا بأول.',
        ]);
    }
}
