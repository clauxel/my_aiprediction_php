<?php

declare(strict_types=1);

namespace AiPrediction\ForecastScore;

use InvalidArgumentException;

final class Score
{
    /** @param iterable<array{p:float|int,outcome:int}> $rows */
    public static function evaluate(iterable $rows, int $binCount = 10): array
    {
        if ($binCount < 1 || $binCount > 10000) {
            throw new InvalidArgumentException('Choose between 1 and 10000 bins.');
        }
        $count = 0;
        $brier = $loss = $error = 0.0;
        $bins = [];
        foreach ($rows as $row) {
            if (!is_array($row)) {
                throw new InvalidArgumentException('Each forecast must be an array.');
            }
            $p = $row['p'] ?? null;
            $y = $row['outcome'] ?? null;
            if ((!is_float($p) && !is_int($p)) || !is_finite($p) || $p < 0 || $p > 1
                || ($y !== 0 && $y !== 1)) {
                throw new InvalidArgumentException('Expected probability in [0,1] and integer outcome 0 or 1.');
            }
            ++$count;
            $brier += ($p - $y) ** 2;
            $loss -= $y === 1 ? log($p) : log1p(-$p);
            $i = min($binCount - 1, (int) ($p * $binCount));
            $bins[$i] ??= ['count' => 0, 'meanP' => 0.0, 'observed' => 0.0];
            ++$bins[$i]['count'];
            $bins[$i]['meanP'] += $p;
            $bins[$i]['observed'] += $y;
        }
        if (!$count) {
            throw new InvalidArgumentException('Supply at least one resolved forecast.');
        }
        ksort($bins);
        foreach ($bins as $i => $bin) {
            $error += abs($bin['meanP'] - $bin['observed']);
            $bins[$i]['meanP'] /= $bin['count'];
            $bins[$i]['observed'] /= $bin['count'];
        }
        return ['count' => $count, 'brier' => $brier / $count, 'logLoss' => $loss / $count,
                'ece' => $error / $count, 'bins' => $bins];
    }
}
