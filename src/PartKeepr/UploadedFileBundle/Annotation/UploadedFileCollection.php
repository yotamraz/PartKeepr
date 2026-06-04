<?php

namespace PartKeepr\UploadedFileBundle\Annotation;

use Attribute;

/**
 * Use this annotation on any property to replace any temporary images with their concrete implementation.
 */
#[Attribute(Attribute::TARGET_PROPERTY)]
final class UploadedFileCollection
{
}
