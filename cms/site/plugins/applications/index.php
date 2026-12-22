<?php

/**
 * Applications Plugin
 *
 * Exposes Utils::isOpenToApplications() to blueprint queries as
 * `page.isOpenToApplications`, so the Panel tells a closed job offer or
 * mission apart by the very rule the frontend payloads are built with.
 *
 * @author    Octoplus Solutions
 * @license   Proprietary - All rights reserved. Not free for use.
 * @version   1.0.0
 */

Kirby::plugin('oplus/applications', [
    'pageMethods' => [
        'isOpenToApplications' => function (): bool {
            require_once kirby()->root('index') . '/utils/Utils.php';

            return Utils::isOpenToApplications($this);
        },
    ],
]);
