<?php

namespace Skynettechnologies\ContaoAllinoneaccessibility\Controller;

use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * All in One Accessibility - AJAX router (Contao version of route.php)
 *
 * The settings page calls it with fetch():  POST /contao/skynet-aioa/ajax?action=<name>
 * Every response is JSON.
 *
 *   fetchWidgetSettings  Load settings ({"not_registered": true} for a new website; never registers)
 *   registerDomain       Register the free widget for a new website (once), with no_required_eu
 *   fetchScanDetails     Accessibility Score tab: scan results of a domain (paid plans)
 *
 * One GET action, opened in a new tab by the "Dashboard" / "Renew Plan" buttons (js/dashboard.js):
 *
 *   openDashboard        GET /contao/skynet-aioa/ajax?action=openDashboard&url=<domain>: redirects (302)
 *                        to the dashboard sign-in link (manage_domain from check-website), or shows a
 *                        short error page. The link never reaches the page's JavaScript.
 */
class AioaAjaxController
{
    #[Route(
        '/contao/skynet-aioa/ajax',
        name: 'skynet_aioa_ajax',
        methods: ['GET', 'POST']
    )]
    public function ajax(Request $request): Response
    {
        require_once dirname(__DIR__, 2) . '/contao/templates/backend/app/SkynetWidget.php';

        $action = $request->query->get('action', 'default');

        if ($action === 'openDashboard' && $request->isMethod('GET')) {
            return $this->openDashboard($request);
        }

        // Every other action: only POST requests are accepted
        if (!$request->isMethod('POST')) {
            return $this->json(['error' => 'Method Not Allowed.'], Response::HTTP_METHOD_NOT_ALLOWED);
        }

        $postData = $request->request->all();

        switch ($action) {
            case 'fetchWidgetSettings':
                $result = \SkynetWidget::fetchWidgetSettings($postData);
                break;

            case 'registerDomain':
                $result = \SkynetWidget::registerDomain($postData);
                break;

            case 'fetchScanDetails':
                $result = \SkynetWidget::getScanDetails($postData);
                break;

            // Removed: the Dashboard button opens GET openDashboard. An out-of-date page that still
            // asks for the link gets a clear message instead of "Unknown action".
            case 'getDashboardLink':
                $result = json_encode(['error' => 'This page is out of date. Reload it (Ctrl+F5, or Cmd+Shift+R on a Mac), then click Dashboard again.']);
                break;

            default:
                $result = json_encode(['error' => 'Unknown action.']);
                break;
        }

        return new Response(
            $result,
            Response::HTTP_OK,
            ['Content-Type' => 'application/json; charset=utf-8']
        );
    }

    /**
     * "Dashboard" / "Renew Plan": redirect the new tab to the dashboard sign-in link,
     * or show a short error page there.
     */
    private function openDashboard(Request $request): Response
    {
        $result = \SkynetWidget::dashboardRedirect([
            'url' => (string) $request->query->get('url', ''),
        ]);

        if (isset($result['location'])) {
            $response = new RedirectResponse($result['location'], Response::HTTP_FOUND);
        } else {
            $response = new Response(
                $this->dashboardErrorPage($result['error']),
                $result['status'],
                ['Content-Type' => 'text/html; charset=utf-8']
            );
        }

        $response->headers->set('Cache-Control', 'no-store');
        $response->headers->set('Referrer-Policy', 'no-referrer');

        return $response;
    }

    private function json(array $data, int $status): Response
    {
        return new Response(
            json_encode($data),
            $status,
            ['Content-Type' => 'application/json; charset=utf-8']
        );
    }

    /**
     * Error page of the "Dashboard" tab, when there is no sign-in link to redirect to.
     */
    private function dashboardErrorPage(string $message): string
    {
        $text = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');

        return <<<HTML
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>Could not open the dashboard</title>
<style>
  body { margin: 0; padding: 16px; min-height: 90vh; display: grid; place-items: center; font-family: system-ui, sans-serif; color: #1f1d2b; background: #fff; }
  main { max-width: 32rem; text-align: center; }
  h1 { font-size: 1.25rem; color: #420083; }
  @media (prefers-color-scheme: dark) { body { color: #ece9f5; background: #16141f; } h1 { color: #c9b5ff; } }
</style>
</head>
<body>
<main>
  <h1>Could not open the dashboard</h1>
  <p>{$text}</p>
  <p>Close this tab and click <strong>Dashboard</strong> on the settings page again.</p>
</main>
</body>
</html>
HTML;
    }
}
