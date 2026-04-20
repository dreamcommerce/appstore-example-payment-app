<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\RefundService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Throwable;

/**
 * Webhook endpoint for processing payment refunds from a Shoper shop.
 *
 * Receives POST requests at `/api/v1/refund/webhook` when a shop admin initiates
 * a refund for a previously completed transaction. The shop identifies itself
 * via the `x-shop-license` header.
 *
 * Authenticated via the webhook firewall ({@see \App\Security\WebhookAuthenticator}).
 * Delegates processing to {@see RefundService}.
 */
final class RefundWebhookController extends AbstractController
{
    public function __construct(
        private readonly RefundService $refundService,
    ) {
    }

    #[Route('/api/v1/refund/webhook', name: 'app_api_v1_refund_webhook', methods: ['POST'])]
    public function createTransaction(Request $request): Response
    {
        try {
            /** @var string $appId */
            $appId = $request->headers->get('x-shop-license');

            /** @var array{
             *      refund_id: int,
             *      transaction_id: int,
             *      status: string,
             *      currency_id: int,
             *      currency_value: string,
             *      comment: string,
             *      date: string,
             * } $payload
             */
            $payload = json_decode($request->getContent(), true, 512, JSON_THROW_ON_ERROR);

            $this->refundService->createRefund(
                shopId: $appId,
                transactionId: (int) $payload['transaction_id'],
                payload: $payload,
            );
        } catch (Throwable) {
            return new Response(
                content: 'Error processing refund webhook.',
                status: Response::HTTP_INTERNAL_SERVER_ERROR,
                headers: ['Content-Type' => 'application/json']
            );
        }

        return new Response('Refund processed',
            Response::HTTP_CREATED,
            ['Content-Type' => 'application/json']
        );
    }
}
