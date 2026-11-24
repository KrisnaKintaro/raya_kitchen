<?php

namespace App\Http\Controllers\Api\Admin\Laporan;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PiutangController extends Controller
{
    /**
     * Mengambil data Laporan Piutang (Sisa Pelunasan DP 70% & Belum Bayar / Unpaid)
     * GET /api/admin/laporan/piutang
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
            ->whereNotIn('status', ['dibatalkan', 'selesai']);

        if (in_array($source, ['web', 'whatsapp'], true)) {
            $query->where('order_source', $source);
        }

        $orders = $query->orderBy('created_at', 'desc')->get();

        $todayStr       = now()->toDateString();
        $rows           = [];
        $totalUnpaid    = 0;
        $unpaidDpSisa   = 0;
        $unpaidFull     = 0;
        $dpCount        = 0;
        $unpaidCount    = 0;
        $dueSoonAmount  = 0;
        $dueSoonCount   = 0;

        foreach ($orders as $order) {
            $oStatus = strtolower($order->status ?? 'pending');
            $pStatus = strtolower($order->transaction->payment_status ?? 'unpaid');
            $pMethod = strtolower($order->transaction->payment_method ?? 'transfer');

            // Lewati pesanan yang sudah lunas
            if ($pStatus === 'paid_full') {
                continue;
            }

            $totalAmount     = (int) round($order->total_amount ?? 0);
            $dpAmount        = (int) round($order->dp_amount ?? 0);
            $remainingAmount = (int) round($order->remaining_amount ?? 0);

            if ($pStatus === 'paid_dp') {
                $paidAmount = $remainingAmount > 0
                    ? max(0, $totalAmount - $remainingAmount)
                    : ($dpAmount > 0 ? $dpAmount : (int) round($totalAmount * 0.3));
                $sisaTagihan = max(0, $totalAmount - $paidAmount);

                if ($sisaTagihan <= 0) {
                    continue;
                }

                $piutangType   = 'paid_dp';
                $piutangLabel  = 'Sisa DP (70%)';
                $unpaidDpSisa += $sisaTagihan;
                $dpCount++;
            } else {
                $paidAmount   = 0;
                $sisaTagihan  = $totalAmount;
                $piutangType  = 'unpaid';
                $piutangLabel = 'Belum Bayar (Unpaid)';
                $unpaidFull  += $sisaTagihan;
                $unpaidCount++;
            }

            $totalUnpaid += $sisaTagihan;

            $delivDateStr = $order->delivery_date
                ? Carbon::parse($order->delivery_date)->toDateString()
                : null;
            $isDueOrPast = ($delivDateStr !== null && $delivDateStr <= $todayStr);

            if ($isDueOrPast) {
                $dueSoonAmount += $sisaTagihan;
                $dueSoonCount++;
            }

            $waClean = preg_replace('/[^0-9]/', '', $order->recipient_whatsapp ?? '');
            if (str_starts_with($waClean, '0')) {
                $waClean = '62' . substr($waClean, 1);
            }

            $rows[] = [
                'order_number'            => $order->order_number,
                'created_at'              => $order->created_at ? $order->created_at->format('Y-m-d H:i:s') : '-',
                'created_at_formatted'    => $order->created_at ? $order->created_at->locale('id')->isoFormat('D MMM YYYY, HH:mm') . ' WIB' : '-',
                'delivery_date'           => $delivDateStr,
                'delivery_date_formatted' => $delivDateStr
                    ? Carbon::parse($delivDateStr)->locale('id')->isoFormat('D MMM YYYY')
                    : '-',
                'is_due_or_past'          => $isDueOrPast,
                'recipient_name'          => $order->recipient_name,
                'recipient_whatsapp'      => $order->recipient_whatsapp ?: '-',
                'wa_chat_url'             => $waClean ? "https://wa.me/{$waClean}" : null,
                'order_source'            => strtolower($order->order_source ?? 'web'),
                'payment_method'          => $pMethod,
                'piutang_type'            => $piutangType,
                'piutang_label'           => $piutangLabel,
                'order_status'            => $oStatus,
                'items_count'             => (int) $order->items->sum('quantity'),
                'total_amount'            => $totalAmount,
                'paid_amount'             => $paidAmount,
                'remaining_amount'        => $sisaTagihan,
                'nota_url'                => url('/nota?order_number=' . $order->order_number),
            ];
        }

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
                    'total_unpaid'    => $totalUnpaid,
                    'total_orders'    => count($rows),
                    'unpaid_dp_sisa'  => $unpaidDpSisa,
                    'dp_count'        => $dpCount,
                    'unpaid_full'     => $unpaidFull,
                    'unpaid_count'    => $unpaidCount,
                    'due_soon_amount' => $dueSoonAmount,
                    'due_soon_count'  => $dueSoonCount,
                ],
                'items' => $rows,
            ],
        ]);
    }
}