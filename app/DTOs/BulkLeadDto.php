<?php

namespace App\DTOs;

/**
 * Several leads that share category, location, description and manager.
 */
class BulkLeadDto
{
    /**
     * @param array<int, array{name: ?string, phone: string}> $entries
     */
    public function __construct(
        public int $category_id,
        public int $region_id,
        public int $city_id,
        public array $entries,
        public ?string $description = null,
        public ?int $manager_id = null
    ) {}

    public static function fromArray(array $data): self
    {
        $description = isset($data['description']) ? trim($data['description']) : null;

        return new self(
            category_id: (int) $data['category_id'],
            region_id: (int) $data['region_id'],
            city_id: (int) $data['city_id'],
            entries: array_map(fn (array $entry) => [
                'name' => filled($entry['name'] ?? null) ? $entry['name'] : null,
                'phone' => $entry['phone'],
            ], $data['entries']),
            description: $description !== '' ? $description : null,
            manager_id: !empty($data['manager_id']) ? (int) $data['manager_id'] : null
        );
    }

    /**
     * One LeadDto per entry; $fallbackName builds a name for rows left without one.
     *
     * @param callable(int $position): string $fallbackName
     * @return LeadDto[]
     */
    public function toLeadDtos(callable $fallbackName): array
    {
        return array_map(fn (array $entry, int $index) => new LeadDto(
            name: $entry['name'] ?? $fallbackName($index + 1),
            phone: $entry['phone'],
            description: $this->description,
            manager_id: $this->manager_id,
            region_id: $this->region_id,
            city_id: $this->city_id,
            category_id: $this->category_id
        ), $this->entries, array_keys($this->entries));
    }
}
