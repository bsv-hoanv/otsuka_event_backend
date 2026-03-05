<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Http\Resources\EventCollection;
use App\Http\Resources\EventResource;
use App\Services\EventService;
use Illuminate\Http\JsonResponse;

class EventController extends Controller
{
    /**
     * @var EventService
     */
    private $eventService;

    /**
     * EventController constructor
     */
    public function __construct(EventService $eventService)
    {
        $this->eventService = $eventService;
    }

    /**
     * Display a listing of events
     */
    public function index(): JsonResponse
    {
        try {
            $events = $this->eventService->paginate(15);
            return response()->json([
                'success' => true,
                'message' => 'Events retrieved successfully',
                'data' => new EventCollection($events),
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving events',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get active events
     */
    public function active(): JsonResponse
    {
        try {
            $events = $this->eventService->getActiveEvents(15);
            return response()->json([
                'success' => true,
                'message' => 'Active events retrieved successfully',
                'data' => new EventCollection($events),
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving active events',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get upcoming events
     */
    public function upcoming(): JsonResponse
    {
        try {
            $events = $this->eventService->getUpcomingEvents(10);
            return response()->json([
                'success' => true,
                'message' => 'Upcoming events retrieved successfully',
                'data' => EventResource::collection($events),
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving upcoming events',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Search events
     */
    public function search(): JsonResponse
    {
        try {
            $keyword = request()->query('q');
            
            if (!$keyword) {
                return response()->json([
                    'success' => false,
                    'message' => 'Search keyword is required',
                ], 400);
            }

            $events = $this->eventService->searchEvents($keyword, 15);
            return response()->json([
                'success' => true,
                'message' => 'Events searched successfully',
                'data' => new EventCollection($events),
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error searching events',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Store a newly created event
     */
    public function store(StoreEventRequest $request): JsonResponse
    {
        try {
            $event = $this->eventService->createEvent($request->validated());
            return response()->json([
                'success' => true,
                'message' => 'Event created successfully',
                'data' => new EventResource($event),
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error creating event',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified event
     */
    public function show($id): JsonResponse
    {
        try {
            $event = $this->eventService->getById($id);
            return response()->json([
                'success' => true,
                'message' => 'Event retrieved successfully',
                'data' => new EventResource($event),
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Event not found',
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving event',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update the specified event
     */
    public function update(UpdateEventRequest $request, $id): JsonResponse
    {
        try {
            $event = $this->eventService->updateEvent($id, $request->validated());
            return response()->json([
                'success' => true,
                'message' => 'Event updated successfully',
                'data' => new EventResource($event),
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Event not found',
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating event',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove the specified event
     */
    public function destroy($id): JsonResponse
    {
        try {
            $this->eventService->deleteEvent($id);
            return response()->json([
                'success' => true,
                'message' => 'Event deleted successfully',
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Event not found',
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting event',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
