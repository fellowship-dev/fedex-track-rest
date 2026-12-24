<?php

namespace EonFoundry\FedEx\Tests;

use EonFoundry\FedEx\TrackService\ComplexType;
use EonFoundry\FedEx\TrackService\SimpleType\WeightUnits;

/**
 * What code around the old library relies on.
 */
final class ComplexTypeTest extends TestCase
{
    public function testEveryFieldPointsToAClass(): void
    {
        $files = glob(__DIR__ . '/../src/TrackService/ComplexType/*.php');
        self::assertNotEmpty($files);
        foreach ($files as $file) {
            $class = 'EonFoundry\\FedEx\\TrackService\\ComplexType\\' . basename($file, '.php');
            self::assertNotEmpty($class::FIELDS, $class);
            foreach ($class::FIELDS as $name => $type) {
                if ($type !== '' && $type !== 'string[]') {
                    $target = 'EonFoundry\\FedEx\\TrackService\\ComplexType\\' . str_replace('[]', '', $type);
                    self::assertTrue(class_exists($target), $class . '::' . $name);
                }
            }
        }
    }

    public function testSettersAndArrays(): void
    {
        $weight = (new ComplexType\Weight())->setUnits(new WeightUnits(WeightUnits::_KG))->setValue(2.5);
        $detail = new ComplexType\TrackDetail(['PackageWeight' => $weight, 'Unknown' => 1]);

        self::assertSame(['PackageWeight' => ['Units' => 'KG', 'Value' => '2.5']], $detail->toArray());
        self::assertSame(['Weight' => ['Units' => 'KG', 'Value' => '2.5']], $weight->toArray(true));
    }

    public function testNestedObjectsAppearOnAccess(): void
    {
        $detail = new ComplexType\TrackDetail();

        self::assertTrue(isset($detail->StatusDetail));
        self::assertFalse(isset($detail->StatusDetail->Code));
        self::assertFalse(isset($detail->Events));
        self::assertFalse(isset($detail->Unknown));
        self::assertNull($detail->Unknown);
    }

    public function testObjectOfAnotherClassIsRefused(): void
    {
        $this->expectException(\TypeError::class);
        (new ComplexType\TrackDetail())->PackageWeight = new ComplexType\Money();
    }

    public function testUnknownMethod(): void
    {
        $this->expectException(\BadMethodCallException::class);
        (new ComplexType\TrackDetail())->setNothing(1);
    }
}
