<?php

namespace PartKeepr\DoctrineReflectionBundle\Annotation;

use Attribute;

/**
 * Defines a virtual one to many association, that is, an association which
 * is not persisted into the database.
 *
 * @Annotation
 * @Target({"PROPERTY"})
 */
#[Attribute(Attribute::TARGET_PROPERTY)]
class VirtualOneToMany
{
    public string $target;

    public function __construct(string $target = '')
    {
        $this->target = $target;
    }
}
