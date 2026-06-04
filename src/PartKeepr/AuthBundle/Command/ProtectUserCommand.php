<?php

namespace PartKeepr\AuthBundle\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

class ProtectUserCommand extends Command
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
        $this->setName('partkeepr:user:protect');
        $this->setDescription('Protects a given user against changes');
        $this->addArgument('username', InputArgument::REQUIRED, 'The username to protect against changes');
    }

    public function execute(InputInterface $input, OutputInterface $output): int
    {
        $userService = $this->container->get('partkeepr.userservice');

        $fosUser = $this->container->get('fos_user.user_manager')->findUserByUsername(
            $input->getArgument('username')
        );

        if ($fosUser === null) {
            $output->writeln(sprintf('User %s not found', $input->getArgument('username')));
        } else {
            $user = $userService->getProxyUser($fosUser->getUsername(), $userService->getBuiltinProvider(), true);
            $userService->protect($user);
            $output->writeln(sprintf('User %s protected against changes', $input->getArgument('username')));
        }

        return Command::SUCCESS;
    }
}
