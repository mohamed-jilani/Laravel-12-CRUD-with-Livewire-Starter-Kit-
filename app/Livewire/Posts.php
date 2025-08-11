<?php

namespace App\Livewire;

use App\Models\Post;
use Flux\Flux;
use Livewire\Attributes\On;
use Livewire\Component;

class Posts extends Component
{
    public $posts, $postId;

    public function mount()
    {
        $this->posts = Post::all();
    }
    public function render()
    {
        return view('livewire.posts');
    }

    #[On("reloadPosts")]
    public function reloadPosts()
    {
        $this->posts = Post::all();
    }

    public function delete($postId){
        Flux::modal("delete-post")->show();
        $this->postId = $postId;
    }

    public function deletePost(){
        $post = Post::find($this->postId);
        $post->delete();
        Flux::modal("delete-post")->close();
        $this->reloadPosts();
    }
    public function edit($id){
        $this->dispatch("editPost",$id);
    }

}
