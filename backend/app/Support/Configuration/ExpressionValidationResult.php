<?php

namespace App\Support\Configuration;

final readonly class ExpressionValidationResult
{
    /**
     * @param  list<string>  $errors
     * @param  list<string>  $warnings
     * @param  list<string>  $referencedFields
     */
    public function __construct(
        public bool $valid,
        public array $errors,
        public array $warnings,
        public array $referencedFields,
        public int $conditionCount,
        public int $maxDepth,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'valid' => $this->valid,
            'errors' => $this->errors,
            'warnings' => $this->warnings,
            'referenced_fields' => $this->referencedFields,
            'condition_count' => $this->conditionCount,
            'max_depth' => $this->maxDepth,
        ];
    }
}
