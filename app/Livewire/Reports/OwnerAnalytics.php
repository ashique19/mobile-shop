<?php

namespace App\Livewire\Reports;

use App\Enums\PosOrderStatus;
use App\Livewire\Concerns\ResolvesBusinessContext;
use App\Models\Branch;
use App\Models\PosOrder;
use App\Models\Product;
use App\Models\ProductSerial;
use App\Services\Pos\DailyItemProfitReportService;
use App\Services\Pos\PosAnalyticsService;
use App\Support\AppShellNav;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.pos')]
class OwnerAnalytics extends Component
{
    use ResolvesBusinessContext;

    #[Url(as: 'branch')]
    public ?int $branchId = null;

    #[Url(as: 'from')]
    public string $dateFrom = '';

    #[Url(as: 'to')]
    public string $dateTo = '';

    #[Url]
    public string $granularity = 'day';

    #[Url]
    public string $preset = 'today';

    public function mount(): void
    {
        $this->resolveBusiness();

        if ($this->dateFrom === '' || $this->dateTo === '') {
            $this->applyPreset($this->preset);
        }
    }

    public function updatedPreset(string $value): void
    {
        $this->applyPreset($value);
    }

    public function updatedDateFrom(): void
    {
        $this->preset = 'custom';
    }

    public function updatedDateTo(): void
    {
        $this->preset = 'custom';
    }

    public function applyPreset(string $preset): void
    {
        $this->preset = $preset;

        if ($preset === 'custom') {
            return;
        }

        $tz = config('app.timezone');
        $now = Carbon::now($tz);

        [$from, $to] = match ($preset) {
            'today' => [$now->copy()->startOfDay(), $now->copy()->endOfDay()],
            'yesterday' => [$now->copy()->subDay()->startOfDay(), $now->copy()->subDay()->endOfDay()],
            '7d' => [$now->copy()->subDays(6)->startOfDay(), $now->copy()->endOfDay()],
            '30d' => [$now->copy()->subDays(29)->startOfDay(), $now->copy()->endOfDay()],
            '90d' => [$now->copy()->subDays(89)->startOfDay(), $now->copy()->endOfDay()],
            'month' => [$now->copy()->startOfMonth(), $now->copy()->endOfDay()],
            'last_month' => [$now->copy()->subMonthNoOverflow()->startOfMonth(), $now->copy()->subMonthNoOverflow()->endOfMonth()],
            default => [$now->copy()->startOfDay(), $now->copy()->endOfDay()],
        };

        $this->dateFrom = $from->toDateString();
        $this->dateTo = $to->toDateString();
    }

    /**
     * @return array<string, mixed>
     */
    private function buildReport(PosAnalyticsService $analytics): array
    {
        $tz = config('app.timezone');
        $from = Carbon::parse($this->dateFrom, $tz)->startOfDay();
        $to = Carbon::parse($this->dateTo, $tz)->endOfDay();
        $branch = $this->resolveBranch();

        $granularity = in_array($this->granularity, ['day', 'week', 'month'], true)
            ? $this->granularity
            : 'day';

        return $analytics->report($this->tenant, $branch, $from, $to, $granularity);
    }

    private function resolveBranch(): ?Branch
    {
        if ($this->branchId === null) {
            return null;
        }

        return Branch::query()
            ->withoutGlobalScopes()
            ->whereKey($this->branchId)
            ->first();
    }

    public function render(PosAnalyticsService $analytics, DailyItemProfitReportService $dailyItemReport): View
    {
        $tz = config('app.timezone');
        $from = Carbon::parse($this->dateFrom, $tz)->startOfDay();
        $to = Carbon::parse($this->dateTo, $tz)->endOfDay();

        $report = $this->buildReport($analytics);
        $dailyBreakdown = $dailyItemReport->build($this->resolveBranch(), $from, $to);
        $itemsSummary = $this->buildItemsSummary($from, $to);
        $branches = AppShellNav::branchesForSwitcher($this->tenant);

        $colors = $this->tenant->themeColors();

        return view('livewire.reports.owner-analytics', [
            'report' => $report,
            'dailyBreakdown' => $dailyBreakdown,
            'itemsSummary' => $itemsSummary,
            'branches' => $branches,
            'chartTheme' => [
                'primary' => $colors['caramel'] ?? '#2563EB',
                'accent' => $colors['accent'] ?? '#0EA5E9',
                'espresso' => $colors['espresso'] ?? '#0F172A',
                'latte' => $colors['latte'] ?? '#E2E8F0',
                'mocha' => $colors['mocha'] ?? '#334155',
            ],
            'isRtl' => config('locales.supported.'.app()->getLocale().'.dir', 'ltr') === 'rtl',
        ]);
    }

    /**
     * @return array{
     *     items: list<array{name: string, name_ar: ?string, qty: float, revenue: float, cost: float, profit: float}>,
     *     totals: array{qty: float, revenue: float, cost: float, profit: float}
     * }
     */
    private function buildItemsSummary(Carbon $from, Carbon $to): array
    {
        $orders = PosOrder::query()
            ->withoutGlobalScopes()
            ->where('status', PosOrderStatus::Paid)
            ->whereBetween('paid_at', [$from->copy()->utc(), $to->copy()->utc()])
            ->get(['id', 'line_items']);

        $productIds = [];
        $serialIds = [];
        foreach ($orders as $order) {
            foreach ($order->line_items ?? [] as $line) {
                if (! empty($line['product_id'])) {
                    $productIds[] = (int) $line['product_id'];
                }
                if (! empty($line['product_serial_id'])) {
                    $serialIds[] = (int) $line['product_serial_id'];
                }
            }
        }

        $productCosts = $productIds !== []
            ? Product::query()
                ->whereIn('id', array_unique($productIds))
                ->pluck('cost_per_unit', 'id')
                ->map(static fn ($v): float => (float) $v)
                ->all()
            : [];

        $serialCosts = ($serialIds !== [] && Schema::hasTable('product_serials'))
            ? ProductSerial::query()
                ->whereIn('id', array_unique($serialIds))
                ->whereNotNull('cost_price')
                ->pluck('cost_price', 'id')
                ->map(static fn ($v): float => (float) $v)
                ->all()
            : [];

        $grouped = [];
        $totalQty = 0.0;
        $totalRevenue = 0.0;
        $totalCost = 0.0;

        foreach ($orders as $order) {
            foreach ($order->line_items ?? [] as $line) {
                $qty = max(0.0, (float) ($line['quantity'] ?? 1));
                $unitPrice = (float) ($line['unit_price_ex_vat'] ?? 0);
                $discount = (float) ($line['discount_ex_vat'] ?? 0);
                $revenue = max(0.0, ($unitPrice * $qty) - $discount);

                $productId = isset($line['product_id']) ? (int) $line['product_id'] : 0;
                $serialId = isset($line['product_serial_id']) ? (int) $line['product_serial_id'] : 0;

                $unitCost = $serialId > 0 && isset($serialCosts[$serialId])
                    ? $serialCosts[$serialId]
                    : ($productCosts[$productId] ?? 0.0);
                $cost = $unitCost * $qty;
                $profit = $revenue - $cost;

                $name = trim((string) ($line['name'] ?? 'Item'));
                $nameAr = filled($line['name_ar'] ?? null) ? trim((string) $line['name_ar']) : null;
                $key = $productId > 0 ? 'p:'.$productId : 'n:'.mb_strtolower($name);

                if (! isset($grouped[$key])) {
                    $grouped[$key] = [
                        'name' => $name,
                        'name_ar' => $nameAr,
                        'qty' => 0.0,
                        'revenue' => 0.0,
                        'cost' => 0.0,
                        'profit' => 0.0,
                    ];
                }

                $grouped[$key]['qty'] += $qty;
                $grouped[$key]['revenue'] += $revenue;
                $grouped[$key]['cost'] += $cost;
                $grouped[$key]['profit'] += $profit;

                $totalQty += $qty;
                $totalRevenue += $revenue;
                $totalCost += $cost;
            }
        }

        $items = array_values($grouped);
        usort($items, static fn (array $a, array $b): int => $b['revenue'] <=> $a['revenue']);

        return [
            'items' => $items,
            'totals' => [
                'qty' => round($totalQty, 2),
                'revenue' => round($totalRevenue, 2),
                'cost' => round($totalCost, 2),
                'profit' => round($totalRevenue - $totalCost, 2),
            ],
        ];
    }
}
