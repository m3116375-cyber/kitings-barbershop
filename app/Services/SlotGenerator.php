<?php

namespace App\Services;

use App\Models\OperatingHour;
use App\Models\Slot;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class SlotGenerator
{
    public static function ensureForDate(string|Carbon $date): Collection
    {
        $d = Carbon::parse($date)->startOfDay();
        $dateStr = $d->toDateString();

        $hour = OperatingHour::where('day_of_week', $d->dayOfWeek)->first();

        if (!$hour || !$hour->is_open) {
            return Slot::where('date', $dateStr)
                ->orderBy('start_time')
                ->get();
        }

        $cursor = Carbon::parse($dateStr . ' ' . $hour->open_time);
        $close = Carbon::parse($dateStr . ' ' . $hour->close_time);

        // Jika jam tutup 00:00 atau lebih awal dari jam buka,
        // berarti operasional berakhir pada hari berikutnya.
        if ($close->lte($cursor)) {
            $close->addDay();
        }

        $duration = max(5, (int) $hour->slot_duration);

        while ($cursor->copy()->addMinutes($duration)->lte($close)) {
            $end = $cursor->copy()->addMinutes($duration);

            Slot::firstOrCreate(
                [
                    'date' => $dateStr,
                    'start_time' => $cursor->format('H:i:s'),
                ],
                [
                    'end_time' => $end->format('H:i:s'),
                    'capacity' => $hour->capacity,
                ]
            );

            $cursor = $end;
        }

        return Slot::where('date', $dateStr)
            ->orderBy('start_time')
            ->get();
    }
}
