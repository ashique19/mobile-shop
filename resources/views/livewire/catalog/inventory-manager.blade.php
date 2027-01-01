@php
    $isAr = app()->getLocale() === 'ar';
@endphp
<div class="pb-24 lg:pb-8">
    <header class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="app-page-title">{{ $isAr ? 'المخزون والكميات' : 'Inventory & Stock' }}</h1>
            <p class="app-page-lead">
                {{ $isAr ? 'تتبع كميات الإكسسوارات (كفرات، شواحن، سماعات) وأرقام IMEI للأجهزة.' : 'Track accessory quantities (covers, chargers, earbuds) and serialized device IMEI counts.' }}
            </p>
        </div>
        <a href="{{ localized_route('admin.catalog') }}" class="tap-action-muted inline-flex items-center gap-1.5 text-xs font-semibold">
            {{ $isAr ? 'إدارة المنتجات و IMEI' : 'Manage Products & IMEIs' }} →
        </a>
    </header>

    <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-center">
        <input
            type="search"
            wire:model.live.debounce.250ms="search"
            class="field-touch flex-1 text-sm"
            placeholder="{{ $isAr ? 'ابحث باسم المنتج أو الباركود / SKU...' : 'Search by product name or barcode / SKU...' }}"
        >
        <div class="flex flex-wrap gap-1.5">
            @foreach ([
                'all' => $isAr ? 'الكل' : 'All',
                'bulk' => $isAr ? 'إكسسوارات (بالكمية)' : 'Accessories (Qty)',
                'serialized' => $isAr ? 'أجهزة (IMEI)' : 'Devices (IMEI)',
                'low' => $isAr ? 'مخزون منخفض' : 'Low Stock',
            ] as $key => $label)
                <button
                    type="button"
                    wire:click="$set('filter', '{{ $key }}')"
                    @class(['app-chip text-xs', 'app-chip--active' => $filter === $key])
                >{{ $label }}</button>
            @endforeach
        </div>
    </div>

    <div class="space-y-2.5">
        @forelse($products as $product)
            @php
                $isSerialized = (bool) $product->is_serialized;
                $qty = $isSerialized ? ($serialCounts[$product->id] ?? 0) : (int) $product->stock_qty;
                $threshold = (int) ($product->low_stock_threshold ?? 5);
                $isLow = $qty <= $threshold;
            @endphp
            <div class="app-card flex flex-wrap items-center justify-between gap-3 p-3.5" wire:key="inv-prod-{{ $product->id }}">
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <p class="truncate text-sm font-semibold">{{ $product->displayName() }}</p>
                        @if($product->sku)
                            <span class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-slate-800 dark:text-slate-300">{{ $product->sku }}</span>
                        @endif
                        @if($isSerialized)
                            <span class="rounded-full bg-blue-500/10 px-2 py-0.5 text-[11px] font-bold text-blue-700 dark:text-sky-300">IMEI</span>
                        @endif
                    </div>
                    @if($product->category)
                        <p class="mt-0.5 text-xs text-[var(--app-muted)]">
                            {{ $isAr && $product->category->name_ar ? $product->category->name_ar : $product->category->name_en }}
                        </p>
                    @endif
                </div>

                <div class="flex items-center gap-2">
                    <span @class([
                        'rounded-full px-3 py-1 text-xs font-bold tabular-nums',
                        'bg-rose-500/15 text-rose-700 dark:text-rose-300' => $qty === 0,
                        'bg-amber-500/15 text-amber-800 dark:text-amber-300' => $qty > 0 && $isLow,
                        'bg-emerald-500/15 text-emerald-700 dark:text-emerald-300' => ! $isLow,
                    ])>
                        {{ $isAr ? 'المتوفر: ' : 'In stock: ' }}{{ $qty }}
                    </span>

                    @if($canWrite)
                        @if($isSerialized)
                            <a href="{{ localized_route('admin.catalog') }}" class="tap-action-muted h-9 rounded-lg px-3 inline-flex items-center text-xs font-semibold text-blue-700 dark:text-sky-300">
                                {{ $isAr ? 'إضافة IMEI' : 'Scan IMEIs' }}
                            </a>
                        @else
                            <button type="button" wire:click="quickAdjust({{ $product->id }}, -1)" class="tap-action-muted h-9 w-9 rounded-lg p-0 text-sm font-bold" title="-1">−</button>
                            <button type="button" wire:click="quickAdjust({{ $product->id }}, 1)" class="tap-action-muted h-9 w-9 rounded-lg p-0 text-sm font-bold" title="+1">+</button>
                            <button type="button" wire:click="openAdjust({{ $product->id }})" class="tap-action-primary h-9 rounded-lg px-3 text-xs font-semibold">
                                {{ $isAr ? 'تعديل الكمية' : 'Add / Set Qty' }}
                            </button>
                        @endif
                    @endif
                </div>
            </div>
        @empty
            <div class="app-empty p-6 text-center">
                <p class="text-sm text-[var(--app-muted)]">{{ $isAr ? 'لا توجد منتجات مطابقة.' : 'No matching products found.' }}</p>
            </div>
        @endforelse
    </div>

    @if($adjustProduct && $canWrite)
        <div class="app-sheet-backdrop fixed inset-0 z-[65] bg-black/50" wire:click="$set('adjustProductId', null)"></div>
        <div class="app-sheet fixed inset-x-0 bottom-0 z-[70] max-h-[85dvh] overflow-y-auto rounded-t-2xl p-4 sm:inset-auto sm:start-1/2 sm:top-1/2 sm:w-full sm:max-w-md sm:-translate-x-1/2 sm:-translate-y-1/2 sm:rounded-2xl" role="dialog">
            <div class="flex items-center justify-between border-b pb-3" style="border-color: var(--app-border)">
                <div class="min-w-0">
                    <h2 class="truncate text-base font-bold">{{ $adjustProduct->displayName() }}</h2>
                    <p class="text-xs text-[var(--app-muted)]">{{ $isAr ? 'الكمية الحالية: ' : 'Current stock: ' }}{{ (int) $adjustProduct->stock_qty }}</p>
                </div>
                <button type="button" class="tap-action-muted flex h-8 w-8 items-center justify-center rounded-full p-0 text-sm font-bold" wire:click="$set('adjustProductId', null)">✕</button>
            </div>

            <form wire:submit="applyAddStock" class="mt-4 space-y-2">
                <label class="block text-xs font-semibold text-[var(--app-muted)]">
                    {{ $isAr ? 'إضافة شحنة جديدة (+كمية)' : 'Receive New Shipment (+Qty)' }}
                </label>
                <div class="flex gap-2">
                    <input type="number" min="1" step="1" wire:model="adjustDelta" class="field-touch flex-1 text-sm" placeholder="e.g. 50" autofocus>
                    <button type="submit" class="tap-action-primary px-4 text-sm font-semibold">
                        {{ $isAr ? 'إضافة' : 'Add Stock' }}
                    </button>
                </div>
            </form>

            <form wire:submit="applySetExact" class="mt-4 border-t pt-4 space-y-2" style="border-color: var(--app-border)">
                <label class="block text-xs font-semibold text-[var(--app-muted)]">
                    {{ $isAr ? 'أو تعيين الكمية الفعلية (جرد)' : 'Or Set Exact Stock Count' }}
                </label>
                <div class="flex gap-2">
                    <input type="number" min="0" step="1" wire:model="adjustExact" class="field-touch flex-1 text-sm">
                    <button type="submit" class="tap-action-muted px-4 text-sm font-semibold">
                        {{ $isAr ? 'حفظ' : 'Set Qty' }}
                    </button>
                </div>
            </form>
        </div>
    @endif
</div>
