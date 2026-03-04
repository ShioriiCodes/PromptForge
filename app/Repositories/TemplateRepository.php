<?php

namespace App\Repositories;

use App\Models\Template;
use Illuminate\Database\Eloquent\Collection;

class TemplateRepository
{
    /**
     * Get all active templates.
     */
    public function getAllActive(): Collection
    {
        return Template::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    /**
     * Get all templates (for admin).
     */
    public function getAll(): Collection
    {
        return Template::query()
            ->orderBy('name')
            ->get();
    }

    /**
     * Find template by slug.
     */
    public function findBySlug(string $slug): ?Template
    {
        return Template::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->first();
    }
}
