<?php

namespace App\Repositories;

use App\Models\Event;

class EventRepository extends BaseRepository
{
    /**
     * Get the model class name
     */
    public function getModel()
    {
        return new Event();
    }

    /**
     * Get active events with pagination
     */
    public function getActiveEvents($perPage = 15)
    {
        return $this->model
            ->where('status', 'active')
            ->orderBy('start_date', 'asc')
            ->paginate($perPage);
    }

    /**
     * Get upcoming events
     */
    public function getUpcomingEvents($limit = 10)
    {
        return $this->model
            ->where('start_date', '>', now())
            ->orderBy('start_date', 'asc')
            ->limit($limit)
            ->get();
    }

    /**
     * Search events by title or description
     */
    public function search($keyword, $perPage = 15)
    {
        return $this->model
            ->where('title', 'like', "%{$keyword}%")
            ->orWhere('description', 'like', "%{$keyword}%")
            ->paginate($perPage);
    }

    /**
     * Get events by status
     */
    public function getByStatus($status, $perPage = 15)
    {
        return $this->model
            ->where('status', $status)
            ->paginate($perPage);
    }
}
