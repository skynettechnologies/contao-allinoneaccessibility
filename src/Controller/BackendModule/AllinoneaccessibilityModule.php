<?php

namespace Skynettechnologies\ContaoAllinoneaccessibility\Controller\BackendModule;

use Contao\BackendModule;
use Contao\System;
use Contao\BackendUser;

class AllinoneaccessibilityModule extends BackendModule
{
    protected $strTemplate = 'be_skynet_allinoneaccessibility';

  protected function compile(): void
{
    $pluginDir = dirname(__DIR__, 3);

    require_once $pluginDir . '/contao/templates/backend/app/config.php';
    require_once $pluginDir . '/contao/templates/backend/app/helpers.php';

    $request = aioa_request($_GET);
    // Get currently logged-in Contao backend user
        $backendUser = BackendUser::getInstance();

        $username = $backendUser->username ?? '';
        $email    = $backendUser->email ?? '';

        // Fetch domain
        $domain = $_SERVER['HTTP_HOST'] ?? '';

      
    $page = [
        'domain' => $request['url'] ?? ($_SERVER['HTTP_HOST'] ?? ''),
        'name'   => $username,
        'email'  => $email,
        // No forced theme: theme-init.js / theme.js follow Contao's own light / dark setting
        'theme'  => '',
    ];

    ob_start();

    require $pluginDir . '/contao/templates/backend/views/layout.php';

    $html = ob_get_clean();

    $this->Template->title = 'All in One Accessibility';
    $this->Template->layoutHtml = $html;
}
}
