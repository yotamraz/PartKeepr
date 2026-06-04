<?php

namespace PartKeepr\DoctrineReflectionBundle\Annotation;

use Attribute;

/**
 * @Annotation
 * @Target({"PROPERTY"})
 */
#[Attribute(Attribute::TARGET_PROPERTY)]
class VirtualField
{
    public string $type;

    public function __construct(string $type = '')
    {
        $this->type = $type;
    }
}
