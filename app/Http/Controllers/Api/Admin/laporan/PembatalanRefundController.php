<?php

namespace App\Http\Controllers\Api\Admin\Laporan;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PembatalanRefundController extends Controller
{
    /**
     * Mengambil data Laporan Pembatalan & Pengembalian Dana (Refund)
     * GET /api/admin/laporan/pembatalan-refund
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
            ->where('status', 'dibatalkan');

        if (in_array($source, ['web', 'whatsapp'], true)) {
            $query->where('order_source', $source);
        }

        $orders = $query->orderBy('updated_at', 'desc')->get();

        $rows                = [];
        $totalCancelled      = 0;
        $totalCancelledValue = 0;
        $pendingRefundCount  = 0;
        $pendingRefundAmount = 0;
        $refundedCount       = 0;
        $refundedAmount      = 0;
        $noRefundCount       = 0;

        foreach ($orders as $order) {
            $totalAmount     = (int) round($order->total_amount ?? 0);
            $dpAmount        = (int) round($order->dp_amount ?? 0);
            $remainingAmount = (int) round($order->remaining_amount ?? 0);
            $trxAmount       = (int) round($order->transaction->amount ?? 0);
            $pStatus         = strtolower($order->transaction->payment_status ?? 'unpaid');
            $pMethod         = strtolower($order->transaction->payment_method ?? 'transfer');

            $rawAccount = trim((string) ($order->refund_account_number ?? ''));
            $rawRefundStatus = strtolower((string) ($order->refund_status ?? 'none'));

            // Normalisasi status refund jika sudah ada nomor rekening tapi status masih 'none'
            if ($rawRefundStatus === 'none' && $rawAccount !== '') {
                $refundStatus = 'pending';
            } else {
                $refundStatus = in_array($rawRefundStatus, ['pending', 'refunded'], true) ? $rawRefundStatus : 'none';
            }

            $needsRefund = ($refundStatus !== 'none');

            if ($needsRefund) {
                $isFullPayment = ($pStatus === 'paid_full')
                    || ($remainingAmount <= 0 && $totalAmount > 0)
                    || ($trxAmount >= $totalAmount && $totalAmount > 0);

                if ($isFullPayment) {
                    $refundAmount     = $totalAmount;
                    $paymentTypeLabel = 'Lunas (100%)';
                } else {
                    $refundAmount     = $dpAmount > 0 ? $dpAmount : ($trxAmount > 0 ? $trxAmount : (int) round($totalAmount * 0.3));
                    $paymentTypeLabel = 'DP 30%';
                }
            } else {
                $refundAmount     = 0;
                $paymentTypeLabel = 'Tanpa Pembayaran';
            }

            $totalCancelled++;
            $totalCancelledValue += $totalAmount;

            if ($refundStatus === 'refunded') {
                $refundedCount++;
                $refundedAmount += $refundAmount;
                $refundStatusLabel = 'Refund Selesai';
            } elseif ($refundStatus === 'pending') {
                $pendingRefundCount++;
                $pendingRefundAmount += $refundAmount;
                $refundStatusLabel = 'Menunggu Refund';
            } else {
                $noRefundCount++;
                $refundStatusLabel = 'Tanpa Refund';
            }

            $proofUrl = null;
            if (!empty($order->refund_proof)) {
                $proofUrl = str_starts_with($order->refund_proof, 'http')
                    ? $order->refund_proof
                    : asset('storage/bukti_refund/' . ltrim($order->refund_proof, '/'));
            }

            $rows[] = [
                'order_number'           => $order->order_number,
                'created_at'             => $order->created_at ? $order->created_at->format('Y-m-d H:i:s') : '-',
                'created_at_formatted'   => $order->created_at ? $order->created_at->locale('id')->isoFormat('D MMM YYYY, HH:mm') . ' WIB' : '-',
                'cancelled_at_formatted' => $order->updated_at ? $order->updated_at->locale('id')->isoFormat('D MMM YYYY, HH:mm') . ' WIB' : '-',
                'recipient_name'         => $order->recipient_name,
                'recipient_whatsapp'     => $order->recipient_whatsapp ?: '-',
                'order_source'           => strtolower($order->order_source ?? 'web'),
                'payment_method'         => $pMethod,
                'payment_type_label'     => $paymentTypeLabel,
                'cancellation_reason'    => $order->cancellation_reason ?: 'Dibatalkan oleh pelanggan / sistem.',
                'refund_status'          => $refundStatus,
                'refund_status_label'    => $refundStatusLabel,
                'refund_account_number'  => $rawAccount !== '' ? $rawAccount : ($refundStatus === 'pending' ? 'Menunggu Input Pembeli' : '-'),
                'items_count'            => (int) $order->items->sum('quantity'),
                'total_amount'           => $totalAmount,
                'refund_amount'          => $refundAmount,
                'refund_proof_url'       => $proofUrl,
                'nota_url'               => url('/nota?order_number=' . $order->order_number),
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
                    'total_cancelled'       => $totalCancelled,
                    'total_cancelled_value' => $totalCancelledValue,
                    'pending_refund_count'  => $pendingRefundCount,
                    'pending_refund_amount' => $pendingRefundAmount,
                    'refunded_count'        => $refundedCount,
                    'refunded_amount'       => $refundedAmount,
                    'no_refund_count'       => $noRefundCount,
                ],
                'items' => $rows,
            ],
        ]);
    }
}