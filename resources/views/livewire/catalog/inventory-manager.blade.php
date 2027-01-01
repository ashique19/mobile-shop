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
                            <button type="button" wire:click="openSerialsModal({{ $product->id }})" class="tap-action-primary h-9 rounded-lg px-3 inline-flex items-center text-xs font-semibold">
                                {{ $isAr ? 'إضافة IMEI' : 'Scan IMEIs' }}
                            </button>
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

    @if($showSerialsModal && $canWrite && $serialsProduct)
        <div class="app-sheet-backdrop fixed inset-0 z-[65] bg-black/50" wire:click="$set('showSerialsModal', false)"></div>
        <div class="app-sheet fixed inset-x-0 bottom-0 z-[70] max-h-[85dvh] overflow-y-auto rounded-t-2xl p-4 sm:inset-auto sm:start-1/2 sm:top-1/2 sm:max-h-[88dvh] sm:w-full sm:max-w-lg sm:-translate-x-1/2 sm:-translate-y-1/2 sm:rounded-2xl" role="dialog" data-testid="inventory-serials-modal">
            <div class="flex items-center justify-between border-b pb-3" style="border-color: var(--app-border)">
                <div class="min-w-0">
                    <h2 class="truncate text-base font-bold text-[var(--app-text)]">
                        {{ $isAr ? 'أرقام IMEI / السيريال' : 'IMEI / Serial Stock' }}
                    </h2>
                    <p class="truncate text-xs text-[var(--app-muted)]">{{ $serialsProduct->displayName() }}</p>
                </div>
                <button type="button" class="tap-action-muted flex h-8 w-8 items-center justify-center rounded-full p-0 text-sm font-bold" wire:click="$set('showSerialsModal', false)">✕</button>
            </div>

            <form wire:submit="addSerials" class="mt-3 space-y-3" x-data="barcodeScanner({ mode: 'append', wireProp: 'newSerialInput', readerId: 'inventory-imei-reader' })">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <label class="block text-xs font-semibold text-[var(--app-muted)]">
                            {{ $isAr ? 'امسح أو الصق أرقام IMEI (رقم في كل سطر)' : 'Scan or paste IMEI / Serial numbers (one per line)' }}
                        </label>
                        <button
                            type="button"
                            @click="toggle()"
                            class="inline-flex min-h-8 items-center gap-1.5 rounded-lg border border-blue-500/30 bg-blue-500/10 px-2.5 py-1 text-xs font-bold text-blue-700 transition hover:bg-blue-500/20 dark:text-sky-300"
                        >
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                                <circle cx="12" cy="13" r="4"/>
                            </svg>
                            <span x-text="open ? '{{ $isAr ? 'إغلاق الكاميرا' : 'Close Camera' }}' : '{{ $isAr ? 'مسح بالكاميرا' : 'Scan with Camera' }}'"></span>
                        </button>
                    </div>

                    <div x-show="open" x-cloak class="mt-2 overflow-hidden rounded-xl border bg-black/95 p-2" style="border-color: var(--app-border)">
                        <div id="inventory-imei-reader" class="w-full overflow-hidden rounded-lg"></div>
                        <p x-show="lastScanned" class="mt-1.5 text-center font-mono text-xs font-semibold text-emerald-400">
                            ✓ <span x-text="lastScanned"></span>
                        </p>
                    </div>
                    <p x-show="error" x-cloak x-text="error" class="mt-1.5 text-xs font-medium text-rose-600" role="alert"></p>

                    <textarea
                        wire:model="newSerialInput"
                        rows="3"
                        class="field-touch mt-1.5 w-full font-mono text-sm"
                        placeholder="359100160001001&#10;359100160001002"
                        autofocus
                    ></textarea>
                </div>
                <div class="flex flex-wrap items-end gap-2">
                    <div class="flex-1 min-w-[8rem]">
                        <label class="block text-xs font-semibold text-[var(--app-muted)]">
                            {{ $isAr ? 'تكلفة القطعة (اختياري)' : 'Unit Cost (SAR, optional)' }}
                        </label>
                        <input type="number" step="0.01" min="0" wire:model="newSerialCost" class="field-touch mt-1 w-full text-sm">
                    </div>
                    <button type="submit" class="tap-action-primary min-h-11 px-4 text-sm font-semibold">
                        {{ $isAr ? 'إضافة للمخزون' : 'Add to Stock' }}
                    </button>
                </div>
            </form>

            <div class="mt-4 border-t pt-3" style="border-color: var(--app-border)">
                <h3 class="mb-2 text-xs font-semibold uppercase text-[var(--app-muted)]">
                    {{ $isAr ? 'الوحدات المسجلة' : 'Recorded Units' }} ({{ $activeSerials->count() }})
                </h3>
                @if($activeSerials->isEmpty())
                    <p class="text-sm text-[var(--app-muted)]">
                        {{ $isAr ? 'لا توجد أرقام IMEI مسجلة بعد.' : 'No IMEI / serial numbers recorded yet.' }}
                    </p>
                @else
                    <ul class="max-h-60 divide-y overflow-y-auto text-sm" style="border-color: var(--app-border)">
                        @foreach($activeSerials as $serial)
                            <li class="flex items-center justify-between gap-2 py-2" wire:key="inv-serial-{{ $serial->id }}">
                                <div class="min-w-0">
                                    <span class="font-mono font-semibold">{{ $serial->serial_number }}</span>
                                    @if($serial->cost_price !== null)
                                        <span class="ms-2 text-xs text-[var(--app-muted)]">{{ number_format((float) $serial->cost_price, 2) }} SAR</span>
                                    @endif
                                </div>
                                <div class="flex items-center gap-2">
                                    <span @class([
                                        'rounded-full px-2 py-0.5 text-[11px] font-bold',
                                        'bg-emerald-500/15 text-emerald-700 dark:text-emerald-300' => $serial->status === 'in_stock',
                                        'bg-slate-200 text-slate-600 dark:bg-slate-700 dark:text-slate-300' => $serial->status !== 'in_stock',
                                    ])>
                                        {{ $serial->status === 'in_stock' ? ($isAr ? 'متوفر' : 'In stock') : ($isAr ? 'مباع' : ucfirst($serial->status)) }}
                                    </span>
                                    @if($serial->status === 'in_stock')
                                        <button
                                            type="button"
                                            wire:click="deleteSerial({{ $serial->id }})"
                                            class="text-xs font-semibold text-rose-600 hover:underline"
                                        >✕</button>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    @endif
</div>
