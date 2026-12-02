<?php

declare(strict_types=1);

namespace App\Models;

use App\Services\CompetitionSyncService;
use App\Support\CompetitionGreenSkillRecommender;
use App\Support\CompetitionStatRecoveryRecommender;
use Database\Seeders\CompetitionEventSeeder;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompetitionEvent extends Model
{
    use HasFactory;

    /**
     * The "booted" method of the model.
     * Overlays canonical official Cygames schedule updates from CompetitionEventSeeder::OFFICIAL_EVENTS
     * when records in the persistent database are missing newly announced race parameters.
     */
    protected static function booted(): void
    {
        static::retrieved(function (self $event) {
            $canonical = CompetitionEventSeeder::OFFICIAL_EVENTS[$event->event_key] ?? null;
            if ($canonical) {
                $newVenue = $canonical['venue'] !== null && $event->venue === null;
                $newExactDate = $canonical['period'] === 'exact' && $event->start_date === null;

                // Overlay newly announced race parameters where persistent DB currently holds NULL
                foreach ($canonical as $attr => $val) {
                    if ($val !== null && $event->getAttribute($attr) === null) {
                        $event->setAttribute($attr, $val);
                    }
                }

                if ($newExactDate) {
                    $event->setAttribute('period', $canonical['period']);
                    $event->setAttribute('date_label', $canonical['date_label']);
                }

                if ($newExactDate || $newVenue) {
                    $event->setAttribute('source_url', $canonical['source_url']);
                }

                $event->applyLiveSchedule();
                $event->syncOriginal();
            }
        });
    }

    private function applyLiveSchedule(): void
    {
        $liveEvent = CompetitionSyncService::getLiveSyncData()['events'][$this->event_key] ?? null;
        if (! is_array($liveEvent)) {
            return;
        }

        if ($this->start_date !== null && ! isset($liveEvent['start_date'])) {
            unset($liveEvent['period'], $liveEvent['date_label'], $liveEvent['source_name'], $liveEvent['source_url']);
        }

        foreach ($liveEvent as $attribute => $value) {
            if ($value !== null) {
                $this->setAttribute($attribute, $value);
            }
        }
    }

    public static function fromOfficialSchedule(string $eventKey): ?self
    {
        $canonical = CompetitionEventSeeder::OFFICIAL_EVENTS[$eventKey] ?? null;
        if ($canonical === null) {
            return null;
        }

        $event = new self($canonical);
        $event->setKeyType('string');
        $event->setAttribute('id', $eventKey);
        $event->applyLiveSchedule();

        return $event;
    }

    /** @return Collection<int, self> */
    public static function schedule(): Collection
    {
        $events = self::query()->get()->keyBy('event_key');
        foreach (array_diff_key(CompetitionEventSeeder::OFFICIAL_EVENTS, $events->all()) as $eventKey => $canonical) {
            $events->put($eventKey, self::fromOfficialSchedule($eventKey));
        }

        $periodOrder = ['exact' => 1, 'early' => 2, 'mid' => 3, 'late' => 4];

        return $events->sortBy(static fn (self $event): array => [
            $event->year,
            $event->month,
            $periodOrder[$event->period] ?? 5,
            $event->start_date?->toDateString() ?? '9999-12-31',
            $event->id,
        ])->values();
    }

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'competition_events';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'event_key',
        'event_type',
        'event_name',
        'year',
        'month',
        'period',
        'date_label',
        'start_date',
        'venue',
        'surface',
        'distance',
        'distance_category',
        'direction',
        'season',
        'time_of_day',
        'weather',
        'track_condition',
        'special_rule',
        'source_name',
        'source_url',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'year' => 'integer',
        'month' => 'integer',
        'distance' => 'integer',
        'start_date' => 'date:Y-m-d',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'is_fully_confirmed',
        'recommended_green_skills',
        'recommended_build_guide',
    ];

    /**
     * Check if race parameters are fully confirmed by Cygames.
     */
    public function getIsFullyConfirmedAttribute(): bool
    {
        return CompetitionGreenSkillRecommender::isFullyConfirmed($this);
    }

    /**
     * Get recommended green skills matching confirmed race conditions.
     *
     * @return array<string, mixed>
     */
    public function getRecommendedGreenSkillsAttribute(): array
    {
        return CompetitionGreenSkillRecommender::getRecommendations($this);
    }

    /**
     * Get recommended build guide (stats and recovery) for competition event.
     *
     * @return array<string, mixed>
     */
    public function getRecommendedBuildGuideAttribute(): array
    {
        return CompetitionStatRecoveryRecommender::getRecommendations($this);
    }

    /**
     * Scope a query to order events chronologically according to:
     * 1. Year ASC
     * 2. Month ASC
     * 3. Period (exact < early < mid < late)
     * 4. start_date ASC (nulls last)
     * 5. ID ASC
     *
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeChronological(Builder $query): Builder
    {
        return $query
            ->orderBy('year', 'asc')
            ->orderBy('month', 'asc')
            ->orderByRaw("CASE period WHEN 'exact' THEN 1 WHEN 'early' THEN 2 WHEN 'mid' THEN 3 WHEN 'late' THEN 4 ELSE 5 END")
            ->orderByRaw('CASE WHEN start_date IS NULL THEN 1 ELSE 0 END, start_date ASC')
            ->orderBy('id', 'asc');
    }
}
