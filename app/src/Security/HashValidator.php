<?php

declare(strict_types=1);

namespace App\Security;

use Symfony\Component\HttpFoundation\Request;

/**
 * Validates HMAC signatures for incoming Shoper App Store requests.
 *
 * Shoper signs every webhook and iframe request with cryptographic hashes
 * to prevent tampering. This class implements the verification algorithms
 * for both webhook requests (SHA1 over SHA512-HMAC key) and iframe requests (HMAC-SHA512).
 *
 * Used by {@see WebhookAuthenticator} and {@see IframeAuthenticator} in the Symfony security layer.
 *
 * @see https://developers.shoper.pl/developers/api/getting-started Shoper API documentation
 */
final readonly class HashValidator
{
    /**
     * @param string $applicationAppStoreSecret Application secret from the Shoper App Store developer panel
     * @param string $webhookSecret             Webhook-specific secret configured for this application
     */
    public function __construct(
        private string $applicationAppStoreSecret,
        private string $webhookSecret,
    ) {
    }

    /**
     * Verifies the HMAC signature of an incoming webhook request.
     *
     * Algorithm:
     *   1. Compute HMAC-SHA512 key from: {x-shop-license}:{webhookSecret} using appStoreSecret
     *   2. Compute SHA1 hash of: {x-webhook-id}:{hmac-key}:{request-body}
     *   3. Compare with the x-webhook-sha1 header
     *
     * @return bool True if the hash is INVALID (signature mismatch), false if valid
     */
    public function verifyWebhookRequest(Request $request): bool
    {
        $requestHash = $request->headers->get('x-webhook-sha1');
        $xWebhookId = $request->headers->get('x-webhook-id');
        $xShopLicense = $request->headers->get('x-shop-license');

        $key = hash_hmac('sha512', $xShopLicense . ':' . $this->webhookSecret, $this->applicationAppStoreSecret);
        $json = $request->getContent();

        $hash = sha1($xWebhookId . ':' . $key . ':' . $json);

        return $requestHash !== $hash;
    }

    /**
     * Verifies the HMAC signature of an incoming iframe (admin panel) request.
     *
     * The Shoper admin panel appends query parameters (admin-id, admin-name, place, shop, timestamp)
     * along with an `admin-hash` computed as HMAC-SHA512 of the sorted key=value pairs.
     *
     * @return bool True if the hash is INVALID (signature mismatch), false if valid
     */
    public function verifyApplicationIframeRequest(Request $request): bool
    {
        $query = $request->query->all();

        $parameters = [
            'admin-id' => $query['admin-id'],
            'admin-name' => $query['admin-name'],
            'place' => $query['place'],
            'shop' => $query['shop'],
            'timestamp' => $query['timestamp'],
        ];

        return $this->verifyHash($parameters, (string) $query['admin-hash']);
    }

    /**
     * Computes HMAC-SHA512 of sorted key=value pairs and compares with the expected hash.
     *
     * @param array<string, mixed> $query     Sorted key=value pairs
     * @param string               $queryHash Expected hash
     *
     * @return bool True if the hash is INVALID, false if valid
     */
    private function verifyHash(array $query, string $queryHash): bool
    {
        ksort($query);

        $parameters = [];
        foreach ($query as $key => $value) {
            $parameters[] = $key . '=' . $value;
        }

        $parametersString = implode('&', $parameters);

        return $queryHash !== hash_hmac('sha512', $parametersString, $this->applicationAppStoreSecret);
    }
}
