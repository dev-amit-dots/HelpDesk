<?php

namespace App\Services;

use App\Repositories\CategoryRepository;

class CategoryService extends BaseService
{
    protected CategoryRepository $repository;

    public function __construct(CategoryRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAllCategories()
    {
        return $this->repository->all();
    }

    public function getActiveCategories()
    {
        return $this->repository->active();
    }

    public function createCategory(array $data)
    {
        return $this->repository->create($data);
    }

    public function updateCategory(mixed $id, array $data)
    {
        return $this->repository->update($id, $data);
    }

    public function deleteCategory(mixed $id)
    {
        return $this->repository->delete($id);
    }

    public function findCategory(mixed $id)
    {
        return $this->repository->findOrFail($id);
    }
}
