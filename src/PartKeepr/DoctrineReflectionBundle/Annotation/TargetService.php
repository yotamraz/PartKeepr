<?php

namespace PartKeepr\DoctrineReflectionBundle\Annotation;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS)]
final class TargetService
{
    public string $uri;

    public function __construct(string $uri = '')
    {
        $this->uri = $uri;
    }
}
