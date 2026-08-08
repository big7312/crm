<?php

namespace App\Support\Configuration;

use App\Models\CustomFieldDefinition;

class CustomFieldTypeChangePlanner
{
    public function planForField(CustomFieldDefinition $field, string $toType): FieldTypeChangePlan
    {
        return FieldTypeCompatibilityMatrix::plan($field->field_type, $toType);
    }
}
