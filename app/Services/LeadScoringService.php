<?php

namespace App\Services;

class LeadScoringService
{
    public function score(array $attributes): int
    {
        $score = 25;

        $score += match ($attributes['investment_range'] ?? null) {
            '30L+' => 40,
            '20L-30L' => 28,
            default => 18,
        };

        $shopSize = (int) preg_replace('/\D+/', '', (string) ($attributes['shop_size'] ?? '0'));

        if ($shopSize >= 1000) {
            $score += 25;
        } elseif ($shopSize >= 500) {
            $score += 15;
        } else {
            $score += 8;
        }

        if (! empty($attributes['message'])) {
            $score += 10;
        }

        return min($score, 100);
    }
}
