<?php

declare(strict_types=1);

namespace App\Service;

/**
 * Handles payment transaction processing and transaction URL retrieval.
 *
 * This service is called by {@see \App\Controller\TransactionWebhookController} when the Shoper shop
 * sends a transaction webhook (a customer initiated a payment), and by {@see \App\Controller\FrontController}
 * when the shop's checkout JavaScript requests the payment redirect URL for the "Pay" button.
 *
 * @see https://developers.shoper.pl/developers/api/getting-started Shoper REST API documentation
 */
final readonly class TransactionService
{
    /**
     * Processes an incoming transaction webhook from the Shoper shop.
     *
     * @param string $shopId    Unique identifier of the shop (license ID)
     * @param string $paymentId Identifier of the payment method in the shop
     * @param array{
     *      currency_id: string,
     *      currency_value: string,
     *      order_id: string,
     *      payment_data: string,
     *      payment_fail_shop_link: string,
     *      payment_id: string,
     *      payment_success_shop_link: string,
     *      transaction_id: string,
     * } $payload Transaction data sent by the Shoper shop
     */
    public function createTransaction(
        string $shopId,
        string $paymentId,
        array $payload,
    ): void {
        // Step 1: Find the stored payment record for this shop by shopId and paymentId.
        //         This verifies that the payment method is registered and active.

        // Step 2 (optional): Fetch additional order details from the Shoper API if needed.
        //         GET {shopUrl}/webapi/rest/orders/{order_id}
        //         This can provide customer information, shipping address, order items, etc.

        // Step 3: Create a transaction in your payment provider system
        //         (e.g. Stripe, PayU, Przelewy24). Use the payload data (amount, currency)
        //         and the success/failure redirect URLs from the payload.

        // Step 4: Store the generated transaction URL (payment redirect link) in the database.
        //         This URL will be retrieved later by getTransactionUrl() and returned
        //         to the shop's checkout JavaScript for the "Pay" ("Opłać") button.
    }

    /**
     * Retrieves the payment redirect URL for a previously created transaction.
     *
     * Called by {@see \App\Controller\FrontController::getTransactionUrl()} when the shop's
     * checkout JavaScript requests the URL to redirect the customer to the payment provider.
     *
     * @param string $shopId        Unique identifier of the shop (license ID)
     * @param string $transactionId Identifier of the transaction in the shop
     *
     * @return string The payment redirect URL, or an empty string if not found
     */
    public function getTransactionUrl(
        string $shopId,
        string $transactionId,
    ): string {
        // Find the transaction URL in the database by shopId and transactionId.
        // If found, return the URL. If not found, handle the error appropriately
        // (e.g. throw an exception or return a fallback error page URL).

        return '';
    }
}
