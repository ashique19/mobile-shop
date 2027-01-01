<?php

namespace App\Livewire\Catalog;

use App\Business\BusinessContext;
use App\Enums\ProductItemType;
use App\Livewire\Concerns\DispatchesToasts;
use App\Livewire\Concerns\ResolvesBusinessContext;
use App\Models\Product;
use App\Models\ProductSerial;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Spatie\Permission\PermissionRegistrar;

#[Layout('layouts.pos')]
class InventoryManager extends Component
{
    use DispatchesToasts;
    use ResolvesBusinessContext;

    public string $search = '';

    /** @var 'all'|'bulk'|'serialized'|'low' */
    public string $filter = 'all';

    public ?int $adjustProductId = null;

    public string $adjustDelta = '';

    public string $adjustExact = '';

    public function mount(): void
    {
        $this->resolveBusiness();
        BusinessContext::set($this->tenant);
        app(PermissionRegistrar::class)->setPermissionsTeamId($this->tenant->id);
        $this->authorize('inventory.view');
    }

    public function quickAdjust(int $productId, int $delta): void
    {
        $this->authorizeWrite();

        $product = Product::query()->findOrFail($productId);
        if ($product->is_serialized) {
            return;
        }

        $next = max(0, (int) $product->stock_qty + $delta);
        $product->forceFill(['stock_qty' => $next])->save();
        $this->toastSuccess($product->displayName().': '.$next);
    }

    public function openAdjust(int $productId): void
    {
        $this->authorizeWrite();
        $product = Product::query()->findOrFail($productId);
        $this->adjustProductId = $product->id;
        $this->adjustDelta = '';
        $this->adjustExact = (string) (int) $product->stock_qty;
    }

    public function applyAddStock(): void
    {
        $this->authorizeWrite();
        if ($this->adjustProductId === null) {
            return;
        }

        $delta = (int) $this->adjustDelta;
        if ($delta <= 0) {
            $this->toastError('Enter a positive quantity to add.');

            return;
        }

        $product = Product::query()->findOrFail($this->adjustProductId);
        $next = (int) $product->stock_qty + $delta;
        $product->forceFill(['stock_qty' => $next])->save();
        $this->adjustProductId = null;
        $this->adjustDelta = '';
        $this->toastSuccess($product->displayName().' +'.$delta.' (Stock: '.$next.')');
    }

    public function applySetExact(): void
    {
        $this->authorizeWrite();
        if ($this->adjustProductId === null) {
            return;
        }

        $exact = max(0, (int) $this->adjustExact);
        $product = Product::query()->findOrFail($this->adjustProductId);
        $product->forceFill(['stock_qty' => $exact])->save();
        $this->adjustProductId = null;
        $this->toastSuccess($product->displayName().' stock set to '.$exact);
    }

    public function render(): View
    {
        $serialCounts = Schema::hasTable('product_serials')
            ? ProductSerial::query()
                ->where('status', ProductSerial::STATUS_IN_STOCK)
                ->selectRaw('product_id, COUNT(*) as aggregate')
                ->groupBy('product_id')
                ->pluck('aggregate', 'product_id')
                ->map(static fn ($v): int => (int) $v)
                ->all()
            : [];

        $query = Product::query()
            ->with('category')
            ->where('is_active', true)
            ->where('item_type', '!=', ProductItemType::Service->value)
            ->orderBy('sort_order')
            ->orderBy('name_en');

        if (trim($this->search) !== '') {
            $term = '%'.trim($this->search).'%';
            $query->where(function ($q) use ($term): void {
                $q->where('name_en', 'like', $term)
                    ->orWhere('name_ar', 'like', $term)
                    ->orWhere('sku', 'like', $term);
            });
        }

        if ($this->filter === 'bulk') {
            $query->where('is_serialized', false);
        } elseif ($this->filter === 'serialized') {
            $query->where('is_serialized', true);
        }

        $products = $query->get();

        if ($this->filter === 'low') {
            $products = $products->filter(function (Product $p) use ($serialCounts): bool {
                $qty = $p->is_serialized ? ($serialCounts[$p->id] ?? 0) : (int) $p->stock_qty;

                return $qty <= (int) ($p->low_stock_threshold ?? 5);
            })->values();
        }

        $this->ensurePermissionTeam();
        $adjustProduct = $this->adjustProductId !== null ? Product::query()->find($this->adjustProductId) : null;

        return view('livewire.catalog.inventory-manager', [
            'products' => $products,
            'serialCounts' => $serialCounts,
            'adjustProduct' => $adjustProduct,
            'canWrite' => auth('tenant')->user()?->can('staff.manage') ?? false,
        ]);
    }

    private function authorizeWrite(): void
    {
        $this->ensurePermissionTeam();
        abort_unless(auth('tenant')->user()?->can('staff.manage'), 403);
    }

    private function ensurePermissionTeam(): void
    {
        $this->resolveBusiness();
        BusinessContext::set($this->tenant);
        app(PermissionRegistrar::class)->setPermissionsTeamId($this->tenant->id);
    }
}
