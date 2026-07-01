<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

/**
 * MidtransSignatureService
 *
 * Memverifikasi keaslian notifikasi webhook dari Midtrans menggunakan
 * SHA512 signature key sesuai dokumentasi resmi Midtrans:
 * signature_key = SHA512(order_id + status_code + gross_amount + ServerKey)
 *
 * Tanpa verifikasi ini, siapapun yang tahu URL webhook bisa mengirim
 * payload palsu dan menandai booking sebagai "paid" tanpa transaksi nyata.
 */
class MidtransSignatureService
{
    public function __construct(private readonly string $serverKey)
    {
    }

    public function isValid(array $payload): bool
    {
        $orderId      = $payload['order_id'] ?? null;
        $statusCode   = $payload['status_code'] ?? null;
        $grossAmount  = $payload['gross_amount'] ?? null;
        $signatureKey = $payload['signature_key'] ?? null;

        if (!$orderId || !$statusCode || !$grossAmount || !$signatureKey) {
            Log::warning('Midtrans webhook: missing required signature fields', [
                'order_id' => $orderId,
            ]);
            return false;
        }

        $expected = hash('sha512', $orderId . $statusCode . $grossAmount . $this->serverKey);

        $valid = hash_equals($expected, $signatureKey);

        if (!$valid) {
            Log::warning('Midtrans webhook: signature mismatch', [
                'order_id' => $orderId,
            ]);
        }

        return $valid;
    }
}
