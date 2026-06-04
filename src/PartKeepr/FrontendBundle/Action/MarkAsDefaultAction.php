<?php

namespace PartKeepr\FrontendBundle\Action;

use PartKeepr\CoreBundle\Action\ActionUtilTrait;
use PartKeepr\FrontendBundle\Entity\GridPreset;
use PartKeepr\FrontendBundle\Services\GridPresetService;
use Symfony\Component\HttpFoundation\Request;

class MarkAsDefaultAction
{
    use ActionUtilTrait;

    /**
     * @var object Data provider (was Dunglas\ApiBundle\Model\DataProviderInterface)
     */
    private $dataProvider;

    /**
     * @var GridPresetService
     */
    private $gridPresetService;

    public function __construct(
        $dataProvider,
        GridPresetService $gridPresetService
    ) {
        $this->dataProvider = $dataProvider;
        $this->gridPresetService = $gridPresetService;
    }

    /**
     * Sets the default flag for a grid preset.
     *
     * @param Request $request The request
     * @param int     $id      The ID of the grid preset
     *
     * @throws \RuntimeException
     *
     * @return mixed
     */
    public function __invoke(Request $request, $id)
    {
        list($resourceType) = $this->extractAttributes($request);

        /**
         * @var GridPreset
         */
        $gp = $this->getItem($this->dataProvider, $resourceType, $id);

        $this->gridPresetService->markGridPresetAsDefault($gp);

        return $gp;
    }
}
