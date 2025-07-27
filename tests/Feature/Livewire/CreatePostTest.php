<?php

namespace Tests\Feature\Livewire;

use App\Livewire\CreatePost;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Livewire\Livewire;
use Tests\TestCase;

class CreatePostTest extends TestCase
{
    use RefreshDatabase; // 🔧 importante para tener base limpia

    public function test_renders_successfully()
    {
        Livewire::test(CreatePost::class)
            ->assertStatus(200);
    }

    public function test_can_create_new_post()
    {
        $post = Post::whereTitle('Some Title')->first();

        $this->assertNull($post);

        Livewire::test(CreatePost::class)
            ->set('title', 'Some Title')
            ->set('content', 'This is the content of the post')
            ->call('save');

        $post = Post::whereTitle('Some Title')->first();

        $this->assertNotNull($post);
        $this->assertSame('Some Title', $post->title);
        $this->assertSame('This is the content of the post', $post->content);
    }

      public function test_title_is_required()
      {
            Livewire::test(CreatePost::class)
                ->set('title', '')
                ->set('content', 'This is the content of the post')
                ->call('save')
                ->assertHasErrors(['title' => 'required']);

            $this->assertDatabaseCount('posts', 0);
      }

        public function test_content_is_required()
        {
                Livewire::test(CreatePost::class)
                    ->set('title', 'Some Title')
                    ->set('content', '')
                    ->call('save')
                    ->assertHasErrors(['content' => 'required']);

                $this->assertDatabaseCount('posts', 0);
        }
}
