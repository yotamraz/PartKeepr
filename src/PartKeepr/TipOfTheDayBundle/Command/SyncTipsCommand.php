<?php

namespace PartKeepr\TipOfTheDayBundle\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

class SyncTipsCommand extends Command
{
    private ?ContainerInterface $container;

    public function __construct(?ContainerInterface $container = null)
    {
        $this->container = $container;
        parent::__construct();
    }

    protected function configure()
    {
        $this
            ->setName('partkeepr:cron:synctips')
            ->setDescription('Synchronizes the tips from the PartKeepr website');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->container->get('partkeepr.tip_of_the_day_service')->syncTips();
        $this->container->get('partkeepr.cronlogger_service')->markCronRun('partkeepr:cron:synctips');

        return Command::SUCCESS;
    }
}
