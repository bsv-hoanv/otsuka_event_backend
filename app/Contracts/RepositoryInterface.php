<?php

namespace App\Contracts;

interface RepositoryInterface
{
    /**
     * Get all records
     */
    public function getAll();

    /**
     * Find a record by ID
     */
    public function findById($id);

    /**
     * Create a new record
     */
    public function create(array $data);

    /**
     * Update a record
     */
    public function update($id, array $data);

    /**
     * Delete a record
     */
    public function delete($id);

    /**
     * Get records with pagination
     */
    public function paginate($perPage = 15);

    /**
     * Find records by criteria
     */
    public function findByCriteria(array $criteria);
}
