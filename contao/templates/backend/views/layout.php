<?php
/**
 * ---------------------------------------------------------------------------
 * Page layout
 * ---------------------------------------------------------------------------
 * <head>, stylesheets, the page sections (views/partials) and the scripts.
 *
 * @var array $page Set by the Contao backend module (AllinoneaccessibilityModule): domain, name, email, theme
 */

// Contao route of the AJAX actions (src/Controller/AioaAjaxController.php)
$routeUrl = '/contao/skynet-aioa/ajax';

// Data handed to the JavaScript; read by assets/js/core.js
$bootData = [
    'domain'       => $page['domain'],
    'name'         => $page['name'],
    'email'        => $page['email'],
    'iconBase'     => AIOA_ICON_BASE,
    'defaultColor' => AIOA_DEFAULT_COLOR,
    'routeUrl'     => $routeUrl,
    // "Dashboard" / "Renew Plan" buttons: GET, redirects to the dashboard sign-in link
    'dashboardUrl' => $routeUrl . '?action=openDashboard',
    'apiUpdateUrl' => AIOA_API_BASE . 'widget-setting-update-platform',
    'geoApiUrl'    => AIOA_GEO_API,
];

// The bundle's public/ folder, as Contao serves it
$assetBase = '/bundles/contaoallinoneaccessibility';

// URL of a file in the bundle's public/ folder with a version stamp (file modified time),
// so browsers load the latest CSS / JS after an update
$asset = function (string $path) use ($assetBase): string {
    $file = dirname(__DIR__, 4) . '/public/' . $path;
    $version = is_file($file) ? filemtime($file) : 1;
    return $assetBase . '/' . $path . '?v=' . $version;
};

// Stylesheets in cascade order (assets/css)
$styles = [
    'tokens.css',     // colors and sizes, light + dark theme
    'base.css',       // reset, typography, page layout, header
    'components.css', // buttons, cards, fields, toasts, loader
    'banners.css',    // plan notices (free / paid) and the site line
    'settings.css',   // color, widget size, position, icon type / size, save bar
    'tabs.css',       // tabs and the free plan lock overlay
    'paid.css',       // Paid Features tab: links, switches, mobile position
    'score.css',      // Accessibility Score tab
    'responsive.css', // phone overrides
];

// Scripts in dependency order (assets/js). All are deferred, so they run in
// this order once the HTML has been parsed.
$scripts = [
    'core.js',            // namespace, config, state, helpers, API calls
    'ui.js',              // toasts, busy buttons, view switching
    'theme.js',           // light / dark toggle
    'tabs.js',            // Appearance Design / Paid Features / Accessibility Score tabs, order and locks by plan
    'plan.js',            // free / paid notices, site line, tabs for the plan
    'paid-features.js',   // Paid Features tab: links, switches, widget position for mobile
    'score.js',           // Accessibility Score tab (scan results)
    'settings-form.js',   // read and fill the settings form, color picker
    'save.js',            // "Save Changes"
    'dashboard.js',       // paid plan "Dashboard" button (sign-in link from check-website)
    'app.js',             // loads the website (registers it once when new) and starts the page
];
?>
<!doctype html>
<html lang="en"<?php echo $page['theme'] ? ' data-theme="' . e($page['theme']) . '"' : ''; ?>>

<head>
  <meta charset="utf-8">
  <meta name="robots" content="noindex, nofollow">
  <meta name="googlebot" content="noindex, nofollow">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="All in One Accessibility widget settings" />
  <title>All in One Accessibility Settings</title>

  <!-- Applies the saved light / dark choice before the first paint (no flash) -->
  <script src="<?php echo e($asset('js/theme-init.js')); ?>"></script>

<?php foreach ($styles as $style) : ?>
  <link rel="stylesheet" href="<?php echo e($asset('css/' . $style)); ?>">
<?php endforeach; ?>
</head>

<body>

  <div class="aioa-page">

    <?php require __DIR__ . '/partials/header.php'; ?>

    <main>
      <?php require __DIR__ . '/partials/status.php'; ?>

      <!-- Settings (shown once loading has finished) -->
      <div id="settings_block" hidden>
        <?php require __DIR__ . '/partials/upgrade-banner.php'; ?>
        <?php require __DIR__ . '/partials/paid-banner.php'; ?>
        <?php require __DIR__ . '/partials/site-strip.php'; ?>
        <?php require __DIR__ . '/partials/settings-form.php'; ?>
      </div>
    </main>
  </div>

  <!-- Toast notifications (assets/js/ui.js) -->
  <div class="aioa-toasts" id="toasts" aria-live="polite"></div>

  <!-- Boot data for the scripts -->
  <script id="aioa-boot" type="application/json"><?php echo json_encode($bootData, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES); ?></script>

<?php foreach ($scripts as $script) : ?>
  <script src="<?php echo e($asset('js/' . $script)); ?>" defer></script>
<?php endforeach; ?>

</body>

</html>
