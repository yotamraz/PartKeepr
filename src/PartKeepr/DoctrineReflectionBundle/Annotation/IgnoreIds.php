<?php

namespace PartKeepr\DoctrineReflectionBundle\Annotation;

use Attribute;

/**
 * @Annotation
 * @Target({"CLASS"})
 */
#[Attribute(Attribute::TARGET_CLASS)]
class IgnoreIds
{
}
