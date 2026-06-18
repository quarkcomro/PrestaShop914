<?php

/**
 * For the full copyright and license information, please view the
 * docs/licenses/LICENSE.txt file that was distributed with this source code.
 */

declare(strict_types=1);

namespace PrestaShop\PrestaShop\Core\Domain\ExtraProperty\Command;

use PrestaShop\PrestaShop\Core\Domain\ExtraProperty\ValueObject\ExtraPropertyDefinitionId;

/**
 * Updates editable metadata for a core extra property definition.
 *
 * Structural fields (entity_name, property_name, type, scope, size, sql_index)
 * are intentionally absent — they cannot be changed without a DDL ALTER TABLE.
 * Use a builder pattern: construct with the id, then call setters as needed.
 */
class EditExtraPropertyDefinitionCommand
{
    /**
     * @var ExtraPropertyDefinitionId
     */
    protected ExtraPropertyDefinitionId $id;

    /**
     * @var bool|null
     */
    protected ?bool $displayApi = null;

    /**
     * @var bool|null
     */
    protected ?bool $displayFront = null;

    /**
     * @var bool|null
     */
    protected ?bool $formRequired = null;

    /**
     * @var string|null
     */
    protected ?string $labelWording = null;

    /**
     * @var string|null
     */
    protected ?string $labelDomain = null;

    /**
     * @var string|null
     */
    protected ?string $descriptionWording = null;

    /**
     * @var string|null
     */
    protected ?string $descriptionDomain = null;

    /**
     * @var string|null
     */
    protected ?string $validator = null;

    /**
     * @var string|null
     */
    protected ?string $formFieldType = null;

    /**
     * @var string|null
     */
    protected ?string $formOptions = null;

    /**
     * @var string|null
     */
    protected ?string $associatedForms = null;

    /**
     * @var string|null
     */
    protected ?string $associatedGrids = null;

    /**
     * @param int $id
     */
    public function __construct(int $id)
    {
        $this->id = new ExtraPropertyDefinitionId($id);
    }

    /**
     * @return ExtraPropertyDefinitionId
     */
    public function getId(): ExtraPropertyDefinitionId
    {
        return $this->id;
    }

    /**
     * @return bool|null
     */
    public function getDisplayApi(): ?bool
    {
        return $this->displayApi;
    }

    /**
     * @param bool $displayApi
     *
     * @return self
     */
    public function setDisplayApi(bool $displayApi): self
    {
        $this->displayApi = $displayApi;

        return $this;
    }

    /**
     * @return bool|null
     */
    public function getDisplayFront(): ?bool
    {
        return $this->displayFront;
    }

    /**
     * @param bool $displayFront
     *
     * @return self
     */
    public function setDisplayFront(bool $displayFront): self
    {
        $this->displayFront = $displayFront;

        return $this;
    }

    /**
     * @return bool|null
     */
    public function getFormRequired(): ?bool
    {
        return $this->formRequired;
    }

    /**
     * @param bool $formRequired
     *
     * @return self
     */
    public function setFormRequired(bool $formRequired): self
    {
        $this->formRequired = $formRequired;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getLabelWording(): ?string
    {
        return $this->labelWording;
    }

    /**
     * @param string|null $labelWording
     *
     * @return self
     */
    public function setLabelWording(?string $labelWording): self
    {
        $this->labelWording = $labelWording;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getLabelDomain(): ?string
    {
        return $this->labelDomain;
    }

    /**
     * @param string|null $labelDomain
     *
     * @return self
     */
    public function setLabelDomain(?string $labelDomain): self
    {
        $this->labelDomain = $labelDomain;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getDescriptionWording(): ?string
    {
        return $this->descriptionWording;
    }

    /**
     * @param string|null $descriptionWording
     *
     * @return self
     */
    public function setDescriptionWording(?string $descriptionWording): self
    {
        $this->descriptionWording = $descriptionWording;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getDescriptionDomain(): ?string
    {
        return $this->descriptionDomain;
    }

    /**
     * @param string|null $descriptionDomain
     *
     * @return self
     */
    public function setDescriptionDomain(?string $descriptionDomain): self
    {
        $this->descriptionDomain = $descriptionDomain;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getValidator(): ?string
    {
        return $this->validator;
    }

    /**
     * @param string|null $validator
     *
     * @return self
     */
    public function setValidator(?string $validator): self
    {
        $this->validator = $validator;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getFormFieldType(): ?string
    {
        return $this->formFieldType;
    }

    /**
     * @param string|null $formFieldType
     *
     * @return self
     */
    public function setFormFieldType(?string $formFieldType): self
    {
        $this->formFieldType = $formFieldType;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getFormOptions(): ?string
    {
        return $this->formOptions;
    }

    /**
     * @param string|null $formOptions
     *
     * @return self
     */
    public function setFormOptions(?string $formOptions): self
    {
        $this->formOptions = $formOptions;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getAssociatedForms(): ?string
    {
        return $this->associatedForms;
    }

    /**
     * @param string|null $associatedForms
     *
     * @return self
     */
    public function setAssociatedForms(?string $associatedForms): self
    {
        $this->associatedForms = $associatedForms;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getAssociatedGrids(): ?string
    {
        return $this->associatedGrids;
    }

    /**
     * @param string|null $associatedGrids
     *
     * @return self
     */
    public function setAssociatedGrids(?string $associatedGrids): self
    {
        $this->associatedGrids = $associatedGrids;

        return $this;
    }
}
