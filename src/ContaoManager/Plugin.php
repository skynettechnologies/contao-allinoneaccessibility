<?php

namespace Skynettechnologies\ContaoAllinoneaccessibility\ContaoManager;

use Contao\ManagerPlugin\Bundle\BundlePluginInterface;
use Contao\ManagerPlugin\Bundle\Config\BundleConfig;
use Contao\ManagerPlugin\Bundle\Parser\ParserInterface;
use Contao\CoreBundle\ContaoCoreBundle;
use Contao\ManagerPlugin\Routing\RoutingPluginInterface;
use Symfony\Component\Config\Loader\LoaderResolverInterface;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\Routing\RouteCollection;

use Skynettechnologies\ContaoAllinoneaccessibility\ContaoAllinoneaccessibilityBundle;

class Plugin implements BundlePluginInterface, RoutingPluginInterface
{
    public function getBundles(ParserInterface $parser): array
    {
        return [
            BundleConfig::create(ContaoAllinoneaccessibilityBundle::class)
                ->setLoadAfter([ContaoCoreBundle::class]),
        ];
    }

    public function getRouteCollection(
        LoaderResolverInterface $resolver,
        KernelInterface $kernel
    ): ?RouteCollection {
        $controllerPath = __DIR__ . '/../Controller';

        return $resolver
            ->resolve($controllerPath, 'attribute')
            ->load($controllerPath);
    }
}
