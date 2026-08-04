<?php

namespace App\Support\EventLedger;

use App\Models\BusinessEvent;

interface BusinessEventRecorder
{
    public function record(BusinessEventEnvelope $envelope): BusinessEvent;
}
