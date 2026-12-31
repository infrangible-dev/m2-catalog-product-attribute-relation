<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductAttributeRelation\Model\ResourceModel;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductAttributeRelation\Model\Rule;
use Infrangible\CatalogProductAttributeRelation\Model\RuleFactory;
use Magento\Framework\App\ResourceConnection;

/**
 * Reads the active rules.
 */
class Rules
{
    /**
     * @param ResourceConnection $resourceConnection
     * @param RuleFactory $ruleFactory
     * @param Variables $variables
     */
    public function __construct(
        protected ResourceConnection $resourceConnection,
        protected RuleFactory $ruleFactory,
        protected Variables $variables
    ) {
    }

    /**
     * Returns the active rules of a store view, sorted by their position.
     *
     * @param int $storeId
     *
     * @return Rule[]
     */
    public function getRules(int $storeId): array
    {
        $connection = $this->resourceConnection->getConnection();

        $select = $connection->select();

        $select->from(
            $this->resourceConnection->getTableName(Relation::TABLE),
            ['attribute_id', 'value', 'linked_value']
        );
        $select->where('active = 1');
        $select->where('store_id IN (?)', [0, $storeId]);
        $select->order(['position', 'relation_id']);

        $rules = [];

        foreach ($connection->fetchAll($select) as $row) {
            if (is_array($row)) {
                $rules[] = $this->ruleFactory->create(
                    [
                        'attributeId' => $this->variables->intValue($row[ 'attribute_id' ] ?? 0),
                        'value'       => $this->getValue($row[ 'value' ] ?? null),
                        'linkedValue' => $this->getValue($row[ 'linked_value' ] ?? null)
                    ]
                );
            }
        }

        return $rules;
    }

    /**
     * Returns a value as number, or null without one.
     *
     * @param mixed $value
     *
     * @return int|null
     */
    private function getValue(mixed $value): ?int
    {
        return $value === null ? null : $this->variables->intValue($value);
    }
}
