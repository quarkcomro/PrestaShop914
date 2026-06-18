<?php

/**
 * For the full copyright and license information, please view the
 * docs/licenses/LICENSE.txt file that was distributed with this source code.
 */

declare(strict_types=1);

namespace PrestaShop\PrestaShop\Core\Domain\ExtraProperty\QueryResult;

use PrestaShop\PrestaShop\Core\Domain\ExtraProperty\ValueObject\ExtraPropertyDefinitionId;

/**
 * Read-only DTO carrying all data for an extra property definition edit form.
 *
 * Structural fields (entity_name, property_name, type, scope, size, sql_index)
 * are included for display purposes in the edit form (shown as read-only / disabled).
 * Only the non-structural fields may be mutated via EditExtraPropertyDefinitionCommand.
 */
class EditableExtraPropertyDefinition
{
    /**
     * @param ExtraPropertyDefinitionId $id
     * @param string $entityName
     * @param string|null $moduleName Null for core fields; non-null = module-owned (read-only)
     * @param string $propertyName
     * @param string $fieldType Type literal (e.g. 'string', 'bool')
     * @param string $fieldScope Scope literal ('common', 'lang', 'shop')
     * @param string $sqlIndex SQL index strategy ('none', 'key', 'unique')
     * @param int|null $size Varchar size for string fields
     * @param string|null $defaultValue
     * @param bool $displayApi
     * @param bool $displayFront
     * @param bool $formRequired
     * @param string|null $labelWording
     * @param string|null $labelDomain
     * @param string|null $descriptionWording
     * @param string|null $descriptionDomain
     * @param string|null $validator
     * @param string|null $formFieldType
     * @param string|null $formOptions JSON-encoded options
     * @param string|null $associatedForms JSON-encoded placement array
     * @param string|null $associatedGrids JSON-encoded placement array
     */
    public function __construct(
        protected readonly ExtraPropertyDefinitionId $id,
        protected readonly string $entityName,
        protected readonly ?string $moduleName,
        protected readonly string $propertyName,
        protected readonly string $fieldType,
        protected readonly string $fieldScope,
        protected readonly string $sqlIndex,
        protected readonly ?int $size,
        protected readonly ?string $defaultValue,
        protected readonly bool $displayApi,
        protected readonly bool $displayFront,
        protected readonly bool $formRequired,
        protected readonly ?string $labelWording,
        protected readonly ?string $labelDomain,
        protected readonly ?string $descriptionWording,
        protected readonly ?string $descriptionDomain,
        protected readonly ?string $validator,
        protected readonly ?string $formFieldType,
        protected readonly ?string $formOptions,
        protected readonly ?string $associatedForms,
        protected readonly ?string $associatedGrids,
    ) {
    }

    /**
     * @return ExtraPropertyDefinitionId
     */
    public function getId(): ExtraPropertyDefinitionId
    {
        return $this->id;
    }

    /**
     * @return string
     */
    public function getEntityName(): string
    {
        return $this->entityName;
    }

    /**
     * Returns null for core fields. Non-null means the definition is module-owned (read-only).
     *
     * @return string|null
     */
    public function getModuleName(): ?string
    {
        return $this->moduleName;
    }

    /**
     * @return string
     */
    public function getPropertyName(): string
    {
        return $this->propertyName;
    }

    /**
     * @return string
     */
    public function getFieldType(): string
    {
        return $this->fieldType;
    }

    /**
     * @return string
     */
    public function getFieldScope(): string
    {
        return $this->fieldScope;
    }

    /**
     * @return string
     */
    public function getSqlIndex(): string
    {
        return $this->sqlIndex;
    }

    /**
     * @return int|null
     */
    public function getSize(): ?int
    {
        return $this->size;
    }

    /**
     * @return string|null
     */
    public function getDefaultValue(): ?string
    {
        return $this->defaultValue;
    }

    /**
     * @return bool
     */
    public function isDisplayApi(): bool
    {
        return $this->displayApi;
    }

    /**
     * @return bool
     */
    public function isDisplayFront(): bool
    {
        return $this->displayFront;
    }

    /**
     * @return bool
     */
    public function isFormRequired(): bool
    {
        return $this->formRequired;
    }

    /**
     * @return string|null
     */
    public function getLabelWording(): ?string
    {
        return $this->labelWording;
    }

    /**
     * @return string|null
     */
    public function getLabelDomain(): ?string
    {
        return $this->labelDomain;
    }

    /**
     * @return string|null
     */
    public function getDescriptionWording(): ?string
    {
        return $this->descriptionWording;
    }

    /**
     * @return string|null
     */
    public function getDescriptionDomain(): ?string
    {
        return $this->descriptionDomain;
    }

    /**
     * @return string|null
     */
    public function getValidator(): ?string
    {
        return $this->validator;
    }

    /**
     * @return string|null
     */
    public function getFormFieldType(): ?string
    {
        return $this->formFieldType;
    }

    /**
     * @return string|null
     */
    public function getFormOptions(): ?string
    {
        return $this->formOptions;
    }

    /**
     * @return string|null
     */
    public function getAssociatedForms(): ?string
    {
        return $this->associatedForms;
    }

    /**
     * @return string|null
     */
    public function getAssociatedGrids(): ?string
    {
        return $this->associatedGrids;
    }

    /**
     * Returns true when the definition is owned by a module and cannot be modified via the BO UI.
     *
     * @return bool
     */
    public function isModuleOwned(): bool
    {
        return null !== $this->moduleName;
    }
}
