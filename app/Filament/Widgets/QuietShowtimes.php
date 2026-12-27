<?php

namespace App\Filament\Widgets;

use App\Services\Agent\DiscountTiers;
use App\Services\Agent\OccupancyReport;
use App\Services\Agent\OccupancyService;
use App\Services\Agent\PeriodResolver;
use App\Services\Agent\ShowtimeOccupancy;
use Filament\Widgets\Widget;
use Throwable;

/** Jadwal sepi 7 hari ke depan, dihitung server tanpa AI dengan ukuran yang sama seperti Asisten. */
class QuietShowtimes extends Widget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected string $view = 'filament.widgets.quiet-showtimes';

    /** @return array<string, mixed> */
    protected function getViewData(): array
    {
        $report = $this->report();

        if ($report === null) {
            return ['shows' => null];
        }

        $shows = $report->needsPromo();
        $empty = fn (ShowtimeOccupancy $show) => max(0, $show->capacity - $show->sold);

        return [
            'shows' => $shows->count(),
            'emptySeats' => $shows->sum($empty),
            'value' => $shows->sum(fn (ShowtimeOccupancy $show) => $empty($show) * $show->price),
            'handled' => $report->alreadyTargeted()->count(),
        ];
    }

    /** Null bila tidak bisa dihitung, supaya kartu lain di dasbor tetap tampil. */
    private function report(): ?OccupancyReport
    {
        try {
            return app(OccupancyService::class)->report((new PeriodResolver)->resolve(PeriodResolver::NEXT_7_DAYS), DiscountTiers::MAX_DISCOUNT_PERCENT);
        } catch (Throwable $e) {
            report($e);

            return null;
        }
    }
}
