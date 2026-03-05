<?php

namespace App\Repositories;

use App\Contracts\RepositoryInterface;
use Illuminate\Database\Eloquent\Model;

abstract class BaseRepository implements RepositoryInterface
{
    /**
     * @var Model
     */
    protected $model;

    /**
     * BaseRepository constructor
     */
    public function __construct()
    {
        $this->model = $this->getModel();
    }

    /**
     * Get the model instance
     */
    abstract public function getModel();

    /**
     * Get all records
     */
    public function getAll()
    {
        return $this->model->all();
    }

    /**
     * Find a record by ID
     */
    public function findById($id)
    {
        return $this->model->findOrFail($id);
    }

    /**
     * Create a new record
     */
    public function create(array $data)
    {
        return $this->model->create($data);
    }

    /**
     * Update a record
     */
    public function update($id, array $data)
    {
        $model = $this->findById($id);
        $model->update($data);
        return $model;
    }

    /**
     * Delete a record
     */
    public function delete($id)
    {
        $model = $this->findById($id);
        return $model->delete();
    }

    /**
     * Get records with pagination
     */
    public function paginate($perPage = 15)
    {
        return $this->model->paginate($perPage);
    }

    /**
     * Find records by criteria
     */
    public function findByCriteria(array $criteria)
    {
        $query = $this->model;

        foreach ($criteria as $key => $value) {
            if ($value !== null) {
                $query = $query->where($key, $value);
            }
        }

        return $query->get();
    }

    /**
     * Get the model instance fresh
     */
    protected function resetModel()
    {
        $this->model = $this->getModel();
    }
}
