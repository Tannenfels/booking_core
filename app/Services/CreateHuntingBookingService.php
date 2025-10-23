<?php

namespace App\Services;

use App\Models\Guide;
use App\Models\HuntingBooking;
use Carbon\Carbon;
use HttpException;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class CreateHuntingBookingService extends Service
{
    protected Guide $guide;

    //TODO: подумать о DTO
    public function __construct(
        protected int $guideId,
        protected string $tourName,
        protected Carbon $date,
        protected int $participantsCount
    )
    {
    }

    /**
     * @throws HttpException
     */
    public function handle(): true
    {
        try {
            $this->guide = Guide::query()->findOrFail($this->guideId);
        } catch (ModelNotFoundException) {
            throw new HttpException('Guide not found by id: ' . $this->guideId, 404);
        }

        if ($this->guide->is_active === false) {
            throw new HttpException('Guide with id: ' . $this->guideId . ' is inactive', 400);
        }
        /**
         * @var User $user
         */
        $user = auth()->user();
        $name = $user->name;

        /*
         * проверка опущена в рамках ТЗ, но на реальной задаче лучше проверить
         */
        if (empty($name)) {
            //throw new Exception(...)
        }


        $booking = $this->getBookingsByDateAndGuideId();
        if (!empty($booking)) {
            abort(400, 'Booking already exist for guide_id: ' . $this->guideId . ' and date: ' . $this->date->toDateString());
        }
        $booking = new HuntingBooking();
        $booking->guide_id = $this->guide->id;
        $booking->tour_name = $this->tourName;
        $booking->date = $this->date;
        $booking->hunter_name = $name;
        $booking->participants_count = $this->participantsCount;
        $booking->save();

        return true;
    }

    /**
     * @return HuntingBooking|null
     */
    protected function getBookingsByDateAndGuideId(): ?HuntingBooking
    {
        return HuntingBooking::query()
            ->where('guide_id', '=', $this->guideId)
            ->where('date', '=', $this->date->toDateString())
            ->first();
    }
}
