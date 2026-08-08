<?php

namespace App\Support\Configuration;

use App\Models\ConfigurableModule;
use App\Models\CustomFieldDefinition;
use Illuminate\Support\Collection;

class ExpressionValidator
{
    public const MAX_DEPTH = 5;

    public const MAX_CONDITIONS = 25;

    /**
     * @param  array<string, mixed>  $expression
     */
    public function validateForModule(ConfigurableModule|string $module, array $expression): ExpressionValidationResult
    {
        $fields = $this->fieldsForModule($module);
        $errors = [];
        $warnings = [];
        $referencedFields = [];
        $conditionCount = 0;
        $maxDepth = 0;

        $this->validateNode($expression, $fields, 1, $errors, $warnings, $referencedFields, $conditionCount, $maxDepth);

        if ($conditionCount > self::MAX_CONDITIONS) {
            $errors[] = 'Expression exceeds the maximum condition count of '.self::MAX_CONDITIONS.'.';
        }

        return new ExpressionValidationResult(
            $errors === [],
            array_values(array_unique($errors)),
            array_values(array_unique($warnings)),
            array_values(array_unique($referencedFields)),
            $conditionCount,
            $maxDepth,
        );
    }

    /**
     * @param  Collection<string, CustomFieldDefinition>  $fields
     * @param  list<string>  $errors
     * @param  list<string>  $warnings
     * @param  list<string>  $referencedFields
     */
    private function validateNode(
        mixed $node,
        Collection $fields,
        int $depth,
        array &$errors,
        array &$warnings,
        array &$referencedFields,
        int &$conditionCount,
        int &$maxDepth,
    ): void {
        $maxDepth = max($maxDepth, $depth);

        if ($depth > self::MAX_DEPTH) {
            $errors[] = 'Expression exceeds the maximum depth of '.self::MAX_DEPTH.'.';

            return;
        }

        if (! is_array($node)) {
            $errors[] = 'Expression node must be an object.';

            return;
        }

        $type = $node['type'] ?? null;

        if ($type === 'group') {
            $this->validateGroupNode($node, $fields, $depth, $errors, $warnings, $referencedFields, $conditionCount, $maxDepth);

            return;
        }

        if ($type === 'condition') {
            $this->validateConditionNode($node, $fields, $errors, $referencedFields, $conditionCount);

            return;
        }

        $errors[] = 'Expression node type must be one of: group, condition.';
    }

    /**
     * @param  array<string, mixed>  $node
     * @param  Collection<string, CustomFieldDefinition>  $fields
     * @param  list<string>  $errors
     * @param  list<string>  $warnings
     * @param  list<string>  $referencedFields
     */
    private function validateGroupNode(
        array $node,
        Collection $fields,
        int $depth,
        array &$errors,
        array &$warnings,
        array &$referencedFields,
        int &$conditionCount,
        int &$maxDepth,
    ): void {
        $this->rejectUnexpectedKeys($node, ['type', 'operator', 'children'], $errors);

        $operator = $node['operator'] ?? null;
        if (! in_array($operator, ['and', 'or', 'not'], true)) {
            $errors[] = 'Group operator must be one of: and, or, not.';
        }

        $children = $node['children'] ?? null;
        if (! is_array($children) || $children === []) {
            $errors[] = 'Group node must contain at least one child.';

            return;
        }

        if ($operator === 'not' && count($children) !== 1) {
            $errors[] = 'Not group must contain exactly one child.';
        }

        foreach ($children as $child) {
            $this->validateNode($child, $fields, $depth + 1, $errors, $warnings, $referencedFields, $conditionCount, $maxDepth);
        }
    }

    /**
     * @param  array<string, mixed>  $node
     * @param  Collection<string, CustomFieldDefinition>  $fields
     * @param  list<string>  $errors
     * @param  list<string>  $referencedFields
     */
    private function validateConditionNode(
        array $node,
        Collection $fields,
        array &$errors,
        array &$referencedFields,
        int &$conditionCount,
    ): void {
        $conditionCount++;
        $this->rejectUnexpectedKeys($node, ['type', 'field', 'operator', 'value'], $errors);

        $fieldKey = $node['field'] ?? null;
        if (! is_string($fieldKey) || preg_match('/^[a-z][a-z0-9_]*$/', $fieldKey) !== 1) {
            $errors[] = 'Condition field must be a lower snake case API name.';

            return;
        }

        $field = $fields->get($fieldKey);
        if (! $field instanceof CustomFieldDefinition) {
            $errors[] = "Unknown field [{$fieldKey}] for this module target.";

            return;
        }

        $referencedFields[] = $fieldKey;

        $operator = $node['operator'] ?? null;
        if (! is_string($operator)) {
            $errors[] = "Condition operator is required for field [{$fieldKey}].";

            return;
        }

        if (! in_array($operator, $this->operatorsForFieldType($field->field_type), true)) {
            $errors[] = "Operator [{$operator}] is not compatible with field [{$fieldKey}] of type [{$field->field_type}].";

            return;
        }

        $this->validateValue($field, $operator, array_key_exists('value', $node), $node['value'] ?? null, $errors);
    }

    /**
     * @param  list<string>  $errors
     */
    private function validateValue(CustomFieldDefinition $field, string $operator, bool $hasValue, mixed $value, array &$errors): void
    {
        if (in_array($operator, [ExpressionOperator::IS_NULL, ExpressionOperator::IS_NOT_NULL], true)) {
            if ($hasValue) {
                $errors[] = "Operator [{$operator}] must not include a value.";
            }

            return;
        }

        if (! $hasValue) {
            $errors[] = "Operator [{$operator}] requires a value.";

            return;
        }

        if (in_array($operator, [ExpressionOperator::IN, ExpressionOperator::NOT_IN], true)) {
            if (! is_array($value) || $value === []) {
                $errors[] = "Operator [{$operator}] requires a non-empty array value.";

                return;
            }

            foreach ($value as $item) {
                $this->validateScalarValue($field, $operator, $item, $errors);
            }

            return;
        }

        $this->validateScalarValue($field, $operator, $value, $errors);
    }

    /**
     * @param  list<string>  $errors
     */
    private function validateScalarValue(CustomFieldDefinition $field, string $operator, mixed $value, array &$errors): void
    {
        if (in_array($field->field_type, [
            CustomFieldType::INTEGER,
            CustomFieldType::DECIMAL,
            CustomFieldType::CURRENCY,
            CustomFieldType::PERCENTAGE,
        ], true) && ! is_numeric($value)) {
            $errors[] = "Operator [{$operator}] requires numeric values for field [{$field->api_name}].";
        }

        if ($field->field_type === CustomFieldType::BOOLEAN && ! is_bool($value)) {
            $errors[] = "Operator [{$operator}] requires boolean values for field [{$field->api_name}].";
        }

        if ($field->field_type === CustomFieldType::DATE && (! is_string($value) || preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) !== 1)) {
            $errors[] = "Operator [{$operator}] requires YYYY-MM-DD values for field [{$field->api_name}].";
        }

        if ($field->field_type === CustomFieldType::DATETIME && (! is_string($value) || strtotime($value) === false)) {
            $errors[] = "Operator [{$operator}] requires datetime string values for field [{$field->api_name}].";
        }

        if (in_array($field->field_type, [
            CustomFieldType::TEXT,
            CustomFieldType::LONG_TEXT,
            CustomFieldType::EMAIL,
            CustomFieldType::PHONE,
            CustomFieldType::URL,
            CustomFieldType::PICKLIST,
            CustomFieldType::MULTI_SELECT,
        ], true) && ! is_string($value)) {
            $errors[] = "Operator [{$operator}] requires string values for field [{$field->api_name}].";
        }
    }

    /**
     * @return list<string>
     */
    private function operatorsForFieldType(string $fieldType): array
    {
        return match ($fieldType) {
            CustomFieldType::INTEGER,
            CustomFieldType::DECIMAL,
            CustomFieldType::CURRENCY,
            CustomFieldType::PERCENTAGE => [
                ExpressionOperator::EQUALS,
                ExpressionOperator::NOT_EQUALS,
                ExpressionOperator::GREATER_THAN,
                ExpressionOperator::GREATER_THAN_OR_EQUAL,
                ExpressionOperator::LESS_THAN,
                ExpressionOperator::LESS_THAN_OR_EQUAL,
                ExpressionOperator::IN,
                ExpressionOperator::NOT_IN,
                ExpressionOperator::IS_NULL,
                ExpressionOperator::IS_NOT_NULL,
            ],
            CustomFieldType::BOOLEAN => [
                ExpressionOperator::EQUALS,
                ExpressionOperator::NOT_EQUALS,
                ExpressionOperator::IS_NULL,
                ExpressionOperator::IS_NOT_NULL,
            ],
            CustomFieldType::DATE,
            CustomFieldType::DATETIME => [
                ExpressionOperator::EQUALS,
                ExpressionOperator::NOT_EQUALS,
                ExpressionOperator::BEFORE,
                ExpressionOperator::AFTER,
                ExpressionOperator::ON_OR_BEFORE,
                ExpressionOperator::ON_OR_AFTER,
                ExpressionOperator::IN,
                ExpressionOperator::NOT_IN,
                ExpressionOperator::IS_NULL,
                ExpressionOperator::IS_NOT_NULL,
            ],
            CustomFieldType::PICKLIST => [
                ExpressionOperator::EQUALS,
                ExpressionOperator::NOT_EQUALS,
                ExpressionOperator::IN,
                ExpressionOperator::NOT_IN,
                ExpressionOperator::IS_NULL,
                ExpressionOperator::IS_NOT_NULL,
            ],
            CustomFieldType::MULTI_SELECT => [
                ExpressionOperator::CONTAINS,
                ExpressionOperator::IN,
                ExpressionOperator::NOT_IN,
                ExpressionOperator::IS_NULL,
                ExpressionOperator::IS_NOT_NULL,
            ],
            default => [
                ExpressionOperator::EQUALS,
                ExpressionOperator::NOT_EQUALS,
                ExpressionOperator::CONTAINS,
                ExpressionOperator::STARTS_WITH,
                ExpressionOperator::IN,
                ExpressionOperator::NOT_IN,
                ExpressionOperator::IS_NULL,
                ExpressionOperator::IS_NOT_NULL,
            ],
        };
    }

    /**
     * @param  array<string, mixed>  $node
     * @param  list<string>  $allowedKeys
     * @param  list<string>  $errors
     */
    private function rejectUnexpectedKeys(array $node, array $allowedKeys, array &$errors): void
    {
        foreach (array_keys($node) as $key) {
            if (! in_array($key, $allowedKeys, true)) {
                $errors[] = "Expression node contains unsupported key [{$key}].";
            }
        }
    }

    /**
     * @return Collection<string, CustomFieldDefinition>
     */
    private function fieldsForModule(ConfigurableModule|string $module): Collection
    {
        $query = CustomFieldDefinition::query();

        if ($module instanceof ConfigurableModule) {
            $query->where('configurable_module_id', $module->id);
        } else {
            $moduleModel = ConfigurableModule::query()->where('key', $module)->firstOrFail();
            $query->where('configurable_module_id', $moduleModel->id);
        }

        return $query->get()->keyBy('api_name');
    }
}
