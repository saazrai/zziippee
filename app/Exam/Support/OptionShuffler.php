<?php

namespace App\Exam\Support;

class OptionShuffler
{
    /**
     * Deterministically shuffle options and their paired justifications.
     *
     * Seeded by question ID so every user sees the same non-natural ordering,
     * which prevents pattern memorisation (e.g. "option 1 is always correct").
     * The seed is stable across sessions so review pages match what the user saw.
     *
     * @param  list<mixed>  $options
     * @param  list<mixed>  $justifications
     * @return array{options: list<mixed>, justifications: list<mixed>}
     */
    public static function shuffle(int $questionId, array $options, array $justifications): array
    {
        $options = array_values($options);
        $justifications = array_values($justifications);
        $count = count($options);
        if ($count <= 1) {
            return ['options' => $options, 'justifications' => $justifications];
        }

        $indices = range(0, $count - 1);
        mt_srand(crc32((string) $questionId));
        shuffle($indices);
        mt_srand(); // restore to time-based seed

        $shuffledOptions = [];
        $shuffledJustifications = [];
        foreach ($indices as $i) {
            $shuffledOptions[] = $options[$i];
            if (array_key_exists($i, $justifications)) {
                $shuffledJustifications[] = $justifications[$i];
            }
        }

        return ['options' => $shuffledOptions, 'justifications' => $shuffledJustifications];
    }
}
