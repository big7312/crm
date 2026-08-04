<?php

namespace App\Support\EventLedger;

use App\Models\BusinessEvent;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class BusinessEventRecorded
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(
        public readonly BusinessEvent $businessEvent,
    ) {}
}
