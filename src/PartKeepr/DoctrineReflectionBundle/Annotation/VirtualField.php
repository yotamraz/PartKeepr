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
    public string $type = '';

    public function __construct(string|array $type = '')
    {
        if (is_array($type)) {
            $this->type = $type['type'] ?? $type['value'] ?? '';
        } else {
            $this->type = $type;
        }
    }
}
