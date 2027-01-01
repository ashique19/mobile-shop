<?php

namespace App\Services\Business;

use App\Enums\InvoiceDocumentType;
use App\Enums\InvoiceStatus;
use App\Enums\PosOrderStatus;
use App\Models\BusinessSetting;
use App\Models\Invoice;
use App\Models\PosOrder;
use App\Models\Product;
use App\Models\ProductSerial;
use App\Services\Pos\PosAnalyticsService;
use Illuminate\Support\Carbon;

class BusinessDashboardService
{
    public function __construct(
        private PosAnalyticsService $analytics,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function snapshot(BusinessSetting $tenant): array
    {
        $tz = config('app.timezone');
        $todayEnd = Carbon::now($tz)->endOfDay();
        $todayStart = Carbon::now($tz)->startOfDay();
        $weekStart = Carbon::now($tz)->subDays(6)->startOfDay();

        $today = $this->analytics->report($tenant, null, $todayStart, $todayEnd, 'day');
        $recent = $this->analytics->report($tenant, null, $weekStart, $todayEnd, 'day');

        return [
            'today' => $today['summary'],
            'today_items' => $this->todayItemsBreakdown($todayStart, $todayEnd),
            'recent_sales_series' => $recent['sales_series'],
            'invoices_by_type' => $this->invoiceCountsByType($tenant),
            'signing_queue' => $this->signingQueueCounts($tenant),
        ];
    }

    /**
     * @return array{
     *     items: list<array{name: string, name_ar: ?string, pieces: float, revenue: float, cost: float, profit: float}>,
     *     totals: array{pieces: float, revenue: float, cost: float, profit: float}
     * }
     */
    private function todayItemsBreakdown(Carbon $start, Carbon $end): array
    {
        $orders = PosOrder::query()
            ->withoutGlobalScopes()
            ->where('status', PosOrderStatus::Paid)
            ->whereBetween('paid_at', [$start->copy()->utc(), $end->copy()->utc()])
            ->get(['id', 'line_items', 'vat_enabled']);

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

        $serialCosts = $serialIds !== []
            ? ProductSerial::query()
                ->whereIn('id', array_unique($serialIds))
                ->whereNotNull('cost_price')
                ->pluck('cost_price', 'id')
                ->map(static fn ($v): float => (float) $v)
                ->all()
            : [];

        $grouped = [];
        $totalPieces = 0.0;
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
                        'pieces' => 0.0,
                        'revenue' => 0.0,
                        'cost' => 0.0,
                        'profit' => 0.0,
                    ];
                }

                $grouped[$key]['pieces'] += $qty;
                $grouped[$key]['revenue'] += $revenue;
                $grouped[$key]['cost'] += $cost;
                $grouped[$key]['profit'] += $profit;

                $totalPieces += $qty;
                $totalRevenue += $revenue;
                $totalCost += $cost;
            }
        }

        $items = array_values($grouped);
        usort($items, static fn (array $a, array $b): int => $b['revenue'] <=> $a['revenue']);

        return [
            'items' => $items,
            'totals' => [
                'pieces' => round($totalPieces, 2),
                'revenue' => round($totalRevenue, 2),
                'cost' => round($totalCost, 2),
                'profit' => round($totalRevenue - $totalCost, 2),
            ],
        ];
    }

    /**
     * @return list<array{type: string, label_key: string, count: int}>
     */
    private function invoiceCountsByType(BusinessSetting $tenant): array
    {
        $rows = Invoice::query()
            ->withoutGlobalScopes()
            ->where('status', InvoiceStatus::Issued)
            ->selectRaw('document_type, COUNT(*) as aggregate')
            ->groupBy('document_type')
            ->pluck('aggregate', 'document_type');

        $types = [
            InvoiceDocumentType::Simplified,
            InvoiceDocumentType::Standard,
            InvoiceDocumentType::CreditNote,
            InvoiceDocumentType::DebitNote,
        ];

        $out = [];
        foreach ($types as $type) {
            $key = $type->value;
            $out[] = [
                'type' => $key,
                'label_key' => 'dashboard.invoice_type.'.$key,
                'count' => (int) ($rows[$key] ?? 0),
            ];
        }

        return $out;
    }

    /**
     * @return array{pending: int, reported: int, failed: int, total: int}
     */
    private function signingQueueCounts(BusinessSetting $tenant): array
    {
        return [
            'pending' => 0,
            'reported' => 0,
            'failed' => 0,
            'total' => 0,
        ];
    }
}
