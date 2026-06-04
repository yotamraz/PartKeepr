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
    public string $target = '';

    public function __construct(string|array $target = '')
    {
        if (is_array($target)) {
            $this->target = $target['target'] ?? $target['value'] ?? '';
        } else {
            $this->target = $target;
        }
    }
}
