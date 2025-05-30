<?php
namespace App\Services;

use App\Repositories\Post\PostRepositoryInterface;

class PostService
{
    public function __construct(private PostRepositoryInterface $postRepo) {}

    public function getAll()
    {
        return $this->postRepo->all();
    }

    public function find(int $id)
    {
        return $this->postRepo->find($id);
    }

    public function create(array $data)
    {
        return $this->postRepo->create($data);
    }

    public function update(int $id, array $data)
    {
        return $this->postRepo->update($id, $data);
    }

    public function delete(int $id)
    {
        return $this->postRepo->delete($id);
    }

    public function getUsers()
    {
        return $this->postRepo->getUsers(); // Assuming this method exists in PostRepositoryInterface
    }
}
