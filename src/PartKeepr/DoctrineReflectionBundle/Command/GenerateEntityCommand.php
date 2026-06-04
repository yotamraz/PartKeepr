<?php

namespace PartKeepr\DoctrineReflectionBundle\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

class GenerateEntityCommand extends Command
{
    private ContainerInterface $container;

    public function __construct(ContainerInterface $container)
    {
        $this->container = $container;
        parent::__construct();
    }

    public function configure()
    {
        parent::configure();
        $this->setName('generate:extjs:entities');
        $this->setDescription('Generates Sencha ExtJS models');
    }

    public function execute(InputInterface $input, OutputInterface $output): int
    {
        $reflectionService = $this->container->get('doctrine_reflection_service');
        $cacheDir = $this->container->get('kernel')->getRootDir().'/../web/bundles/doctrinereflection/';
        $reflectionService->createCache($cacheDir);

        return Command::SUCCESS;
    }
}
