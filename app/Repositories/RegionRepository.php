<?php

namespace App\Repositories;

use App\Models\City;
use App\Models\Region;
use Illuminate\Database\Eloquent\Collection;

class RegionRepository
{
    public function getAllWithCities(): Collection
    {
        return Region::with(['cities' => fn ($query) => $query->orderBy('name')])
            ->orderBy('name')
            ->get();
    }

    public function findCityById(int $id): City
    {
        return City::findOrFail($id);
    }
}
