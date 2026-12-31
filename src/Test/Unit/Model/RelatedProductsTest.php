<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductAttributeRelation\Test\Unit\Model;

use Infrangible\CatalogProductAttributeRelation\Model\RelatedProducts;
use Infrangible\CatalogProductAttributeRelation\Model\ResourceModel\ProductIndex;
use Infrangible\CatalogProductAttributeRelation\Model\ResourceModel\Rules;
use Infrangible\CatalogProductAttributeRelation\Model\Rule;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests finding the products that fit to a product.
 */
class RelatedProductsTest extends TestCase
{
    /**
     * The values of the shown products depend on the rule and the values of the product.
     *
     * @param int|null $value
     * @param int|null $linkedValue
     * @param int[] $productValues
     * @param int[] $expected
     *
     * @dataProvider getRules
     * @return void
     */
    #[DataProvider('getRules')]
    public function testLinkedValues(?int $value, ?int $linkedValue, array $productValues, array $expected): void
    {
        $this->assertSame($expected, (new Rule(1, $value, $linkedValue))->getLinkedValues($productValues));
    }

    /**
     * Returns the values of rules and products with the values of the shown products.
     *
     * @return array<string, array{int|null, int|null, int[], int[]}>
     */
    public static function getRules(): array
    {
        return [
            'same value'         => [null, null, [5, 6], [5, 6]],
            'same certain value' => [5, null, [5, 6], [5]],
            'other value'        => [5, 9, [5, 6], [9]],
            'value does not fit' => [7, 9, [5, 6], []],
            'without value'      => [null, 9, [], []],
            'the value no'       => [0, 1, [0], [1]]
        ];
    }

    /**
     * The products of the first rule come first, every product is shown once, and later rules fill up the list.
     *
     * @return void
     */
    public function testOrder(): void
    {
        $rules = $this->createStub(Rules::class);
        $rules->method('getRules')->willReturn([new Rule(1, null, null), new Rule(2, null, null), new Rule(3, 1, 2)]);

        $productIndex = $this->createMock(ProductIndex::class);
        $productIndex->method('getValues')->willReturn([1 => [10], 2 => [20], 3 => [1]]);
        $productIndex->expects($this->exactly(2))->method('getProductIds')->willReturnMap(
            [[100, 1, 1, [10], 3, [7, 8]], [100, 1, 2, [20], 3, [8, 9, 6]]]
        );

        $this->assertSame([7, 8, 9], (new RelatedProducts($rules, $productIndex))->getProductIds(100, 1, 3));
    }
}
