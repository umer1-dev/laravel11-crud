<?php
namespace App\Repositories\Post;

use App\Models\Post;
use App\Models\User;

class PostRepository implements PostRepositoryInterface
{
    public function all()
    {
        return Post::with('user');
    }

    public function find(int $id)
    {
        return Post::findOrFail($id);
    }

    public function create(array $data)
    {
        return Post::create($data);
    }

    public function update(int $id, array $data)
    {
        $post = $this->find($id);
        $post->update($data);
        return $post;
    }

    public function delete(int $id)
    {
        $post = $this->find($id);
        return $post->delete();
    }

    public function getUsers()
    {
        return User::get();
    }

}
