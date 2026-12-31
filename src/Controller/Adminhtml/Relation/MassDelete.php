<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductAttributeRelation\Controller\Adminhtml\Relation;

use Infrangible\CatalogProductAttributeRelation\Traits\Relation;

/**
 * Deletes several rules.
 */
class MassDelete extends \Infrangible\BackendWidget\Controller\Backend\Object\MassDelete
{
    use Relation;

    /**
     * Returns the message after deleting.
     *
     * @return string
     */
    protected function getObjectsDeletedMessage(): string
    {
        return (string)__('%d rules have been deleted.');
    }
}
