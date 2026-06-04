<?php

namespace PartKeepr\CoreBundle\Action;

use Symfony\Component\HttpFoundation\Request;

/**
 * Stub trait replacing Dunglas\ApiBundle\Action\ActionUtilTrait.
 *
 * Provides the extractAttributes() and getItem() methods that action classes
 * rely on. These delegate to request attributes set by the API platform layer.
 */
trait ActionUtilTrait
{
    /**
     * Extracts resource type and format from the request.
     *
     * @param Request $request
     *
     * @return array An array of [resourceType, format]
     */
    protected function extractAttributes(Request $request)
    {
        $resourceType = $request->attributes->get('_resource_type');
        $format = $request->attributes->get('_api_format', 'jsonld');

        if (null === $resourceType) {
            throw new \RuntimeException('The request does not have a _resource_type attribute. Dunglas API Bundle has been removed.');
        }

        return [$resourceType, $format];
    }

    /**
     * Gets an item from a data provider.
     *
     * @param object $dataProvider  The data provider
     * @param object $resourceType  The resource type
     * @param mixed  $id            The item ID
     *
     * @return object The item
     */
    protected function getItem($dataProvider, $resourceType, $id)
    {
        $item = $dataProvider->getItem($resourceType, $id);

        if (null === $item) {
            throw new \Symfony\Component\HttpKernel\Exception\NotFoundHttpException('Item not found.');
        }

        return $item;
    }
}
