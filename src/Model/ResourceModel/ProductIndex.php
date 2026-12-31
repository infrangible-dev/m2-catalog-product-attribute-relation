<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductAttributeRelation\Model\ResourceModel;

use FeWeDev\Base\Variables;
use Magento\Catalog\Model\Product\Visibility;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\DB\Select;
use Magento\Framework\DB\Sql\Expression;

/**
 * Finds products by the values of their attributes, in the index that Magento uses for its filters.
 */
class ProductIndex
{
    private const TABLE = 'catalog_product_index_eav';

    /**
     * @param ResourceConnection $resourceConnection
     * @param CollectionFactory $collectionFactory
     * @param Visibility $visibility
     * @param Variables $variables
     */
    public function __construct(
        protected ResourceConnection $resourceConnection,
        protected CollectionFactory $collectionFactory,
        protected Visibility $visibility,
        protected Variables $variables
    ) {
    }

    /**
     * Returns the values of a product by the ID of the attribute.
     *
     * @param int $productId
     * @param int $storeId
     * @param int[] $attributeIds
     *
     * @return array
     * @phpstan-return array<int, int[]>
     */
    public function getValues(int $productId, int $storeId, array $attributeIds): array
    {
        if ($attributeIds === []) {
            return [];
        }

        $connection = $this->resourceConnection->getConnection();

        $select = $connection->select();

        $select->distinct();
        $select->from($this->resourceConnection->getTableName(self::TABLE), ['attribute_id', 'value']);
        $select->where('entity_id = ?', $productId);
        $select->where('store_id = ?', $storeId);
        $select->where('attribute_id IN (?)', $attributeIds);

        $values = [];

        foreach ($connection->fetchAll($select) as $row) {
            if (is_array($row)) {
                $values[ $this->variables->intValue($row[ 'attribute_id' ] ?? 0) ][] =
                    $this->variables->intValue($row[ 'value' ] ?? 0);
            }
        }

        return $values;
    }

    /**
     * Returns the IDs of the visible products with one of the values, without the product itself.
     *
     * The list starts with the products after the current one and continues with the first ones, so that the products
     * of a series do not all show the same few products.
     *
     * @param int $productId
     * @param int $storeId
     * @param int $attributeId
     * @param int[] $values
     * @param int $limit
     *
     * @return int[]
     */
    public function getProductIds(int $productId, int $storeId, int $attributeId, array $values, int $limit): array
    {
        $collection = $this->collectionFactory->create();

        $collection->addStoreFilter($storeId);
        $collection->setVisibility($this->visibility->getVisibleInCatalogIds());

        $select = $collection->getSelect();

        $select->reset(Select::COLUMNS);
        $select->columns('e.entity_id');
        $select->join(
            ['attribute_index' => $this->resourceConnection->getTableName(self::TABLE)],
            'attribute_index.entity_id = e.entity_id',
            []
        );
        $select->where('attribute_index.store_id = ?', $storeId);
        $select->where('attribute_index.attribute_id = ?', $attributeId);
        $select->where('attribute_index.value IN (?)', $values);
        $select->where('e.entity_id <> ?', $productId);
        $select->group('e.entity_id');
        $select->order([new Expression(sprintf('e.entity_id > %d DESC', $productId)), 'e.entity_id ASC']);
        $select->limit($limit);

        $productIds = $this->resourceConnection->getConnection()->fetchCol($select);

        return array_map($this->variables->intValue(...), array_values($productIds));
    }
}
