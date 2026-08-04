<?php

namespace App\Support\Audit;

use App\Models\AuditLogEntry;

interface AuditRecorder
{
    public function record(AuditEntryData $entry): AuditLogEntry;
}
