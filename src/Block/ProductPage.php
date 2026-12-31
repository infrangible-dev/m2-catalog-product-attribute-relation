<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductAttributeRelation\Block;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductAttributeRelation\Model\RelatedProducts;
use Infrangible\CatalogProductAttributeRelation\Model\Relation;
use Infrangible\CatalogProductListBlock\Block\Products;
use Infrangible\CatalogProductListBlock\Model\ProductLoader;
use Infrangible\CatalogProductListBlock\Model\ProductRenderer;
use Infrangible\Core\Helper\Registry;
use Infrangible\Core\Helper\Stores;
use Magento\Catalog\Model\Product;
use Magento\Framework\View\Element\Template;

/**
 * Products that fit to the product of the page.
 */
class ProductPage extends Products
{
    private const CONFIG_PATH = 'infrangible_catalogproductattributerelation/product_page/';

    /**
     * @param Template\Context $context
     * @param ProductLoader $productLoader
     * @param ProductRenderer $productRenderer
     * @param RelatedProducts $relatedProducts
     * @param Registry $registryHelper
     * @param Stores $storeHelper
     * @param Variables $variables
     * @param array $data
     *
     * @phpstan-param array<string, mixed> $data
     */
    public function __construct(
        Template\Context $context,
        ProductLoader $productLoader,
        ProductRenderer $productRenderer,
        protected RelatedProducts $relatedProducts,
        protected Registry $registryHelper,
        protected Stores $storeHelper,
        protected Variables $variables,
        array $data = []
    ) {
        parent::__construct($context, $productLoader, $productRenderer, $data);
    }

    /**
     * Returns the heading of the settings, or the default one.
     *
     * @return string
     */
    public function getTitle(): string
    {
        $title = trim(
            $this->variables->stringValueOrDefault($this->storeHelper->getStoreConfig(self::CONFIG_PATH . 'title', ''))
        );

        return $title === '' ? __('Matching products')->render() : $title;
    }

    /**
     * Returns the number of products of the settings, or 0 if the list is disabled.
     *
     * @return int
     */
    protected function getProductCount(): int
    {
        if (! $this->storeHelper->getStoreConfigFlag(self::CONFIG_PATH . 'enabled')) {
            return 0;
        }

        return max(
            0,
            $this->variables->intValue($this->storeHelper->getStoreConfig(self::CONFIG_PATH . 'product_count', 0))
        );
    }

    /**
     * Returns the IDs of the products that fit to the product of the page.
     *
     * @param int $limit
     *
     * @return int[]
     */
    protected function getProductIds(int $limit): array
    {
        $product = $this->registryHelper->registry('current_product');

        return $product instanceof Product ? $this->relatedProducts->getProductIds(
            $this->variables->intValue($product->getId()),
            $this->storeHelper->getStoreId(),
            $limit
        ) : [];
    }

    /**
     * Returns the cache tags of the products and of the rules, also without products, because a new rule can add some.
     *
     * @return string[]
     */
    public function getIdentities(): array
    {
        return array_merge(parent::getIdentities(), $this->getProductCount() > 0 ? [Relation::CACHE_TAG] : []);
    }
}
