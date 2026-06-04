<?php

namespace PartKeepr\CoreBundle\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

class CheckForUpdatesCommand extends Command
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
        $this->setName('partkeepr:cron:versioncheck');
        $this->setDescription('Checks for PartKeepr updates');
    }

    public function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->container->get('partkeepr.versionservice')->doVersionCheck();
        $this->container->get('partkeepr.cronlogger_service')->markCronRun('partkeepr:cron:versioncheck');

        return Command::SUCCESS;
    }
}
