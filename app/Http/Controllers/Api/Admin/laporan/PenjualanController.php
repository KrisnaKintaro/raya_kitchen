<?php

namespace App\Http\Controllers\Api\Admin\Laporan;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    /**
     * Mengambil data Laporan Penjualan per Varian Produk (sinkron dengan filter Dashboard Finansial)
     * GET /api/admin/laporan/penjualan
     */
    public function index(Request $request)
    {
        $endDefault   = now()->format('Y-m-d');
        $startDefault = now()->subDays(29)->format('Y-m-d');

        $startStr = $request->query('start_date', $startDefault);
        $endStr   = $request->query('end_date', $endDefault);
        $source   = strtolower((string) $request->query('order_source', 'all')); // all, web, whatsapp

        $startDate = Carbon::parse($startStr)->startOfDay();
        $endDate   = Carbon::parse($endStr)->endOfDay();
        if ($endDate->lt($startDate)) {
            $endDate = $startDate->copy()->endOfDay();
        }

        $query = Order::with([
                'transaction',
                'items.productVariant' => function ($q) {
                    $q->withTrashed()->with([
                        'product' => function ($pq) {
                            $pq->withTrashed();
                        }
                    ]);
                },
            ])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('status', '!=', 'dibatalkan');

        if (in_array($source, ['web', 'whatsapp'], true)) {
            $query->where('order_source', $source);
        }

        $orders = $query->orderBy('created_at', 'desc')->get();

        // Filter hanya pesanan sah (Lunas, DP, atau Selesai) agar konsisten dengan Dashboard Finansial
        $validOrders = $orders->filter(function (Order $order) {
            $oStatus = strtolower($order->status ?? 'pending');
            $pStatus = strtolower($order->transaction->payment_status ?? 'unpaid');
            return in_array($pStatus, ['paid_full', 'paid_dp'], true) || $oStatus === 'selesai';
        });

        $productMap   = [];
        $categories   = [];
        $grandOmzet   = 0;
        $grandQty     = 0;
        $totalOrders  = $validOrders->count();

        foreach ($validOrders as $order) {
            $orderSource = strtolower($order->order_source ?? 'web');

            foreach ($order->items as $item) {
                $vid          = (int) $item->product_variant_id;
                $categoryName = $item->productVariant?->product?->name ?? 'Roti';
                $variantName  = $item->productVariant?->variant_name ?? 'Varian';
                $fullName     = "{$categoryName} - {$variantName}";
                $qty          = (int) $item->quantity;
                $subtotal     = (int) round($item->subtotal ?? 0);

                $categories[$categoryName] = true;

                if (!isset($productMap[$vid])) {
                    $productMap[$vid] = [
                        'product_variant_id' => $vid,
                        'product_name'       => $fullName,
                        'category_name'      => $categoryName,
                        'variant_name'       => $variantName,
                        'qty_sold'           => 0,
                        'qty_web'            => 0,
                        'qty_whatsapp'       => 0,
                        'orders_count'       => 0,
                        'total_revenue'      => 0,
                        '_order_ids'         => [],
                    ];
                }

                $productMap[$vid]['qty_sold']      += $qty;
                $productMap[$vid]['total_revenue'] += $subtotal;

                if ($orderSource === 'whatsapp') {
                    $productMap[$vid]['qty_whatsapp'] += $qty;
                } else {
                    $productMap[$vid]['qty_web'] += $qty;
                }

                if (!isset($productMap[$vid]['_order_ids'][$order->id])) {
                    $productMap[$vid]['_order_ids'][$order->id] = true;
                    $productMap[$vid]['orders_count']++;
                }

                $grandOmzet += $subtotal;
                $grandQty   += $qty;
            }
        }

        $rows = [];
        foreach ($productMap as $row) {
            unset($row['_order_ids']);
            $row['avg_price']        = $row['qty_sold'] > 0 ? (int) round($row['total_revenue'] / $row['qty_sold']) : 0;
            $row['revenue_share_pct'] = $grandOmzet > 0 ? round(($row['total_revenue'] / $grandOmzet) * 100, 1) : 0;
            $row['qty_share_pct']     = $grandQty > 0 ? round(($row['qty_sold'] / $grandQty) * 100, 1) : 0;
            $rows[] = $row;
        }

        // Default urutkan berdasarkan omzet terbesar
        usort($rows, fn($a, $b) => ($b['total_revenue'] <=> $a['total_revenue']) ?: ($b['qty_sold'] <=> $a['qty_sold']));

        $topByRevenue = $rows[0] ?? null;
        $byQty        = $rows;
        usort($byQty, fn($a, $b) => ($b['qty_sold'] <=> $a['qty_sold']) ?: ($b['total_revenue'] <=> $a['total_revenue']));
        $topByQty     = $byQty[0] ?? null;

        $categoryList = array_keys($categories);
        sort($categoryList);

        return response()->json([
            'status' => 'success',
            'data'   => [
                'period' => [
                    'start_date' => $startDate->format('Y-m-d'),
                    'end_date'   => $endDate->format('Y-m-d'),
                    'label'      => $startDate->locale('id')->isoFormat('D MMM YYYY') . ' - ' . $endDate->locale('id')->isoFormat('D MMM YYYY'),
                    'source'     => $source,
                ],
                'summary' => [
                    'total_revenue'      => $grandOmzet,
                    'total_qty'          => $grandQty,
                    'total_variants'     => count($rows),
                    'total_orders'       => $totalOrders,
                    'top_revenue_name'   => $topByRevenue['product_name'] ?? '-',
                    'top_revenue_amount' => $topByRevenue['total_revenue'] ?? 0,
                    'top_qty_name'       => $topByQty['product_name'] ?? '-',
                    'top_qty_count'      => $topByQty['qty_sold'] ?? 0,
                ],
                'categories' => $categoryList,
                'items'      => $rows,
            ],
        ]);
    }
}
