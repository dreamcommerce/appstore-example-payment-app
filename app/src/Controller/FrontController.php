<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\TransactionService;
use JsonException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Frontend API endpoints for the application's admin panel iframe and checkout transaction URL retrieval.
 *
 * Provides the admin panel view rendered inside the Shoper admin iframe,
 * and the transaction URL endpoint called by a JavaScript script on the shop's checkout page
 * to obtain the payment redirect URL for the "Pay" ("Opłać") button.
 *
 * Authenticated via the webhook firewall ({@see \App\Security\WebhookAuthenticator}) for transaction URL
 * retrieval and via the iframe firewall ({@see \App\Security\IframeAuthenticator}) for the admin panel view.
 * Delegates transaction URL retrieval to {@see TransactionService}.
 */
final class FrontController extends AbstractController
{
    public function __construct(
        private readonly TransactionService $transactionService,
    ) {
    }

    #[Route('/api/v1/front/view', name: 'app_v1_front_view', methods: ['GET'])]
    public function index(): Response
    {
        return $this->render('front/index.html.twig');
    }

    /**
     * @throws JsonException
     */
    #[Route('/api/v1/front/transaction-url', name: 'app_api_v1_front_transaction_url', methods: ['POST'])]
    public function getTransactionUrl(Request $request): Response
    {
        // Retrieve the payment redirect URL that was generated and stored when the transaction
        // webhook was processed (see TransactionWebhookController and TransactionService::createTransaction).
        // This URL is returned to the shop's checkout JavaScript, which places it under the "Pay" ("Opłać")
        // button so the customer can proceed to the payment provider.

        /**
         * @var array{
         *     shop: string,
         *     transactionId: string,
         * } $payload
         */
        $payload = json_decode($request->getContent(), true, 512, JSON_THROW_ON_ERROR);

        $transactionUrl = $this->transactionService->getTransactionUrl(
            shopId: (string) $payload['shop'],
            transactionId: (string) $payload['transactionId'],
        );

        return new JsonResponse(
            data: [
                'transaction_url' => $transactionUrl,
            ],
        );
    }
}
