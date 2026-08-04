<?php

namespace App\Support\EventLedger;

use App\Models\BusinessEvent;
use Illuminate\Support\Facades\DB;

class DatabaseBusinessEventRecorder implements BusinessEventRecorder
{
    public function record(BusinessEventEnvelope $envelope): BusinessEvent
    {
        $businessEvent = DB::transaction(function () use ($envelope): BusinessEvent {
            $attributes = $envelope->toLedgerAttributes();

            $businessEvent = BusinessEvent::query()->firstOrCreate(
                ['event_id' => $attributes['event_id']],
                $attributes,
            );

            return $businessEvent->refresh();
        });

        BusinessEventRecorded::dispatch($businessEvent);

        $businessEvent->forceFill([
            'dispatched_at' => now(),
        ])->save();

        return $businessEvent->refresh();
    }
}
