<?php

/**
 * For the full copyright and license information, please view the
 * docs/licenses/LICENSE.txt file that was distributed with this source code.
 */

declare(strict_types=1);

namespace PrestaShop\PrestaShop\Adapter\ExtraProperty\CommandHandler;

use Doctrine\DBAL\Connection;
use PrestaShop\PrestaShop\Core\Domain\ExtraProperty\Exception\CannotModifyModuleExtraPropertyDefinitionException;
use PrestaShop\PrestaShop\Core\Domain\ExtraProperty\Exception\ExtraPropertyDefinitionNotFoundException;
use PrestaShop\PrestaShop\Core\ExtraProperty\Definition\ExtraPropertyDefinition;

/**
 * Provides shared helpers for extra property definition command handlers.
 *
 * Centralises:
 *  - raw row look-up by primary key (bypasses the cached read repository so
 *    handlers always see fresh data right after a write)
 *  - guard that rejects module-owned definitions from BO mutations
 *  - ExtraPropertyDefinition reconstruction from a raw DB row with optional overrides
 */
abstract class AbstractExtraPropertyDefinitionHandler
{
    /**
     * @param Connection $connection
     * @param string $prefix Database table prefix
     */
    public function __construct(
        protected readonly Connection $connection,
        protected readonly string $prefix,
    ) {
    }

    /**
     * Loads the raw DB row for the given definition id.
     *
     * @param int $id
     *
     * @return array<string, mixed>
     *
     * @throws ExtraPropertyDefinitionNotFoundException When no row is found
     */
    protected function findRawRowById(int $id): array
    {
        $table = $this->prefix . 'extra_property_definition';
        $qb = $this->connection->createQueryBuilder();
        $row = $qb
            ->select('eef.*')
            ->from($table, 'eef')
            ->where('eef.id_extra_property_definition = :id')
            ->setParameter('id', $id)
            ->executeQuery()
            ->fetchAssociative();

        if (false === $row) {
            throw new ExtraPropertyDefinitionNotFoundException(
                sprintf('Extra property definition with id %d was not found.', $id)
            );
        }

        return $row;
    }

    /**
     * Queries the auto-generated id for a definition identified by its unique key.
     *
     * Used after a successful register() call to return the new ExtraPropertyDefinitionId.
     *
     * @param string $entityName
     * @param string|null $moduleName
     * @param string $propertyName
     * @param string $fieldScope Normalized scope value ('common', 'lang', 'shop')
     *
     * @return int
     *
     * @throws ExtraPropertyDefinitionNotFoundException When the row cannot be found
     */
    protected function findDefinitionIdAfterRegistration(string $entityName, ?string $moduleName, string $propertyName, string $fieldScope): int
    {
        $table = $this->prefix . 'extra_property_definition';
        $qb = $this->connection->createQueryBuilder()
            ->select('eef.id_extra_property_definition')
            ->from($table, 'eef')
            ->where('eef.entity_name = :entityName')
            ->andWhere('eef.property_name = :propertyName')
            ->andWhere('eef.scope = :scope')
            ->setParameter('entityName', $entityName)
            ->setParameter('propertyName', $propertyName)
            ->setParameter('scope', $fieldScope);

        if (null === $moduleName) {
            $qb->andWhere('eef.module_name IS NULL');
        } else {
            $qb->andWhere('eef.module_name = :moduleName')->setParameter('moduleName', $moduleName);
        }

        $id = $qb->executeQuery()->fetchOne();

        if (false === $id) {
            throw new ExtraPropertyDefinitionNotFoundException(
                sprintf(
                    'Extra property definition "%s.%s" was registered but could not be loaded afterwards.',
                    $entityName,
                    $propertyName
                )
            );
        }

        return (int) $id;
    }

    /**
     * Ensures the given raw DB row belongs to a core definition (module_name IS NULL).
     *
     * @param array<string, mixed> $row
     *
     * @throws CannotModifyModuleExtraPropertyDefinitionException When the definition is module-owned
     */
    protected function assertIsNotModuleOwned(array $row): void
    {
        if (!empty($row['module_name'])) {
            throw new CannotModifyModuleExtraPropertyDefinitionException(
                sprintf(
                    'Extra property definition "%s.%s" is owned by module "%s" and cannot be modified from the BO.',
                    $row['entity_name'],
                    $row['property_name'],
                    $row['module_name']
                )
            );
        }
    }

    /**
     * Builds an ExtraPropertyDefinition from a raw DB row, optionally overriding editable fields.
     *
     * Structural fields (type, scope, size, sql_index, defaultValue) always come from the row.
     * The $overrides array may contain any ExtraPropertyDefinition constructor parameter name as key.
     *
     * @param array<string, mixed> $row Raw row from extra_property_definition
     * @param array<string, mixed> $overrides Editable field overrides keyed by constructor param name
     *
     * @return ExtraPropertyDefinition
     */
    protected function buildDefinitionFromRow(array $row, array $overrides = []): ExtraPropertyDefinition
    {
        if (empty($overrides)) {
            return ExtraPropertyDefinition::fromRow($row);
        }

        $base = ExtraPropertyDefinition::fromRow($row);

        return new ExtraPropertyDefinition(
            entityName: $base->getEntityName(),
            propertyName: $base->getPropertyName(),
            type: $base->getType(),
            scope: $base->getScope(),
            moduleName: $base->getModuleName(),
            enumValues: $base->getEnumValues(),
            defaultValue: $base->getDefaultValue(),
            nullable: $base->isNullable(),
            formRequired: array_key_exists('formRequired', $overrides) ? (bool) $overrides['formRequired'] : $base->isFormRequired(),
            size: $base->getSize(),
            sqlIndex: $base->getSqlIndex(),
            displayApi: array_key_exists('displayApi', $overrides) ? (bool) $overrides['displayApi'] : $base->isDisplayApi(),
            displayFront: array_key_exists('displayFront', $overrides) ? (bool) $overrides['displayFront'] : $base->isDisplayFront(),
            associatedForms: array_key_exists('associatedForms', $overrides) ? $overrides['associatedForms'] : $base->getAssociatedForms(),
            associatedGrids: array_key_exists('associatedGrids', $overrides) ? $overrides['associatedGrids'] : $base->getAssociatedGrids(),
            formFieldType: array_key_exists('formFieldType', $overrides) ? $overrides['formFieldType'] : $base->getFormFieldType(),
            formOptions: array_key_exists('formOptions', $overrides) ? $overrides['formOptions'] : $base->getFormOptions(),
            validator: array_key_exists('validator', $overrides) ? $overrides['validator'] : $base->getValidator(),
            labelWording: array_key_exists('labelWording', $overrides) ? $overrides['labelWording'] : $base->getLabelWording(),
            labelDomain: array_key_exists('labelDomain', $overrides) ? $overrides['labelDomain'] : $base->getLabelDomain(),
            descriptionWording: array_key_exists('descriptionWording', $overrides) ? $overrides['descriptionWording'] : $base->getDescriptionWording(),
            descriptionDomain: array_key_exists('descriptionDomain', $overrides) ? $overrides['descriptionDomain'] : $base->getDescriptionDomain(),
        );
    }
}
