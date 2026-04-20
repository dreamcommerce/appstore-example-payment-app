<?php

declare(strict_types=1);

namespace App\Security;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Http\Authenticator\AbstractAuthenticator;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Passport;
use Symfony\Component\Security\Http\Authenticator\Passport\SelfValidatingPassport;

/**
 * Symfony security authenticator for webhook requests from the Shoper App Store.
 *
 * Validates the HMAC signature of incoming webhook requests using {@see HashValidator}.
 * Applied to the webhook firewall, which protects the application lifecycle, transaction,
 * and refund webhook endpoints.
 */
final class WebhookAuthenticator extends AbstractAuthenticator
{
    public function __construct(
        private readonly HashValidator $hashValidator,
    ) {
    }

    public function supports(Request $request): ?bool
    {
        return null;
    }

    public function authenticate(Request $request): Passport
    {
        if (!$this->hashValidator->verifyWebhookRequest($request)) {
            throw new AuthenticationException(message: 'Invalid hash');
        }

        return new SelfValidatingPassport(new UserBadge(userIdentifier: 'app_store_user'));
    }

    public function onAuthenticationSuccess(Request $request, TokenInterface $token, string $firewallName): ?Response
    {
        return null;
    }

    public function onAuthenticationFailure(Request $request, AuthenticationException $exception): ?Response
    {
        return new Response(
            content: $exception->getMessage(),
            status: Response::HTTP_UNAUTHORIZED,
            headers: ['Content-Type' => 'application/json']
        );
    }
}
