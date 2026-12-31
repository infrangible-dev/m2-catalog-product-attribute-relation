<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductAttributeRelation\Model;

use Infrangible\CatalogProductAttributeRelation\Model\ResourceModel\ProductIndex;
use Infrangible\CatalogProductAttributeRelation\Model\ResourceModel\Rules;

/**
 * Finds the products that fit to a product.
 */
class RelatedProducts
{
    /**
     * @param Rules $rulesResource
     * @param ProductIndex $productIndex
     */
    public function __construct(protected Rules $rulesResource, protected ProductIndex $productIndex)
    {
    }

    /**
     * Returns the IDs of the products, in the order of the rules.
     *
     * @param int $productId
     * @param int $storeId
     * @param int $limit
     *
     * @return int[]
     */
    public function getProductIds(int $productId, int $storeId, int $limit): array
    {
        $rules = $this->rulesResource->getRules($storeId);

        $values = $this->productIndex->getValues(
            $productId,
            $storeId,
            array_values(array_unique(array_map(static fn (Rule $rule): int => $rule->attributeId, $rules)))
        );

        $productIds = [];

        foreach ($rules as $rule) {
            $linkedValues = $rule->getLinkedValues($values[ $rule->attributeId ] ?? []);

            if ($linkedValues === []) {
                continue;
            }

            $productIds = array_values(
                array_unique(
                    array_merge(
                        $productIds,
                        $this->productIndex->getProductIds(
                            $productId,
                            $storeId,
                            $rule->attributeId,
                            $linkedValues,
                            $limit
                        )
                    )
                )
            );

            if (count($productIds) >= $limit) {
                break;
            }
        }

        return array_slice($productIds, 0, $limit);
    }
}
