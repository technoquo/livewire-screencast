<?php

namespace App\Livewire;

use App\Models\Post;
use Livewire\Attributes\Rule;
use Livewire\Component;


class CreatePost extends Component
{
    #[Rule('required|min:3')]
    public $title = '';

    #[Rule('required|min:5')]
    public $content = '';

    public function messages(): array
    {
        return [
            'title.required' => 'Título obligatorio',
            'title.min' => 'Título debe tener al menos 3 caracteres',
            'content.required' => 'Contenido obligatorio',
            'content.min' => 'Contenido debe tener al menos 10 caracteres',
        ];
    }

    public function save()
    {
        $this->validate([
            'title' => 'required|min:3',
            'content' => 'required|min:5',
        ]);
        Post::create([
            'title' => $this->title,
            'content' => $this->content,
        ]);

        $this->redirect('/show-posts');

    }
    public function render()
    {
        return view('livewire.create-post');
    }
}
