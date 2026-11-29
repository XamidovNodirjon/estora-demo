<?php

namespace App\DTOs;

class LeadDto
{
    public function __construct(
        public string $name,
        public string $phone,
        public ?string $description = null,
        public ?int $manager_id = null,
        public ?int $region_id = null,
        public ?int $city_id = null,
        public ?int $category_id = null
    ) {}

    public static function fromArray(array $data): self
    {
        $description = isset($data['description']) ? trim($data['description']) : null;

        return new self(
            name: trim($data['name']),
            phone: trim($data['phone']),
            description: $description !== '' ? $description : null,
            manager_id: self::nullableInt($data, 'manager_id'),
            region_id: self::nullableInt($data, 'region_id'),
            city_id: self::nullableInt($data, 'city_id'),
            category_id: self::nullableInt($data, 'category_id')
        );
    }

    /**
     * Columns of the leads table only (manager assignment lives in the polymorphic pivot).
     */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'phone' => $this->phone,
            'description' => $this->description,
            'region_id' => $this->region_id,
            'city_id' => $this->city_id,
            'category_id' => $this->category_id,
        ];
    }

    private static function nullableInt(array $data, string $key): ?int
    {
        return !empty($data[$key]) ? (int) $data[$key] : null;
    }
}
