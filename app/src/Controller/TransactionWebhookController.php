<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\TransactionService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Throwable;

/**
 * Webhook endpoint for processing payment transactions from a Shoper shop.
 *
 * Receives POST requests at `/api/v1/transaction/webhook` when a customer initiates
 * a payment in the shop. The shop identifies itself via the `x-shop-license` header.
 * The request body contains transaction details (order ID, amount, currency, redirect URLs).
 *
 * Authenticated via the webhook firewall ({@see \App\Security\WebhookAuthenticator}).
 * Delegates processing to {@see TransactionService}.
 */
final class TransactionWebhookController extends AbstractController
{
    public function __construct(
        private readonly TransactionService $transactionService,
    ) {
    }

    #[Route('/api/v1/transaction/webhook', name: 'app_api_v1_transaction_webhook', methods: ['POST'])]
    public function createTransaction(Request $request): Response
    {
        try {
            /** @var string $appId */
            $appId = $request->headers->get('x-shop-license');

            /** @var array{
             *      currency_id: string,
             *      currency_value: string,
             *      order_id: string,
             *      payment_data: string,
             *      payment_fail_shop_link: string,
             *      payment_id: string,
             *      payment_success_shop_link: string,
             *      transaction_id: string
             * } $payload
             */
            $payload = json_decode($request->getContent(), true, 512, JSON_THROW_ON_ERROR);

            $this->transactionService->createTransaction(
                shopId: $appId,
                paymentId: $payload['payment_id'],
                payload: $payload,
            );
        } catch (Throwable) {
            return new Response(
                content: 'Error processing transaction webhook.',
                status: Response::HTTP_INTERNAL_SERVER_ERROR,
                headers: ['Content-Type' => 'application/json']
            );
        }

        return new Response('Transaction processed',
            Response::HTTP_CREATED,
            ['Content-Type' => 'application/json']
        );
    }
}
