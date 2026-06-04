<?php

namespace PartKeepr\DoctrineReflectionBundle\Annotation;

use Attribute;

#[Attribute(Attribute::TARGET_PROPERTY)]
final class VirtualField
{
    public string $type;

    public function __construct(string $type = '')
    {
        $this->type = $type;
    }
}
