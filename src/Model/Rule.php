<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductAttributeRelation\Model;

/**
 * An active rule.
 */
class Rule
{
    /**
     * @param int $attributeId
     * @param int|null $value value of the product, or null for any
     * @param int|null $linkedValue value of the shown products, or null for the same as the product
     */
    public function __construct(
        public readonly int $attributeId,
        public readonly ?int $value,
        public readonly ?int $linkedValue
    ) {
    }

    /**
     * Returns the values of the products to show, or an empty array if the rule does not fit to the product.
     *
     * @param int[] $productValues
     *
     * @return int[]
     */
    public function getLinkedValues(array $productValues): array
    {
        if ($productValues === [] || $this->value !== null && ! in_array($this->value, $productValues, true)) {
            return [];
        }

        if ($this->linkedValue !== null) {
            return [$this->linkedValue];
        }

        return $this->value === null ? $productValues : [$this->value];
    }
}
