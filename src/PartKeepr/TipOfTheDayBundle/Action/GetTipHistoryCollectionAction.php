<?php

namespace PartKeepr\TipOfTheDayBundle\Action;

use PartKeepr\CoreBundle\Action\ActionUtilTrait;
use PartKeepr\AuthBundle\Services\UserService;
use PartKeepr\TipOfTheDayBundle\Entity\TipOfTheDayHistory;
use Symfony\Component\HttpFoundation\Request;

class GetTipHistoryCollectionAction
{
    use ActionUtilTrait;

    /**
     * @var object Data provider (was Dunglas\ApiBundle\Model\DataProviderInterface)
     */
    private $dataProvider;

    /**
     * @var UserService
     */
    private $userService;

    public function __construct($dataProvider, UserService $userService)
    {
        $this->dataProvider = $dataProvider;
        $this->userService = $userService;
    }

    /**
     * Retrieves a filtered tip of the day history list. Filters by the currently logged in user by default.
     *
     * @param Request $request
     *
     * @throws \RuntimeException
     *
     * @return array
     */
    public function __invoke(Request $request)
    {
        list($resourceType) = $this->extractAttributes($request);

        $collection = $this->dataProvider->getCollection($resourceType);
        $user = $this->userService->getUser();

        $resultCollection = [];

        foreach ($collection as $item) {
            /**
             * @var TipOfTheDayHistory
             */
            if ($item->getUser() == $user) {
                $resultCollection[] = $item;
            }
        }

        return $resultCollection;
    }
}
