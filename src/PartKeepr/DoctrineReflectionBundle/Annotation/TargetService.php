<?php

namespace PartKeepr\DoctrineReflectionBundle\Annotation;

use Attribute;

/**
 * @Annotation
 * @Target({"CLASS"})
 */
#[Attribute(Attribute::TARGET_CLASS)]
class TargetService
{
    public string $uri = '';

    /**
     * @param string|array $uri
     */
    public function __construct(string|array $uri = '')
    {
        if (is_array($uri)) {
            $this->uri = $uri['uri'] ?? $uri['value'] ?? '';
        } else {
            $this->uri = $uri;
        }
    }
}
