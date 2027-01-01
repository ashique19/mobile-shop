@php
    $today = $snapshot['today'];
    $todayItems = $snapshot['today_items'] ?? ['items' => [], 'totals' => ['pieces' => 0, 'revenue' => 0, 'cost' => 0, 'profit' => 0]];
    $totals = $todayItems['totals'];
    $isAr = app()->getLocale() === 'ar';
@endphp
<div class="admin-dashboard pb-24 lg:pb-8">
    <header class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="app-page-title">{{ __('dashboard.title') }}</h1>
            <p class="app-page-lead">{{ $isAr ? 'ملخص مبيعات اليوم والقطع والأرباح' : "Today's sales, pieces sold, cost & profit summary" }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.reports') }}" class="tap-action-muted min-h-11 items-center gap-2 px-4 text-sm">
                <x-app.icon name="chart" class="h-4 w-4" />
                {{ __('dashboard.open_analytics') }}
            </a>
            @can('invoices.issue')
                <a href="{{ route('admin.invoices') }}" class="tap-action-muted min-h-11 items-center gap-2 px-4 text-sm">
                    <x-app.icon name="clipboard" class="h-4 w-4" />
                    {{ __('dashboard.signing_queue_link') }}
                </a>
            @endcan
        </div>
    </header>

    @if(count($lowStock ?? []) > 0)
        <section class="app-card mb-4 border-amber-200 bg-amber-50/90 p-4">
            <h2 class="text-sm font-semibold text-amber-950">{{ __('inventory.dashboard_low_stock') }}</h2>
            <ul class="mt-2 space-y-1 text-sm">
                @foreach($lowStock as $ing)
                    <li class="flex justify-between gap-2">
                        <span>{{ $ing->displayName() }}</span>
                        <span class="tabular-nums font-medium">{{ number_format((float) $ing->quantity_on_hand, 2) }} {{ $ing->unit }}</span>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    {{-- Top Today KPIs: Pieces Sold, Revenue, Cost, Profit --}}
    <div class="app-kpi-grid">
        <x-app.stat-card
            :label="$isAr ? 'القطع المباعة اليوم' : 'Pieces Sold Today'"
            :value="rtrim(rtrim(number_format($totals['pieces'], 2), '0'), '.')"
            icon="clipboard"
        />
        <x-app.stat-card
            :label="$isAr ? 'إيرادات اليوم' : 'Today Revenue'"
            :value="number_format($totals['revenue'], 2).' '.__('dashboard.sar')"
            icon="chart"
        />
        <x-app.stat-card
            :label="$isAr ? 'التكلفة اليوم' : 'Today Cost'"
            :value="number_format($totals['cost'], 2).' '.__('dashboard.sar')"
            icon="clock"
        />
        <x-app.stat-card
            :label="$isAr ? 'ربح اليوم' : 'Today Profit'"
            :value="number_format($totals['profit'], 2).' '.__('dashboard.sar')"
            icon="shield"
        />
    </div>

    {{-- Items Sold Today + End-of-Day Summary --}}
    <section class="app-card mt-4 p-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-sm font-semibold">{{ $isAr ? 'الأصناف المباعة اليوم' : 'Items Sold Today' }}</h2>
                <p class="text-xs text-[var(--app-muted)]">
                    {{ $isAr ? 'الطلبات المدفوعة: '.$today['order_count'] : 'Paid orders: '.$today['order_count'] }}
                </p>
            </div>
            <span class="rounded-full bg-blue-500/10 px-2.5 py-1 text-xs font-semibold text-blue-700 dark:text-sky-300">
                {{ now()->format('d M Y') }}
            </span>
        </div>

        @if ($todayItems['items'] === [])
            <p class="mt-4 text-sm text-[var(--app-muted)]">{{ $isAr ? 'لا توجد مبيعات اليوم حتى الآن.' : 'No items sold today yet.' }}</p>
        @else
            <div class="mt-3 overflow-x-auto">
                <table class="w-full text-start text-sm">
                    <thead>
                        <tr class="border-b text-xs uppercase text-[var(--app-muted)]" style="border-color: var(--app-border)">
                            <th class="py-2 pe-3 text-start font-semibold">{{ $isAr ? 'الصنف' : 'Item' }}</th>
                            <th class="px-2 py-2 text-end font-semibold">{{ $isAr ? 'القطع' : 'Pieces' }}</th>
                            <th class="px-2 py-2 text-end font-semibold">{{ $isAr ? 'الإيراد' : 'Revenue' }}</th>
                            <th class="px-2 py-2 text-end font-semibold">{{ $isAr ? 'التكلفة' : 'Cost' }}</th>
                            <th class="py-2 ps-2 text-end font-semibold">{{ $isAr ? 'الربح' : 'Profit' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y" style="border-color: var(--app-border)">
                        @foreach ($todayItems['items'] as $row)
                            <tr>
                                <td class="py-2.5 pe-3 font-medium">
                                    {{ $isAr && $row['name_ar'] ? $row['name_ar'] : $row['name'] }}
                                </td>
                                <td class="px-2 py-2.5 text-end tabular-nums">
                                    {{ rtrim(rtrim(number_format($row['pieces'], 2), '0'), '.') }}
                                </td>
                                <td class="px-2 py-2.5 text-end tabular-nums">
                                    {{ number_format($row['revenue'], 2) }}
                                </td>
                                <td class="px-2 py-2.5 text-end tabular-nums text-[var(--app-muted)]">
                                    {{ number_format($row['cost'], 2) }}
                                </td>
                                <td class="py-2.5 ps-2 text-end font-semibold tabular-nums {{ $row['profit'] >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                    {{ number_format($row['profit'], 2) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="border-t-2 font-bold" style="border-color: var(--app-border)">
                            <td class="py-3 pe-3">{{ $isAr ? 'ملخص نهاية اليوم' : 'End-of-Day Summary' }}</td>
                            <td class="px-2 py-3 text-end tabular-nums">
                                {{ rtrim(rtrim(number_format($totals['pieces'], 2), '0'), '.') }}
                            </td>
                            <td class="px-2 py-3 text-end tabular-nums">
                                {{ number_format($totals['revenue'], 2) }}
                            </td>
                            <td class="px-2 py-3 text-end tabular-nums">
                                {{ number_format($totals['cost'], 2) }}
                            </td>
                            <td class="py-3 ps-2 text-end tabular-nums {{ $totals['profit'] >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                {{ number_format($totals['profit'], 2) }} {{ __('dashboard.sar') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @endif
    </section>

    <section class="app-card mt-4 p-4">
        <div class="flex items-center justify-between gap-2">
            <h2 class="text-sm font-semibold">{{ __('dashboard.recent_sales') }}</h2>
            <span class="text-xs text-[var(--app-muted)]">{{ __('dashboard.last_7_days') }}</span>
        </div>
        @if ($series === [])
            <p class="mt-4 text-sm text-[var(--app-muted)]">{{ __('dashboard.no_sales_yet') }}</p>
        @else
            <div class="mt-4 flex items-end justify-between gap-1 sm:gap-2" role="img" aria-label="{{ __('dashboard.recent_sales') }}">
                @foreach ($series as $row)
                    @php
                        $barHeight = (int) round(((float) $row['total'] / $maxTotal) * 96);
                        $barHeight = max(4, $barHeight);
                    @endphp
                    <div class="flex min-w-0 flex-1 flex-col items-center gap-1">
                        <span class="text-[0.65rem] font-medium tabular-nums text-[var(--app-muted)]" title="{{ number_format($row['total'], 2) }}">
                            {{ $row['orders'] > 0 ? number_format($row['total'], 0) : '—' }}
                        </span>
                        <div
                            class="w-full max-w-12 rounded-t-md bg-[var(--cafe-caramel)] transition-[height]"
                            style="height: {{ $barHeight }}px; min-height: 4px; opacity: {{ $row['total'] > 0 ? 1 : 0.25 }}"
                        ></div>
                        <span class="truncate text-[0.6rem] font-semibold text-[var(--app-muted)]">{{ $row['label'] }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    <div class="mt-4 grid gap-4 lg:grid-cols-2">
        <section class="app-card p-4">
            <h2 class="text-sm font-semibold">{{ __('dashboard.invoices_by_type') }}</h2>
            <p class="mt-1 text-xs text-[var(--app-muted)]">{{ __('dashboard.invoices_issued_hint') }}</p>
            <ul class="mt-4 space-y-3">
                @foreach ($snapshot['invoices_by_type'] as $row)
                    @php
                        $barPct = $invoiceMax > 0 ? round(($row['count'] / $invoiceMax) * 100) : 0;
                    @endphp
                    <li>
                        <div class="flex items-center justify-between gap-2 text-sm">
                            <span>{{ __($row['label_key']) }}</span>
                            <span class="font-semibold tabular-nums">{{ $row['count'] }}</span>
                        </div>
                        <div class="mt-1 h-2 w-full overflow-hidden rounded-full bg-[var(--app-border)]">
                            <div
                                class="h-full rounded-full bg-[var(--cafe-accent)]"
                                style="width: {{ $barPct }}%"
                            ></div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>

        <section class="app-card p-4">
            <h2 class="text-sm font-semibold">{{ __('dashboard.signing_queue') }}</h2>
            <p class="mt-1 text-xs text-[var(--app-muted)]">{{ __('dashboard.signing_queue_hint') }}</p>
            @if ($signingQueue['total'] === 0)
                <p class="mt-4 text-sm text-[var(--app-muted)]">{{ __('dashboard.no_submissions') }}</p>
            @else
                <ul class="mt-4 space-y-3">
                    @foreach ([
                        'pending' => __('dashboard.signing_pending'),
                        'reported' => __('dashboard.signing_reported'),
                        'failed' => __('dashboard.signing_failed'),
                    ] as $key => $label)
                        @php
                            $count = $signingQueue[$key];
                            $barPct = round(($count / $signingMax) * 100);
                        @endphp
                        <li>
                            <div class="flex items-center justify-between gap-2 text-sm">
                                <span>{{ $label }}</span>
                                <span class="font-semibold tabular-nums">{{ $count }}</span>
                            </div>
                            <div class="mt-1 h-2 w-full overflow-hidden rounded-full bg-[var(--app-border)]">
                                <div
                                    @class([
                                        'h-full rounded-full',
                                        'bg-amber-500/80' => $key === 'pending',
                                        'bg-emerald-600/80' => $key === 'reported',
                                        'bg-red-600/70' => $key === 'failed',
                                    ])
                                    style="width: {{ $barPct }}%"
                                ></div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
</div>
