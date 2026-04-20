<?php

declare(strict_types=1);

namespace App\Controller;

use App\Enum\ApplicationWebhookType;
use App\Service\ApplicationWebhookResolver;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Throwable;

/**
 * Webhook endpoint for Shoper App Store application lifecycle events.
 *
 * Receives POST/GET requests at `/api/v1/webhook/application` with an `action` parameter
 * that determines the lifecycle event type: install, upgrade, or uninstall.
 * Each action is authenticated via the webhook firewall ({@see \App\Security\WebhookAuthenticator}).
 *
 * This controller delegates business logic to {@see ApplicationWebhookResolver}.
 *
 * @see https://developers.shoper.pl/developers/api/getting-started Shoper API documentation
 */
final class ApplicationWebhookController extends AbstractController
{
    public function __construct(
        private readonly ApplicationWebhookResolver $applicationWebhookResolver,
    ) {
    }

    #[Route('/api/v1/webhook/application', name: 'app_api_v1_webhook_application', methods: ['POST', 'GET'])]
    public function request(Request $request): Response
    {
        return match ($request->request->get('action') ?? '') {
            ApplicationWebhookType::INSTALL->value => $this->install($request),
            ApplicationWebhookType::UPGRADE->value => $this->upgrade($request),
            ApplicationWebhookType::UNINSTALL->value => $this->uninstall($request),
            default => new Response(
                'Incorrect action.',
                Response::HTTP_METHOD_NOT_ALLOWED,
                ['Content-Type' => 'application/json']
            ),
        };
    }

    private function install(Request $request): Response
    {
        try {
            $this->applicationWebhookResolver->install(
                authCode: (string) $request->request->get('auth_code'),
                shopId: (string) $request->request->get('shop'),
                shopUrl: (string) $request->request->get('shop_url'),
                applicationVersion: (int) $request->request->get('application_version'),
            );
        } catch (Throwable $exception) {
            return new Response(
                content: $exception->getMessage(),
                status: Response::HTTP_CONFLICT,
                headers: ['Content-Type' => 'application/json']
            );
        }

        return new Response(status: Response::HTTP_CREATED);
    }

    private function uninstall(Request $request): Response
    {
        try {
            $this->applicationWebhookResolver->uninstall(
                shopId: (string) $request->request->get('shop'),
            );
        } catch (Throwable $exception) {
            return new Response(
                content: $exception->getMessage(),
                status: Response::HTTP_CONFLICT,
                headers: ['Content-Type' => 'application/json']
            );
        }

        return new Response();
    }

    private function upgrade(Request $request): Response
    {
        try {
            $this->applicationWebhookResolver->upgrade(
                shopId: (string) $request->request->get('shop'),
                applicationVersion: (int) $request->request->get('application_version'),
            );
        } catch (Throwable $exception) {
            return new Response(
                content: $exception->getMessage(),
                status: Response::HTTP_CONFLICT,
                headers: ['Content-Type' => 'application/json']
            );
        }

        return new Response();
    }
}
