<?php

namespace App\Enums;

enum WorksheetType: string
{
    case Ontology = 'ontology';
    case Question = 'question';
    case Ignored = 'ignored';

    /**
     * Get the human-readable label for the worksheet type.
     */
    public function label(): string
    {
        return match ($this) {
            self::Ontology => 'Ontology',
            self::Question => 'Question',
            self::Ignored => 'Ignored',
        };
    }

    /**
     * Check if this is a question worksheet (has production_ready + topic_concept_name).
     */
    public function isQuestion(): bool
    {
        return $this === self::Question;
    }

    /** @return array<int, string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return array_combine(
            self::values(),
            array_map(fn ($case) => $case->label(), self::cases()),
        );
    }
}
