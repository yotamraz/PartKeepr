<?php

namespace PartKeepr\TipOfTheDayBundle\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

class SyncTipsCommand extends Command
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
        $this
            ->setName('partkeepr:cron:synctips')
            ->setDescription('Synchronizes the tips from the PartKeepr website');
    }

    public function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->container->get('partkeepr.tip_of_the_day_service')->syncTips();
        $this->container->get('partkeepr.cronlogger_service')->markCronRun('partkeepr:cron:synctips');

        return Command::SUCCESS;
    }
}
