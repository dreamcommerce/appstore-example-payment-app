<?php

declare(strict_types=1);

namespace App\Enum;

/**
 * Application lifecycle event types received from the Shoper App Store.
 *
 * These values correspond to the `action` parameter in webhook requests
 * sent to the application webhook endpoint.
 *
 * @see \App\Controller\ApplicationWebhookController
 */
enum ApplicationWebhookType: string
{
    case INSTALL = 'install';

    case UPGRADE = 'upgrade';

    case UNINSTALL = 'uninstall';
}
