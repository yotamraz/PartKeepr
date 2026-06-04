<?php

namespace PartKeepr\CoreBundle\Command;

use Gedmo\Tree\Entity\Repository\NestedTreeRepository;
use PartKeepr\CategoryBundle\Entity\CategoryPathInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

class UpdateCategoryPathCommand extends Command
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
        $this->setName('partkeepr:update-category-paths');
        $this->setDescription('Updates the category paths for all category trees');
    }

    public function execute(InputInterface $input, OutputInterface $output): int
    {
        $entities = [
            'PartKeepr\FootprintBundle\Entity\FootprintCategory',
            'PartKeepr\PartBundle\Entity\PartCategory',
            'PartKeepr\StorageLocationBundle\Entity\StorageLocationCategory',
        ];

        foreach ($entities as $entity) {
            $this->regenerateCategoryPaths($entity);
        }

        return Command::SUCCESS;
    }

    public function regenerateCategoryPaths($entity)
    {
        $repository = $this->container->get('doctrine.orm.default_entity_manager')->getRepository($entity);

        /*
         * @var $repository NestedTreeRepository
         */
        $rootNodes = $repository->getRootNodes();

        $pathSeparator = $this->container->getParameter('partkeepr.category.path_separator');

        foreach ($rootNodes as $rootNode) {
            /*
             * @var $rootNode CategoryPathInterface
             */
            $rootNode->setCategoryPath(uniqid());
        }

        $this->container->get('doctrine.orm.default_entity_manager')->flush();

        foreach ($rootNodes as $rootNode) {
            $rootNode->setCategoryPath($rootNode->generateCategoryPath($pathSeparator));
        }

        $this->container->get('doctrine.orm.default_entity_manager')->flush();
    }
}
