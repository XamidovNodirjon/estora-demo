<?php

namespace App\DTOs;

class LeadDto
{
    /**
     * @param string[] $extra_phones additional numbers besides the main phone
     */
    public function __construct(
        public string $name,
        public string $phone,
        public ?string $description = null,
        public ?int $manager_id = null,
        public ?int $region_id = null,
        public ?int $city_id = null,
        public ?int $category_id = null,
        public array $extra_phones = []
    ) {}

    /**
     * Accepts either "phones" (list, first one is the main number) or a single "phone".
     */
    public static function fromArray(array $data): self
    {
        $description = isset($data['description']) ? trim($data['description']) : null;
        $phones = self::phoneList($data);

        return new self(
            name: trim($data['name']),
            phone: array_shift($phones),
            description: $description !== '' ? $description : null,
            manager_id: self::nullableInt($data, 'manager_id'),
            region_id: self::nullableInt($data, 'region_id'),
            city_id: self::nullableInt($data, 'city_id'),
            category_id: self::nullableInt($data, 'category_id'),
            extra_phones: $phones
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
            'extra_phones' => $this->extra_phones ?: null,
            'description' => $this->description,
            'region_id' => $this->region_id,
            'city_id' => $this->city_id,
            'category_id' => $this->category_id,
        ];
    }

    /**
     * Trimmed, non-empty, unique numbers; the main phone is always first.
     *
     * @return string[]
     */
    public static function phoneList(array $data): array
    {
        $phones = isset($data['phones']) && is_array($data['phones'])
            ? $data['phones']
            : [$data['phone'] ?? ''];

        return array_values(array_unique(array_filter(
            array_map(fn ($phone) => is_scalar($phone) ? trim((string) $phone) : '', $phones),
            fn (string $phone) => $phone !== ''
        )));
    }

    private static function nullableInt(array $data, string $key): ?int
    {
        return !empty($data[$key]) ? (int) $data[$key] : null;
    }
}
