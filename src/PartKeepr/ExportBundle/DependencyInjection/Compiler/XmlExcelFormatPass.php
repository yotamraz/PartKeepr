<?php

namespace PartKeepr\ExportBundle\DependencyInjection\Compiler;

use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;

class XmlExcelFormatPass implements CompilerPassInterface
{
    public function process(ContainerBuilder $container)
    {
        if ($container->hasDefinition('api.format_negotiator')) {
            $container->getDefinition('api.format_negotiator')->addMethodCall('registerFormat', [
                'xlsx', ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'], true,
            ]);
        }
    }
}
