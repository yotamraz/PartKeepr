<?php

namespace PartKeepr\SetupBundle\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

class ImportFootprintsCommand extends Command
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
        $this->setName('partkeepr:setup:import-footprints');
        $this->setDescription('Imports the default PartKeepr footprints');
    }

    public function execute(InputInterface $input, OutputInterface $output): int
    {
        $return = $this->container->get('partkeepr.setup.footprint_service')->importFootprints();

        $output->writeln(sprintf(
            '%d footprints imported, %d existing footprints skipped',
            $return['imported'],
            $return['skipped']
        ));

        return Command::SUCCESS;
    }
}
