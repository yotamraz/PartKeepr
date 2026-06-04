<?php

namespace PartKeepr\ApiDocBundle\Extractor;

use Nelmio\ApiDocBundle\Annotation\ApiDoc;
use Symfony\Component\Routing\Route;

/**
 * Stub for NelmioApiDocBundle 4.x compatibility.
 *
 * The parent class \Nelmio\ApiDocBundle\Extractor\ApiDocExtractor no longer
 * exists in NelmioApiDocBundle 4.x, so this class is now standalone.
 */
class ApiDocExtractor
{
    /**
     * Parses annotations for a given method, and adds new information to the given ApiDoc
     * annotation. Useful to extract information from the FOSRestBundle annotations.
     *
     * This method has been adjusted so that it can read annotations from the parent class.
     *
     * @param ApiDoc            $annotation
     * @param Route             $route
     * @param \ReflectionMethod $method
     */
    protected function parseAnnotations(ApiDoc $annotation, Route $route, \ReflectionMethod $method)
    {
        // Stub: no-op for NelmioApiDocBundle 4.x compatibility
    }
}
