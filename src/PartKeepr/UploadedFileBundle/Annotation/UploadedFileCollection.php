<?php

namespace PartKeepr\UploadedFileBundle\Annotation;

use Attribute;

/**
 * Use this annotation on any property to replace any temporary images with their concrete implementation.
 *
 * @Annotation
 * @Target({"PROPERTY"})
 */
#[Attribute(Attribute::TARGET_PROPERTY)]
class UploadedFileCollection
{
}
