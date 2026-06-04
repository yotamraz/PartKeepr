<?php

namespace PartKeepr\CronLoggerBundle\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

class RunCronsCommand extends Command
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
        $this->setName('partkeepr:cron:run');
        $this->setDescription('Runs all cron jobs');
    }

    public function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->container->get('partkeepr.cronlogger_service')->runCrons();

        return Command::SUCCESS;
    }
}
