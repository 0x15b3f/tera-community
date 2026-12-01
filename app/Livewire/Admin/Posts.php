<?php

namespace App\Livewire\Admin;

use App\Models\Post;
use App\Livewire\Admin\Concerns\RequiresAdmin;
use Livewire\Component;
use Livewire\WithFileUploads;

class Posts extends Component
{
    use RequiresAdmin;

    use WithFileUploads;

    public string $title = '';

    public string $author = 'مجتمع تيره';

    public string $kind = 'news';

    public string $body = '';

    public string $source = '';

    public int $likes = 0;

    public int $comments = 0;

    public bool $isPublished = true;

    public $image = null;

    public ?int $editingId = null;

    public function resetForm(): void
    {
        $this->reset('title', 'body', 'source', 'image', 'editingId');
        $this->author = 'مجتمع تيره';
        $this->kind = 'news';
        $this->likes = 0;
        $this->comments = 0;
        $this->isPublished = true;
        $this->resetErrorBag();
    }

    public function edit(int $id): void
    {
        $post = Post::findOrFail($id);
        $this->resetForm();
        $this->editingId = $post->id;
        $this->title = $post->title;
        $this->author = $post->author;
        $this->kind = $post->kind;
        $this->body = $post->body;
        $this->source = (string) $post->source;
        $this->likes = $post->likes;
        $this->comments = $post->comments_count;
        $this->isPublished = $post->is_published;
    }

    public function save(): void
    {
        $data = $this->validate([
            'title' => ['required', 'string', 'min:3', 'max:140'],
            'author' => ['required', 'string', 'max:80'],
            'kind' => ['required', 'in:news,lost,job,facebook'],
            'body' => ['required', 'string', 'min:5', 'max:2000'],
            'source' => ['nullable', 'string', 'max:120'],
            'likes' => ['nullable', 'integer', 'min:0'],
            'comments' => ['nullable', 'integer', 'min:0'],
            // Images only, real images (not a renamed script), and a size cap.
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:max_width=4000,max_height=4000'],
        ], [
            'title.required' => 'عنوان الخبر مطلوب.',
            'body.required' => 'نص الخبر مطلوب.',
            'image.image' => 'الملف لازم يكون صورة.',
            'image.mimes' => 'الصورة لازم تكون jpg أو png أو webp.',
            'image.max' => 'الصورة كبيرة، خليها أقل من ٢ ميجا.',
            'image.dimensions' => 'أبعاد الصورة كبيرة أوي.',
        ]);

        $values = [
            'title' => $data['title'],
            'author' => $data['author'],
            'kind' => $data['kind'],
            'body' => $data['body'],
            'source' => $data['source'],
            'likes' => $data['likes'] ?: 0,
            'comments_count' => $data['comments'] ?: 0,
            'is_published' => $this->isPublished,
        ];

        if ($this->image) {
            $values['image_path'] = $this->image->store('posts', 'public');
        }

        if ($this->editingId) {
            Post::findOrFail($this->editingId)->update($values);
        } else {
            Post::create($values + ['published_at' => now()]);
        }

        $this->resetForm();
        session()->flash('status', 'تم حفظ الخبر.');
    }

    public function toggle(int $id): void
    {
        $post = Post::findOrFail($id);
        $post->update(['is_published' => ! $post->is_published]);
    }

    public function delete(int $id): void
    {
        Post::findOrFail($id)->delete();
        session()->flash('status', 'تم الحذف.');
    }

    public function render()
    {
        return view('livewire.admin.posts', [
            'posts' => Post::orderByDesc('published_at')->get(),
            'kinds' => Post::KINDS,
        ])->layout('components.layouts.admin', ['title' => 'أخبار المجتمع']);
    }
}
