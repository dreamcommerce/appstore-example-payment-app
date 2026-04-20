<?php

declare(strict_types=1);

namespace App\Service;

/**
 * Manages the creation of payment methods in a Shoper shop via the REST API.
 *
 * This service is responsible for registering the application's payment method
 * in the shop so that customers can select it during checkout.
 *
 * @see https://developers.shoper.pl/developers/api/getting-started Shoper REST API documentation
 */
final readonly class PaymentService
{
    /**
     * Creates a new payment method in the Shoper shop and updates related metafield values.
     *
     * This method should be called after the application has been installed and the OAuth token
     * has been obtained (see {@see ApplicationWebhookResolver::install()}).
     */
    public function createPayment(): void
    {
        // Step 1: Create a payment method in the Shoper shop.
        //         POST {shopUrl}/webapi/rest/payments
        //         The request body should contain the payment method configuration
        //         (name, description, enabled status, etc.).
        //
        //         IMPORTANT: The `notify` field MUST include the `{payment_form}` tag.
        //         This tag is rendered by Shoper on the order summary page after checkout,
        //         producing a <script id="paymentForm" type="application/json"> block
        //         containing transaction context (transactionId, shop identifier, hash, etc.).
        //         Your JavaScript code (embedded via a snippet or module — see README section 11)
        //         reads this JSON to request the payment URL from your app and redirect the customer.
        //
        //         @see https://developers.shoper.pl/developers/api/resources/payments/insert
        //
        //         The response will include the newly created payment ID.

        // Step 2: Persist the payment data (including the payment ID) in the database.
        //         This data is needed later to match incoming transaction webhooks
        //         to the correct shop and payment method.

        // Step 3: Update the metafield values for the payment in the Shoper shop.
        //         PUT {shopUrl}/webapi/rest/metafield-values/{id}
        //         This links the payment method to the application's metafield configuration,
        //         allowing the shop to pass payment-related data in transaction webhooks.
    }
}
