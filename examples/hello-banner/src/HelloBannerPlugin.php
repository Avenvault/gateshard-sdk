<?php
declare(strict_types=1);

namespace GateshardExamples\HelloBanner;

use App\Core\Router\Router;
use Gateshard\SDK\HookManager;
use Gateshard\SDK\PluginInterface;

final class HelloBannerPlugin implements PluginInterface
{
    public function boot(HookManager $hooks, Router $router): void
    {
        // 1. Inject HTML right after <body> on every page (zero template edits needed)
        $hooks->on('document.body_start', static function (): void {
            echo '<div style="background:#111827;color:#f9fafb;text-align:center;padding:0.6rem 1rem;font-size:0.875rem;">';
            echo '<strong>HelloBannerPlugin active!</strong> Visit <a href="/hello-plugin" style="color:#60a5fa;text-decoration:underline;">/hello-plugin</a>.';
            echo '</div>';
        });

        // 2. Inject custom meta/styles right before </head>
        $hooks->on('document.head', static function (): void {
            echo '<meta name="gateshard-plugin" content="hello-banner">';
        });

        // 3. Filter template variables before a specific page renders
        $hooks->addFilter('template.params.rules', static function (array $params): array {
            $params['pluginNotice'] = 'Modified dynamically by HelloBannerPlugin.';
            return $params;
        });
    }
}