<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CreateHuntingBookingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HuntingBookingController extends Controller
{
    /**
     * @throws \HttpException
     */
    public function create(Request $request)
    {
        $request->validate([
            'guide_id' => ['required', 'integer'],
            'date' => ['required', 'date'],
            'participants_count' => ['required', 'int'],
            'tour_name' => ['required', 'int']
        ]);

        if ($request->participants_count > 10) {
            abort(400, 'Booking participants count exceeds limit of 10');
        }

        try {
            (new CreateHuntingBookingService($request->guide_id, $request->guide_name, $request->date, $request->participants_count))->handle();
        } catch (\HttpException $exception) {
            throw $exception;
        } catch (\Exception $exception) {
            \Illuminate\Log\log($exception->getMessage());

            return new JsonResponse('Server error', 500);
        }

        return new JsonResponse('Ok', 200);
    }
}
