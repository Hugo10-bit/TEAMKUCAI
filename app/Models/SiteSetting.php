<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function getValue(string $key, ?string $default = null): ?string
    {
        $row = static::query()->where('key', $key)->first();

        return $row ? $row->value : $default;
    }

    public static function setValue(string $key, ?string $value): void
    {
        static::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }

    /**
     * @return array<string, string|null>
     */
    public static function allAsMap(): array
    {
        return static::query()->pluck('value', 'key')->all();
    }

    /**
     * Resolve live players count: either smooth random within [min, max] or manual value.
     *
     * @param  array<string, string|null>|null  $settings
     */
    public static function resolvedPlayersCount(?array $settings = null): int
    {
        $settings ??= static::allAsMap();
        $autoRandom = ($settings['players_auto_random'] ?? '1') === '1';

        if (!$autoRandom) {
            return max(0, (int) ($settings['players_online'] ?? 0));
        }

        $min = max(0, (int) ($settings['players_min'] ?? 10));
        $max = max($min, (int) ($settings['players_max'] ?? 30));

        return (int) Cache::remember('teamkucai_live_players', 12, function () use ($min, $max) {
            $prev = Cache::get('teamkucai_live_players_last');
            if (is_int($prev) && $prev >= $min && $prev <= $max) {
                $delta = random_int(-3, 3);
                $next = max($min, min($max, $prev + $delta));
            } else {
                $next = random_int($min, $max);
            }

            Cache::put('teamkucai_live_players_last', $next, 300);

            return $next;
        });
    }
}
