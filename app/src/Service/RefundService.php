<?php

declare(strict_types=1);

namespace App\Service;

/**
 * Handles refund processing for payment transactions.
 *
 * This service is called by {@see \App\Controller\RefundWebhookController} when the Shoper shop
 * sends a refund webhook (a shop admin initiated a refund for a transaction).
 *
 * @see https://developers.shoper.pl/developers/api/getting-started Shoper REST API documentation
 */
final readonly class RefundService
{
    /**
     * Processes an incoming refund webhook from the Shoper shop.
     *
     * @param string $shopId        Unique identifier of the shop (license ID)
     * @param int    $transactionId Identifier of the original transaction to refund
     * @param array{
     *      refund_id: int,
     *      transaction_id: int,
     *      status: string,
     *      currency_id: int,
     *      currency_value: string,
     *      comment: string,
     *      date: string,
     * } $payload Refund data sent by the Shoper shop
     */
    public function createRefund(
        string $shopId,
        int $transactionId,
        array $payload,
    ): void {
        // Step 1: Find the stored payment/transaction record for this shop by shopId and transactionId.
        //         This verifies that the transaction exists and was processed by this application.

        // Step 2: Create a refund in your payment provider system
        //         (e.g. Stripe, PayU, Przelewy24) using the refund amount and currency from the payload.
        //         The provider will process the refund and return the money to the customer.
    }
}
