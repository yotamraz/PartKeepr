<?php

namespace PartKeepr\SetupBundle\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

class SetupDefaultPartUnitCommand extends Command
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
        $this->setName('partkeepr:setup:part-unit');
        $this->setDescription('Sets up the default part unit');
    }

    public function execute(InputInterface $input, OutputInterface $output): int
    {
        $return = $this->container->get('partkeepr.setup.part_unit_service')->setupDefaultPartUnit();

        if ($return) {
            $output->writeln('Default part unit created');
        } else {
            $output->writeln('Default part unit not created as it already exists');
        }

        return Command::SUCCESS;
    }
}
