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
 * Shows the grid of the rules.
 */
class Index extends \Infrangible\BackendWidget\Controller\Backend\Object\Index
{
    use Relation;
}
