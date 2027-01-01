<?php

use App\Enums\PosPaymentMethod;
use App\Livewire\Catalog\InventoryManager;
use App\Models\Branch;
use App\Models\BusinessSetting;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductSerial;
use App\Models\StaffUser;
use App\Services\Pos\PosCheckoutService;
use App\Services\Pos\PosOrderService;
use Livewire\Livewire;
use Tests\Support\InteractsWithBusiness;

uses(InteractsWithBusiness::class);

beforeEach(function (): void {
    $this->seedBusiness('Haybat Siham');
});

it('zeroes VAT and skips ZATCA signing when vat_enabled is turned off on a POS order', function (): void {
    $branch = Branch::query()->create(['name' => 'Main Branch', 'code' => 'MAIN']);
    $cashier = StaffUser::query()->create([
        'name' => 'Cashier',
        'email' => 'cashier-vat@example.test',
        'password' => bcrypt('password'),
        'branch_id' => $branch->id,
        'is_active' => true,
    ]);
    $category = ProductCategory::query()->create([
        'branch_id' => $branch->id,
        'name_en' => 'Accessories',
        'name_ar' => 'إكسسوارات',
        'is_active' => true,
    ]);
    $product = Product::query()->create([
        'branch_id' => $branch->id,
        'product_category_id' => $category->id,
        'sku' => 'ACC-HEADPHONE-01',
        'name_en' => 'Wireless Headphones',
        'name_ar' => 'سماعات لاسلكية',
        'price_ex_vat' => 100.00,
        'vat_rate' => 15.00,
        'is_active' => true,
    ]);

    $orders = app(PosOrderService::class);
    $order = $orders->openOrder($branch, $cashier);
    $order = $orders->addProduct($order, $product, 1);

    expect((float) $order->vat_total)->toBe(15.0)
        ->and((float) $order->total_inc_vat)->toBe(115.0);

    $order = $orders->setVatEnabled($order, false);

    expect((bool) $order->vat_enabled)->toBeFalse()
        ->and((float) $order->vat_total)->toBe(0.0)
        ->and((float) $order->total_inc_vat)->toBe(100.0);

    $paid = app(PosCheckoutService::class)->pay($order, PosPaymentMethod::Cash, $cashier);
    $invoice = $paid->invoice()->firstOrFail();

    expect($invoice->payload['vat_enabled'])->toBeFalse()
        ->and((float) $invoice->payload['totals']['total_vat'])->toBe(0.0)
        ->and((float) $invoice->payload['totals']['total_inc_vat'])->toBe(100.0)
        ->and($invoice->signed_xml)->toBeNull();
});

it('tracks serialized phone IMEI through POS checkout and marks serial as sold', function (): void {
    $branch = Branch::query()->create(['name' => 'Main Branch', 'code' => 'MAIN-SN']);
    $cashier = StaffUser::query()->create([
        'name' => 'Cashier',
        'email' => 'cashier-sn@example.test',
        'password' => bcrypt('password'),
        'branch_id' => $branch->id,
        'is_active' => true,
    ]);
    $category = ProductCategory::query()->create([
        'branch_id' => $branch->id,
        'name_en' => 'Smartphones',
        'name_ar' => 'الهواتف الذكية',
        'is_active' => true,
    ]);
    $phone = Product::query()->create([
        'branch_id' => $branch->id,
        'product_category_id' => $category->id,
        'sku' => 'IP15-128-BLK',
        'is_serialized' => true,
        'name_en' => 'iPhone 15 128GB Black',
        'name_ar' => 'آيفون 15 128 جيجا أسود',
        'price_ex_vat' => 3000.00,
        'vat_rate' => 15.00,
        'is_active' => true,
    ]);
    $serial = ProductSerial::query()->create([
        'product_id' => $phone->id,
        'branch_id' => $branch->id,
        'serial_number' => '356789012345678',
        'status' => ProductSerial::STATUS_IN_STOCK,
    ]);

    $orders = app(PosOrderService::class);
    $order = $orders->openOrder($branch, $cashier);
    $order = $orders->setVatEnabled($order, false);
    $order = $orders->addProductSerial($order, $serial);

    $paid = app(PosCheckoutService::class)->pay($order, PosPaymentMethod::Card, $cashier);
    $invoice = $paid->invoice()->firstOrFail();

    expect($serial->fresh()->status)->toBe(ProductSerial::STATUS_SOLD)
        ->and($serial->fresh()->pos_order_id)->toBe($paid->id)
        ->and($serial->fresh()->invoice_id)->toBe($invoice->id)
        ->and($invoice->payload['lines'][0]['name'])->toContain('356789012345678');
});

it('adjusts non-serialized product stock via InventoryManager buttons', function (): void {
    $business = BusinessSetting::query()->firstOrFail();
    $owner = $this->actingAsBusiness($business);
    $branch = Branch::query()->firstOrFail();
    $category = ProductCategory::query()->create([
        'branch_id' => $branch->id,
        'name_en' => 'Covers',
        'name_ar' => 'كفرات',
        'is_active' => true,
    ]);
    $cover = Product::query()->create([
        'branch_id' => $branch->id,
        'product_category_id' => $category->id,
        'sku' => 'COV-001',
        'is_serialized' => false,
        'stock_qty' => 10,
        'name_en' => 'Silicone Cover',
        'name_ar' => 'كفر سيليكون',
        'price_ex_vat' => 30.00,
        'vat_rate' => 15.00,
        'is_active' => true,
    ]);

    Livewire::actingAs($owner, 'tenant')
        ->test(InventoryManager::class)
        ->call('quickAdjust', $cover->id, 1)
        ->assertOk()
        ->call('openAdjust', $cover->id)
        ->set('adjustDelta', '25')
        ->call('applyAddStock')
        ->assertOk();

    expect($cover->fresh()->stock_qty)->toBe(36);
});
