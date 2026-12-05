<?php

namespace Skynettechnologies\ContaoAllinoneaccessibility\EventListener;

use Contao\CoreBundle\Routing\ScopeMatcher;
use Symfony\Component\HttpKernel\Event\ResponseEvent;

class AddFrontendAssetsListener
{
    public function __construct(
        private readonly ScopeMatcher $scopeMatcher
    ) {
    }

    public function __invoke(ResponseEvent $event): void
    {
        error_log('AIOA: kernel.response listener executed');

        if (!$event->isMainRequest()) {
            error_log('AIOA: Not main request');
            return;
        }

        if (!$this->scopeMatcher->isFrontendMainRequest($event)) {
            error_log('AIOA: Not frontend request');
            return;
        }

        error_log('AIOA: Frontend request confirmed');

        $response = $event->getResponse();

        if (!$response->isSuccessful()) {
            error_log('AIOA: Response not successful');
            return;
        }

        $html = $response->getContent();

        if (!is_string($html)) {
            error_log('AIOA: Response content is not a string');
            return;
        }

        if (stripos($html, '</body>') === false) {
            error_log('AIOA: Closing body tag not found');
            return;
        }

        $scriptUrl = $event->getRequest()->getBasePath()
            . '/bundles/contaoallinoneaccessibility/js/widget.js';

        if (str_contains($html, $scriptUrl)) {
            error_log('AIOA: Script already exists');
            return;
        }

        $script = sprintf(
            '<script src="%s" defer></script>',
            htmlspecialchars($scriptUrl, ENT_QUOTES, 'UTF-8')
        );

        $html = preg_replace(
            '~</body>~i',
            $script . '</body>',
            $html,
            1
        );

        $response->setContent($html);

        error_log('AIOA: Widget script successfully injected');
    }
}
