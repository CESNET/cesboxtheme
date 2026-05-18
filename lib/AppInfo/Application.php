<?php

/**
 * SPDX-FileCopyrightText: 2026 CESNET
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

declare(strict_types=1);

namespace OCA\CesBoxTheme\AppInfo;

use OCP\AppFramework\App;
use OCP\AppFramework\Bootstrap\IBootContext;
use OCP\AppFramework\Bootstrap\IBootstrap;
use OCP\AppFramework\Bootstrap\IRegistrationContext;

class Application extends App implements IBootstrap {
    public const APP_ID = 'cesboxtheme';

    /** @psalm-suppress PossiblyUnusedMethod */
    public function __construct() {
        parent::__construct(self::APP_ID);
    }

    public function register(IRegistrationContext $context): void {
    }

    public function boot(IBootContext $context): void {
        // Inject CESNET theming CSS on every page (login + logged-in)
        \OCP\Util::addStyle(self::APP_ID, 'theme');
        \OCP\Util::addStyle(self::APP_ID, 'overrides');
    }
}
