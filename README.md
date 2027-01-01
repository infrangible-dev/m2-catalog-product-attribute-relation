# Infrangible Catalog Product Attribute Relation

Shows matching products on the product page, by rules with the attributes of the products: products of the same series,
the matching care product for leather, or accessories for a brand. Nobody has to link the products by hand, and new
products appear automatically.

## Rules

The rules are managed under Infrangible Solutions > Attribute Relations:

| Field                       | Meaning                                                                        |
|-----------------------------|--------------------------------------------------------------------------------|
| Attribute                   | A product attribute that is used for the filters of the catalog                |
| Value of the Product        | Which products get the list. Empty: every product with a value                 |
| Value of the Shown Products | Which products are shown. Empty: products with the same value                  |
| Store View                  | All store views or a single one                                                |
| Position                    | The products of the lowest position are shown first, the next rules fill up the list |
| Active                      | Turns the rule on or off                                                       |

Examples:

- **Same series:** attribute "Series", both values empty.
- **Care products:** attribute "Material", value of the product "Leather", value of the shown products "Leather care".

## Which products are shown

- Only products that are enabled, visible in the catalog and can be bought.
- With many matching products, every product page shows other ones: the list starts with the products after the current
  one. So all products of a series are linked, which also helps search engines.
- Pages in the full page cache are renewed when a rule is saved or one of the shown products changes.

## Configuration

Stores > Configuration > Infrangible Solutions > Attribute Relations, per store view.

| Setting                           | Default             |
|-----------------------------------|---------------------|
| Product Page > Enabled            | Yes                 |
| Product Page > Heading            | "Matching products" |
| Product Page > Number of Products | 4                   |

The module uses the index "Product EAV" of Magento. The setting Stores > Configuration > Catalog > Catalog > Catalog
Search > Enable EAV Indexer must not be turned off.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer

The list on the storefront is made for Luma and themes based on it.

For the Hyvä theme:
[Infrangible Catalog Product List Block Hyvä](https://www.infrangible.dev/modules/catalog-product-list-block-hyva).

## Installation

```bash
composer require infrangible/m2-catalog-product-attribute-relation
bin/magento module:enable Infrangible_CatalogProductAttributeRelation
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile` and `bin/magento setup:static-content:deploy`.

## License

Infrangible Catalog Product Attribute Relation is licensed under the MIT License - see the LICENSE file for details.
