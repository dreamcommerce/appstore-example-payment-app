<?php

declare(strict_types=1);

namespace App\Service;

/**
 * Handles Shoper App Store application lifecycle webhooks: install, uninstall, and upgrade.
 *
 * This service is called by {@see \App\Controller\ApplicationWebhookController} when the Shoper App Store
 * sends a webhook notification about a shop installing, uninstalling, or upgrading the application.
 *
 * The install flow in the production reference project follows an event-driven pattern:
 *   1. InstallShopHandler — persists the shop entity
 *   2. GetAccessToken subscriber — exchanges the auth code for an OAuth token
 *   3. SynchronizeMetaFields subscriber — syncs metafield definitions and values
 *
 * In this simplified template, all steps are handled sequentially within each method.
 *
 * @see https://developers.shoper.pl/developers/api/getting-started Shoper REST API documentation
 */
final readonly class ApplicationWebhookResolver
{
    /**
     * Handles the "install" webhook — triggered when a shop installs the application.
     *
     * @param string $authCode           One-time authorization code provided by Shoper, used to obtain an OAuth access token
     * @param string $shopId             Unique identifier of the shop (license ID) in the Shoper App Store
     * @param string $shopUrl            Base URL of the shop (e.g. "https://my-shop.shoper.pl")
     * @param int    $applicationVersion Version number of the installed application
     */
    public function install(
        string $authCode,
        string $shopId,
        string $shopUrl,
        int $applicationVersion,
    ): void {
        // Step 1: Create and persist a new shop entity with the provided identification data
        //         (shopId, shopUrl, applicationVersion). If the shop already exists (re-install),
        //         update the auth code and mark it as installed again.

        // Step 2: Exchange the authorization code for an OAuth access token.
        //         POST {shopUrl}/webapi/rest/oauth/token
        //         Body: grant_type=authorization_code&code={authCode}&client_id={appId}&client_secret={appSecret}
        //         Response contains: access_token, refresh_token, expires_in.
        //         Persist the token in the database — it is required for all subsequent API calls to this shop.

        // Step 3: Synchronize metafield definitions from the shop.
        //         GET {shopUrl}/webapi/rest/metafields/system?limit=200
        //         This retrieves the system-level metafield schema (names, types, namespaces)
        //         that the application needs to store payment-related data in the shop.

        // Step 4: Synchronize metafield values.
        //         GET {shopUrl}/webapi/rest/metafield-values?limit=200
        //         This retrieves the current metafield values. Persist both definitions and values
        //         in the database for later use when creating payments.
    }

    /**
     * Handles the "uninstall" webhook — triggered when a shop uninstalls the application.
     *
     * @param string $shopId Unique identifier of the shop (license ID) in the Shoper App Store
     */
    public function uninstall(
        string $shopId,
    ): void {
        // Mark the shop as uninstalled in the database (soft delete).
        // Do not remove the shop record entirely — it may be re-installed later,
        // and historical transaction data should be preserved.
    }

    /**
     * Handles the "upgrade" webhook — triggered when a shop upgrades to a newer application version.
     *
     * @param string $shopId             Unique identifier of the shop (license ID) in the Shoper App Store
     * @param int    $applicationVersion New version number of the application after the upgrade
     */
    public function upgrade(
        string $shopId,
        int $applicationVersion,
    ): void {
        // Step 1: Update the application version for this shop in the database.

        // Step 2: Re-synchronize metafield definitions and values (same as install Steps 3–4).
        //         This ensures that any new metafields introduced in the new application version
        //         are properly registered in the shop.
        //         GET {shopUrl}/webapi/rest/metafields/system?limit=200
        //         GET {shopUrl}/webapi/rest/metafield-values?limit=200
    }
}
