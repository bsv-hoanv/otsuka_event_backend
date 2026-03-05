<?php

namespace App\Services;

use App\Contracts\RepositoryInterface;
use App\Repositories\EventRepository;

class EventService extends BaseService
{
    /**
     * Get the repository instance
     */
    public function getRepository(): RepositoryInterface
    {
        return new EventRepository();
    }

    /**
     * Get active events with business logic
     */
    public function getActiveEvents($perPage = 15)
    {
        return $this->repository->getActiveEvents($perPage);
    }

    /**
     * Get upcoming events
     */
    public function getUpcomingEvents($limit = 10)
    {
        return $this->repository->getUpcomingEvents($limit);
    }

    /**
     * Search events with business logic
     */
    public function searchEvents($keyword, $perPage = 15)
    {
        // Add business logic here if needed
        // Example: cleaning the keyword, adding validation, etc.
        
        if (strlen($keyword) < 2) {
            throw new \InvalidArgumentException('Search keyword must be at least 2 characters');
        }

        return $this->repository->search($keyword, $perPage);
    }

    /**
     * Get events by status with business logic
     */
    public function getEventsByStatus($status, $perPage = 15)
    {
        $validStatuses = ['active', 'inactive', 'draft', 'completed'];
        
        if (!in_array($status, $validStatuses)) {
            throw new \InvalidArgumentException("Invalid status: {$status}");
        }

        return $this->repository->getByStatus($status, $perPage);
    }

    /**
     * Create event with business logic
     */
    public function createEvent(array $data)
    {
        // Add business logic here
        // Example: validate capacity, dates, etc.
        
        if ($data['start_date'] >= $data['end_date']) {
            throw new \InvalidArgumentException('Start date must be before end date');
        }

        return $this->repository->create($data);
    }

    /**
     * Update event with business logic
     */
    public function updateEvent($id, array $data)
    {
        $event = $this->repository->findById($id);
        
        // Add business logic here
        if (isset($data['start_date']) && isset($data['end_date'])) {
            if ($data['start_date'] >= $data['end_date']) {
                throw new \InvalidArgumentException('Start date must be before end date');
            }
        }

        return $this->repository->update($id, $data);
    }

    /**
     * Delete event with business logic
     */
    public function deleteEvent($id)
    {
        // Add business logic here
        // Example: check if event has registrations, etc.
        
        return $this->repository->delete($id);
    }
}
