<?php

namespace PartKeepr\SetupBundle\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

class ImportManufacturersCommand extends Command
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
        $this->setName('partkeepr:setup:import-manufacturers');
        $this->setDescription('Imports the default PartKeepr manufacturers');
    }

    public function execute(InputInterface $input, OutputInterface $output): int
    {
        $return = $this->container->get('partkeepr.setup.manufacturer_service')->importManufacturers();

        $output->writeln(sprintf(
            '%d manufacturers imported, %d existing manufacturers skipped',
            $return['imported'],
            $return['skipped']
        ));

        return Command::SUCCESS;
    }
}
