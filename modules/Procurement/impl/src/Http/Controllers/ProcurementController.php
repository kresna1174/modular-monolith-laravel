<?php

namespace Modules\Procurement\Impl\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Modules\Commodity\Client\CommodityClientInterface;
use Modules\MasterData\Client\MasterDataClientInterface;
use Modules\Procurement\Client\Events\PurchaseOrderCreated;
// Interfaces
use Modules\Procurement\Impl\Models\PurchaseOrder;
use Modules\Procurement\Impl\Models\PurchaseOrderItem;
use Modules\Vendor\Client\VendorClientInterface;

class ProcurementController extends Controller
{
    protected ?VendorClientInterface $vendorClient = null;

    protected ?CommodityClientInterface $commodityClient = null;

    protected ?MasterDataClientInterface $masterDataClient = null;

    public function __construct()
    {
        // Resolve dynamically to support true "copot-pasang" (plug-and-play) modularity.
        // If the implementation module is not installed/registered, the interface won't be bound in the container.
        if (app()->bound(VendorClientInterface::class)) {
            $this->vendorClient = app(VendorClientInterface::class);
        }
        if (app()->bound(CommodityClientInterface::class)) {
            $this->commodityClient = app(CommodityClientInterface::class);
        }
        if (app()->bound(MasterDataClientInterface::class)) {
            $this->masterDataClient = app(MasterDataClientInterface::class);
        }
    }

    public function index()
    {
        $orders = PurchaseOrder::with('items')->get();

        // Enhance items with details from other modules synchronously if available
        $enhancedOrders = $orders->map(function ($order) {
            $orderArr = $order->toArray();

            // Vendor details
            if ($this->vendorClient) {
                $orderArr['vendor'] = $this->vendorClient->getVendorById($order->vendor_id);
            } else {
                $orderArr['vendor'] = ['id' => $order->vendor_id, '_status' => 'Vendor Module Disconnected'];
            }

            // Department details
            if ($this->masterDataClient) {
                $orderArr['department'] = $this->masterDataClient->getDepartmentById($order->department_id);
            } else {
                $orderArr['department'] = ['id' => $order->department_id, '_status' => 'Master Data Module Disconnected'];
            }

            // Commodity details for items
            $orderArr['items'] = array_map(function ($item) {
                if ($this->commodityClient) {
                    $item['commodity'] = $this->commodityClient->getCommodityById($item['commodity_id']);
                } else {
                    $item['commodity'] = ['id' => $item['commodity_id'], '_status' => 'Commodity Module Disconnected'];
                }

                return $item;
            }, $orderArr['items']);

            return $orderArr;
        });

        return response()->json($enhancedOrders);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vendor_id' => 'required|integer',
            'department_id' => 'required|integer',
            'items' => 'required|array|min:1',
            'items.*.commodity_id' => 'required|integer',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        // 1. Validate Vendor if Vendor module is active
        if ($this->vendorClient) {
            if (! $this->vendorClient->isVendorActive($validated['vendor_id'])) {
                return response()->json(['message' => 'Vendor tidak aktif atau tidak ditemukan.'], 422);
            }
        }

        // 2. Validate Department if MasterData module is active
        if ($this->masterDataClient) {
            $dept = $this->masterDataClient->getDepartmentById($validated['department_id']);
            if (! $dept || ! $dept['is_active']) {
                return response()->json(['message' => 'Department tidak aktif atau tidak ditemukan.'], 422);
            }
        }

        // 3. Validate Commodities and Stock if Commodity module is active
        if ($this->commodityClient) {
            foreach ($validated['items'] as $item) {
                $commodity = $this->commodityClient->getCommodityById($item['commodity_id']);
                if (! $commodity) {
                    return response()->json(['message' => "Commodity ID {$item['commodity_id']} tidak ditemukan."], 422);
                }
                if (! $this->commodityClient->checkStock($item['commodity_id'], $item['quantity'])) {
                    return response()->json(['message' => "Stok tidak cukup untuk commodity: {$commodity['name']}."], 422);
                }
            }
        }

        // 4. Create Purchase Order using a Transaction
        return DB::transaction(function () use ($validated) {
            $poNumber = 'PO-'.time().'-'.rand(1000, 9999);

            $purchaseOrder = PurchaseOrder::create([
                'po_number' => $poNumber,
                'vendor_id' => $validated['vendor_id'],
                'department_id' => $validated['department_id'],
                'total_amount' => 0,
                'status' => 'APPROVED',
            ]);

            $totalAmount = 0;

            foreach ($validated['items'] as $itemData) {
                $unitPrice = 0;
                $commodityName = 'Unknown';

                if ($this->commodityClient) {
                    $commodity = $this->commodityClient->getCommodityById($itemData['commodity_id']);
                    $unitPrice = (float) $commodity['price'];
                    $commodityName = $commodity['name'];

                    // Deduct stock
                    $this->commodityClient->reduceStock($itemData['commodity_id'], $itemData['quantity']);
                }

                $totalPrice = $unitPrice * $itemData['quantity'];
                $totalAmount += $totalPrice;

                PurchaseOrderItem::create([
                    'purchase_order_id' => $purchaseOrder->id,
                    'commodity_id' => $itemData['commodity_id'],
                    'quantity' => $itemData['quantity'],
                    'unit_price' => $unitPrice,
                    'total_price' => $totalPrice,
                ]);
            }

            $purchaseOrder->update(['total_amount' => $totalAmount]);

            // Dispatch Event
            Event::dispatch(new PurchaseOrderCreated(
                $purchaseOrder->id,
                $purchaseOrder->vendor_id,
                (float) $totalAmount
            ));

            return response()->json($purchaseOrder->load('items'), 201);
        });
    }
}
