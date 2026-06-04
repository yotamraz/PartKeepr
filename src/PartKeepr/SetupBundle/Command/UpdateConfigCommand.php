<?php

namespace PartKeepr\SetupBundle\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

class UpdateConfigCommand extends Command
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
        $this->setName('partkeepr:setup:update-config');
        $this->setDescription('Updates the PartKeepr configuration with all required config parameters');
    }

    public function execute(InputInterface $input, OutputInterface $output): int
    {
        $configService = $this->container->get('partkeepr.setup.config_service');
        $config = $configService->configParser();
        $configOutput = $configService->getConfig($config);

        file_put_contents($configService->getConfigPath(false), $configOutput);
        $output->writeln('Config updated');

        return Command::SUCCESS;
    }
}
