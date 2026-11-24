<?php

namespace App\Http\Controllers\Api\Admin\Laporan;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PendapatanController extends Controller
{
    /**
     * Mengambil data Laporan Pendapatan (Kas Masuk: Lunas 100% & DP 30%)
     * GET /api/admin/laporan/pendapatan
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

        $query = Order::with(['transaction', 'items'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('status', '!=', 'dibatalkan');

        if (in_array($source, ['web', 'whatsapp'], true)) {
            $query->where('order_source', $source);
        }

        $orders = $query->orderBy('created_at', 'desc')->get();

        $rows = [];
        $totalRevenue    = 0;
        $revenueLunas    = 0;
        $revenueDp       = 0;
        $lunasCount      = 0;
        $dpCount         = 0;
        $transferRevenue = 0;
        $codRevenue      = 0;

        foreach ($orders as $order) {
            $oStatus = strtolower($order->status ?? 'pending');
            $pStatus = strtolower($order->transaction->payment_status ?? 'unpaid');
            $pMethod = strtolower($order->transaction->payment_method ?? 'transfer');

            // Hanya ambil transaksi yang benar-benar ada uang masuk (Lunas / Selesai / DP)
            $isLunas = ($pStatus === 'paid_full' || $oStatus === 'selesai');
            $isDp    = (!$isLunas && $pStatus === 'paid_dp');

            if (!$isLunas && !$isDp) {
                continue;
            }

            $totalAmount     = (int) round($order->total_amount ?? 0);
            $shippingCost    = (int) round($order->shipping_cost ?? 0);
            $subtotalItems   = (int) round($order->items->sum('subtotal'));
            $remainingAmount = (int) round($order->remaining_amount ?? 0);
            $dpAmount        = (int) round($order->dp_amount ?? 0);

            if ($isLunas) {
                $paidAmount      = $totalAmount;
                $sisaTagihan     = 0;
                $schemeKey       = 'paid_full';
                $schemeLabel     = 'Lunas 100%';
                $revenueLunas   += $paidAmount;
                $lunasCount++;
            } else {
                $paidAmount = $remainingAmount > 0
                    ? max(0, $totalAmount - $remainingAmount)
                    : ($dpAmount > 0 ? $dpAmount : (int) round($totalAmount * 0.3));
                $sisaTagihan = max(0, $totalAmount - $paidAmount);
                $schemeKey   = 'paid_dp';
                $schemeLabel = 'DP 30%';
                $revenueDp  += $paidAmount;
                $dpCount++;
            }

            $totalRevenue += $paidAmount;
            if ($pMethod === 'cod') {
                $codRevenue += $paidAmount;
            } else {
                $transferRevenue += $paidAmount;
            }

            $paidAt = $order->transaction?->paid_at ?? $order->created_at;

            $rows[] = [
                'order_number'         => $order->order_number,
                'created_at'           => $order->created_at ? $order->created_at->format('Y-m-d H:i:s') : '-',
                'created_at_formatted' => $order->created_at ? $order->created_at->locale('id')->isoFormat('D MMM YYYY, HH:mm') . ' WIB' : '-',
                'paid_at_formatted'    => $paidAt ? Carbon::parse($paidAt)->locale('id')->isoFormat('D MMM YYYY, HH:mm') . ' WIB' : '-',
                'recipient_name'       => $order->recipient_name,
                'recipient_whatsapp'   => $order->recipient_whatsapp ?: '-',
                'order_source'         => strtolower($order->order_source ?? 'web'),
                'payment_method'       => $pMethod,
                'scheme_key'           => $schemeKey,
                'scheme_label'         => $schemeLabel,
                'order_status'         => $oStatus,
                'items_count'          => (int) $order->items->sum('quantity'),
                'subtotal_items'       => $subtotalItems,
                'shipping_cost'        => $shippingCost,
                'total_amount'         => $totalAmount,
                'paid_amount'          => $paidAmount,
                'remaining_amount'     => $sisaTagihan,
                'nota_url'             => url('/nota?order_number=' . $order->order_number),
            ];
        }

        $totalTransactions = count($rows);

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
                    'total_revenue'      => $totalRevenue,
                    'revenue_lunas'      => $revenueLunas,
                    'revenue_dp'         => $revenueDp,
                    'total_transactions' => $totalTransactions,
                    'lunas_count'        => $lunasCount,
                    'dp_count'           => $dpCount,
                    'avg_revenue'        => $totalTransactions > 0 ? (int) round($totalRevenue / $totalTransactions) : 0,
                    'transfer_revenue'   => $transferRevenue,
                    'cod_revenue'        => $codRevenue,
                ],
                'items' => $rows,
            ],
        ]);
    }
}
