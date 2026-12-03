<?php

namespace App\DTOs;

/**
 * Bulk tab: one lead with several phone numbers and required category / location.
 */
class BulkLeadDto
{
    /**
     * @param string[] $phones first one becomes the main phone
     */
    public function __construct(
        public int $category_id,
        public int $region_id,
        public int $city_id,
        public array $phones,
        public ?string $name = null,
        public ?string $description = null,
        public ?int $manager_id = null
    ) {}

    public static function fromArray(array $data): self
    {
        $description = isset($data['description']) ? trim($data['description']) : null;
        $name = isset($data['name']) ? trim($data['name']) : null;

        return new self(
            category_id: (int) $data['category_id'],
            region_id: (int) $data['region_id'],
            city_id: (int) $data['city_id'],
            phones: LeadDto::phoneList($data),
            name: $name !== '' ? $name : null,
            description: $description !== '' ? $description : null,
            manager_id: !empty($data['manager_id']) ? (int) $data['manager_id'] : null
        );
    }

    /**
     * $fallbackName is used when the name was left empty.
     */
    public function toLeadDto(string $fallbackName): LeadDto
    {
        $phones = $this->phones;

        return new LeadDto(
            name: $this->name ?? $fallbackName,
            phone: array_shift($phones),
            description: $this->description,
            manager_id: $this->manager_id,
            region_id: $this->region_id,
            city_id: $this->city_id,
            category_id: $this->category_id,
            extra_phones: $phones
        );
    }
}
