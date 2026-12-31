<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductAttributeRelation\Controller\Adminhtml\Relation;

use Infrangible\CatalogProductAttributeRelation\Traits\Relation;
use Magento\Framework\Model\AbstractModel;

/**
 * Saves a rule.
 */
class Save extends \Infrangible\BackendWidget\Controller\Backend\Object\Save
{
    use Relation;

    /**
     * Saves empty values as missing ones, because the value 0 stands for "No".
     *
     * @param AbstractModel $object
     *
     * @return void
     */
    protected function beforeSave(AbstractModel $object): void
    {
        foreach (['value', 'linked_value'] as $field) {
            $value = $object->getData($field);

            if (! is_scalar($value) || trim((string)$value) === '') {
                $object->setData($field);
            }
        }
    }

    /**
     * Returns the message after adding.
     *
     * @return string
     */
    protected function getObjectCreatedMessage(): string
    {
        return __('The rule has been created.')->render();
    }

    /**
     * Returns the message after editing.
     *
     * @return string
     */
    protected function getObjectUpdatedMessage(): string
    {
        return __('The rule has been saved.')->render();
    }
}
