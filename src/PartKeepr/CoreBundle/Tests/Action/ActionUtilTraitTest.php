<?php

namespace PartKeepr\CoreBundle\Tests\Action;

use PHPUnit\Framework\TestCase;
use PartKeepr\CoreBundle\Action\ActionUtilTrait;
use Symfony\Component\HttpFoundation\Request;

class ActionUtilTraitTest extends TestCase
{
    private function makeConcrete(): object
    {
        return new class {
            use ActionUtilTrait;

            public function callExtractAttributes(Request $request): array
            {
                return $this->extractAttributes($request);
            }

            public function callGetItem(object $dataProvider, object $resourceType, mixed $id): object
            {
                return $this->getItem($dataProvider, $resourceType, $id);
            }
        };
    }

    public function testExtractAttributesReturnsResourceTypeAndFormat(): void
    {
        $sut = $this->makeConcrete();
        $resourceType = new \stdClass();
        $request = new Request();
        $request->attributes->set('_resource_type', $resourceType);
        $request->attributes->set('_api_format', 'json');

        [$rt, $format] = $sut->callExtractAttributes($request);

        $this->assertSame($resourceType, $rt);
        $this->assertSame('json', $format);
    }

    public function testExtractAttributesDefaultsFormatToJsonld(): void
    {
        $sut = $this->makeConcrete();
        $request = new Request();
        $request->attributes->set('_resource_type', new \stdClass());

        [, $format] = $sut->callExtractAttributes($request);

        $this->assertSame('jsonld', $format);
    }

    public function testExtractAttributesReturnsNullWhenResourceTypeMissing(): void
    {
        $sut = $this->makeConcrete();
        [$rt, $format] = $sut->callExtractAttributes(new Request());

        $this->assertNull($rt);
        $this->assertSame('jsonld', $format);
    }

    public function testGetItemReturnsItem(): void
    {
        $sut = $this->makeConcrete();
        $item = new \stdClass();
        $resourceType = new \stdClass();
        $dataProvider = new class($item) {
            public function __construct(private object $item) {}
            public function getItem(object $resourceType, mixed $id): object { return $this->item; }
        };

        $result = $sut->callGetItem($dataProvider, $resourceType, 1);

        $this->assertSame($item, $result);
    }

    public function testGetItemThrowsWhenItemIsNull(): void
    {
        $this->expectException(\Symfony\Component\HttpKernel\Exception\NotFoundHttpException::class);

        $sut = $this->makeConcrete();
        $resourceType = new \stdClass();
        $dataProvider = new class {
            public function getItem(object $resourceType, mixed $id): ?object { return null; }
        };

        $sut->callGetItem($dataProvider, $resourceType, 1);
    }
}
