<?php

namespace PartKeepr\StatisticBundle\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

class CreateStatisticSnapshotCommand extends Command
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
        $this->setName('partkeepr:cron:create-statistic-snapshot');
        $this->setDescription('Creates a statistic snapshot');
    }

    public function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->container->get('partkeepr.statistic.service')->createStatisticSnapshot();
        $this->container->get('partkeepr.cronlogger_service')->markCronRun('partkeepr:cron:create-statistic-snapshot');

        return Command::SUCCESS;
    }
}
