<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use Filament\Widgets\ChartWidget;
use Carbon\Carbon;

class RevenueChart extends ChartWidget
{
    protected ?string $heading = 'Tren Pendapatan';
    protected static ?int $sort = 3; // Taruh di bawah Stats Overview

    protected int | string | array $columnSpan = 'full';

    public function getHeading(): string
    {
        return match ($this->filter) {
            'today' => 'Tren Pendapatan (7 Hari Terakhir)',
            'month' => 'Tren Pendapatan Bulanan (Tahun Ini)',
            'year' => 'Tren Pendapatan Tahunan (5 Tahun Terakhir)',
            default => 'Tren Pendapatan',
        };
    }

    protected function getFilters(): ?array
    {
        return [
            'today' => 'Hari Ini (7 Hari Terakhir)',
            'month' => 'Bulan Ini (Tahun Ini)',
            'year' => 'Tahun Ini (5 Tahun Terakhir)',
        ];
    }

    public function getDefaultFilter(): ?string
    {
        return 'today';
    }

    protected function getData(): array
    {
        $activeFilter = $this->filter;
        $data = [];
        $labels = [];

        if ($activeFilter === 'today' || $activeFilter === null) {
            // 7 hari terakhir
            for ($i = 6; $i >= 0; $i--) {
                $date = Carbon::today()->subDays($i);
                $labels[] = $date->format('d M');

                $dailyRevenue = (float) Booking::paid()->whereDate('created_at', $date)->sum('total_amount');
                $data[] = $dailyRevenue;
            }
        } elseif ($activeFilter === 'month') {
            // Setiap bulan di tahun ini
            $startOfYear = Carbon::now()->startOfYear();
            for ($i = 0; $i < 12; $i++) {
                $monthDate = (clone $startOfYear)->addMonths($i);
                $labels[] = $monthDate->format('M Y');

                $monthlyRevenue = (float) Booking::paid()->whereBetween('created_at', [
                    $monthDate->copy()->startOfMonth(),
                    $monthDate->copy()->endOfMonth()
                ])->sum('total_amount');
                $data[] = $monthlyRevenue;
            }
        } elseif ($activeFilter === 'year') {
            // 5 tahun terakhir, termasuk tahun ini
            for ($i = 4; $i >= 0; $i--) {
                $yearDate = Carbon::now()->subYears($i);
                $labels[] = $yearDate->format('Y');

                $yearlyRevenue = (float) Booking::paid()->whereBetween('created_at', [
                    $yearDate->copy()->startOfYear(),
                    $yearDate->copy()->endOfYear()
                ])->sum('total_amount');
                $data[] = $yearlyRevenue;
            }
        }

        return [
            'datasets' => [
                [
                    'label' => 'Pendapatan (Rp)',
                    'data' => $data,
                    'fill' => 'start',
                    'borderColor' => 'rgb(255, 99, 132)',
                    'backgroundColor' => 'rgba(255, 99, 132, 0.2)',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
