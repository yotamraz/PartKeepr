<?php

namespace PartKeepr\TipOfTheDayBundle\Action;

use Doctrine\ORM\EntityManager;
use PartKeepr\CoreBundle\Action\ActionUtilTrait;
use PartKeepr\AuthBundle\Services\UserService;
use PartKeepr\TipOfTheDayBundle\Entity\TipOfTheDay;
use PartKeepr\TipOfTheDayBundle\Entity\TipOfTheDayHistory;
use Symfony\Component\HttpFoundation\Request;

class MarkTipReadAction
{
    use ActionUtilTrait;

    /**
     * @var object Data provider (was Dunglas\ApiBundle\Model\DataProviderInterface)
     */
    private $dataProvider;

    /**
     * @var EntityManager
     */
    private $entityManager;

    /**
     * @var UserService
     */
    private $userService;

    public function __construct(
        $dataProvider,
        EntityManager $entityManager,
        UserService $userService
    ) {
        $this->dataProvider = $dataProvider;
        $this->entityManager = $entityManager;
        $this->userService = $userService;
    }

    /**
     * Marks a specific tip as read.
     *
     * @param Request $request The request
     * @param int     $id      The ID of the system notice
     *
     * @throws \RuntimeException
     *
     * @return mixed
     */
    public function __invoke(Request $request, $id)
    {
        list($resourceType) = $this->extractAttributes($request);

        $tip = $this->getItem($this->dataProvider, $resourceType, $id);

        /*
         * @var $tip TipOfTheDay
         */
        $tipOfTheDayHistoryItem = new TipOfTheDayHistory();
        $tipOfTheDayHistoryItem->setUser($this->userService->getUser());
        $tipOfTheDayHistoryItem->setName($tip->getName());

        $this->entityManager->persist($tipOfTheDayHistoryItem);
        $this->entityManager->flush();

        return $tip;
    }
}
