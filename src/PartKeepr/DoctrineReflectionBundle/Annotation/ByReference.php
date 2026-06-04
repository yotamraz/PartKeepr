<?php

namespace PartKeepr\DoctrineReflectionBundle\Annotation;

use Attribute;

/**
 * Tells the system to pass the association by reference and not by value.
 */
#[Attribute(Attribute::TARGET_PROPERTY)]
final class ByReference
{
}
