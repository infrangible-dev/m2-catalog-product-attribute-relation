<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductAttributeRelation\Block\Adminhtml\Relation;

use Infrangible\CatalogProductAttributeRelation\Model\Config\Source\StoreView;
use Magento\Framework\Exception\LocalizedException;

/**
 * Form of a rule.
 */
class Form extends \Infrangible\BackendWidget\Block\Form
{
    /**
     * Adds the fields.
     *
     * @param \Magento\Framework\Data\Form $form
     *
     * @return void
     * @throws LocalizedException
     */
    protected function prepareFields(\Magento\Framework\Data\Form $form): void
    {
        $fieldSet = $form->addFieldset('general', ['legend' => __('General')]);

        $this->addEavAttributeProductFilterableFieldWithUpdate(
            $fieldSet,
            'attribute_id',
            __('Attribute')->render(),
            ['value', 'linked_value'],
            true
        );
        $this->addEavAttributeValueField(
            $fieldSet,
            'attribute_id',
            'value',
            __('Value of the Product')->render()
        );
        $this->addEavAttributeValueField(
            $fieldSet,
            'attribute_id',
            'linked_value',
            __('Value of the Shown Products')->render()
        );
        $this->addOptionsClassField(
            $fieldSet,
            'store_id',
            __('Store View')->render(),
            StoreView::class,
            '0',
            true
        );
        $this->addTextField($fieldSet, 'position', __('Position')->render(), true);
        $this->addYesNoField($fieldSet, 'active', __('Active')->render(), true);

        $form->getElement('value')?->setData('note', __('Empty: every product with a value.'));
        $form->getElement('linked_value')?->setData('note', __('Empty: the same value as the product.'));
        $form->getElement('position')?->setData('note', __('The products of the lowest position are shown first.'));
    }
}
