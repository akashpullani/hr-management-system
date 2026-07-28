<?php

namespace App\Http\Controllers;

use App\Http\Requests\Holiday\StoreHolidayRequest;
use App\Http\Requests\Holiday\UpdateHolidayRequest;
use App\Services\HolidayService;
use Illuminate\Http\JsonResponse;

class HolidayController extends Controller
{
    /**
     * Holiday Service Instance.
     */
    protected HolidayService $holidayService;

    /**
     * Constructor.
     */
    public function __construct(HolidayService $holidayService)
    {
        $this->holidayService = $holidayService;
    }

    /**
     * Display all holidays.
     */
    public function index(): JsonResponse
    {
        $response = $this->holidayService->getAllHolidays();

        return response()->json($response);
    }

    /**
     * Store a new holiday.
     */
    public function store(StoreHolidayRequest $request): JsonResponse
    {
        $response = $this->holidayService
            ->createHoliday($request->validated());

        return response()->json($response, 201);
    }

    /**
     * Display a specific holiday.
     */
    public function show(int $id): JsonResponse
    {
        $response = $this->holidayService
            ->getHolidayById($id);

        return response()->json(
            $response,
            $response['success'] ? 200 : 404
        );
    }

    /**
     * Update a holiday.
     */
    public function update(
        UpdateHolidayRequest $request,
        int $id
    ): JsonResponse {

        $response = $this->holidayService
            ->updateHoliday(
                $id,
                $request->validated()
            );

        return response()->json(
            $response,
            $response['success'] ? 200 : 404
        );
    }

    /**
     * Delete a holiday.
     */
    public function destroy(int $id): JsonResponse
    {
        $response = $this->holidayService
            ->deleteHoliday($id);

        return response()->json(
            $response,
            $response['success'] ? 200 : 404
        );
    }
}