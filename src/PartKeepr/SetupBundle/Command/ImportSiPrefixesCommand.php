<?php

namespace PartKeepr\SetupBundle\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

class ImportSiPrefixesCommand extends Command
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
        $this->setName('partkeepr:setup:import-si-prefixes');
        $this->setDescription('Imports or updates the default PartKeepr si prefixes');
    }

    public function execute(InputInterface $input, OutputInterface $output): int
    {
        $return = $this->container->get('partkeepr.setup.si_prefix_service')->importSiPrefixes();

        $output->writeln(sprintf(
            '%d SI prefixes imported, %d existing SI Prefixes updated',
            $return['imported'],
            $return['updated']
        ));

        return Command::SUCCESS;
    }
}
