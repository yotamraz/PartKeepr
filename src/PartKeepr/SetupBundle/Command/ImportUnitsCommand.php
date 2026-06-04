<?php

namespace PartKeepr\SetupBundle\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

class ImportUnitsCommand extends Command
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
        $this->setName('partkeepr:setup:import-units');
        $this->setDescription('Imports the default PartKeepr units');
        $this->addOption("update", null, InputOption::VALUE_NONE, "Updates existing units");
    }

    public function execute(InputInterface $input, OutputInterface $output): int
    {
        $update = $input->getOption("update");

        $return = $this->container->get('partkeepr.setup.unit_service')->importUnits($update);

        $output->writeln(sprintf(
            '%d units imported, %d existing units skipped',
            $return['imported'],
            $return['skipped']
        ));

        return Command::SUCCESS;
    }
}
