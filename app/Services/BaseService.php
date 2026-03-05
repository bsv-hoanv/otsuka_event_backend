<?php

namespace App\Services;

use App\Contracts\RepositoryInterface;

abstract class BaseService
{
    /**
     * @var RepositoryInterface
     */
    protected $repository;

    /**
     * Get the repository instance
     */
    abstract public function getRepository(): RepositoryInterface;

    /**
     * Initialize repository
     */
    public function __construct()
    {
        $this->repository = $this->getRepository();
    }

    /**
     * Get all records
     */
    public function getAll()
    {
        return $this->repository->getAll();
    }

    /**
     * Get a single record by ID
     */
    public function getById($id)
    {
        return $this->repository->findById($id);
    }

    /**
     * Create a new record with business logic
     */
    public function store(array $data)
    {
        return $this->repository->create($data);
    }

    /**
     * Update a record with business logic
     */
    public function update($id, array $data)
    {
        return $this->repository->update($id, $data);
    }

    /**
     * Delete a record
     */
    public function delete($id)
    {
        return $this->repository->delete($id);
    }

    /**
     * Get paginated records
     */
    public function paginate($perPage = 15)
    {
        return $this->repository->paginate($perPage);
    }

    /**
     * Find records by criteria
     */
    public function findByCriteria(array $criteria)
    {
        return $this->repository->findByCriteria($criteria);
    }
}
