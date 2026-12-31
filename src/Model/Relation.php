<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductAttributeRelation\Model;

use Magento\Framework\DataObject\IdentityInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Model\AbstractModel;

/**
 * A rule: products with a value of an attribute show the products with the same or another value.
 */
class Relation extends AbstractModel implements IdentityInterface
{
    /** The tag of all pages that depend on the rules, so that saving a rule renews them in the page cache. */
    public const CACHE_TAG = 'infrangible_product_attribute_relation';

    /**
     * Sets the resource model.
     *
     * @return void
     * @throws LocalizedException
     */
    protected function _construct(): void
    {
        $this->_init(ResourceModel\Relation::class);
    }

    /**
     * Returns the cache tag of the rules.
     *
     * @return string[]
     */
    public function getIdentities(): array
    {
        return [self::CACHE_TAG];
    }
}
