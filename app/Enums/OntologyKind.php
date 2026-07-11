<?php

namespace App\Enums;

enum OntologyKind: string
{
    case ExamBlueprint = 'exam_blueprint';
    case Domains = 'domains';
    case Objectives = 'objectives';
    case Topics = 'topics';
    case Concepts = 'concepts';
    case SupportingTasks = 'supporting_tasks';

    /**
     * Get the human-readable label for the ontology kind.
     */
    public function label(): string
    {
        return match ($this) {
            self::ExamBlueprint => 'Exam Blueprint',
            self::Domains => 'Domains',
            self::Objectives => 'Objectives',
            self::Topics => 'Topics',
            self::Concepts => 'Concepts',
            self::SupportingTasks => 'Supporting Tasks',
        };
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
