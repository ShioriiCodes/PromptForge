<?php

namespace App\Repositories;

use App\Models\Generation;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class GenerationRepository
{
    /**
     * Get paginated generations for a user.
     */
    public function getForUser(User $user, int $perPage = 15): LengthAwarePaginator
    {
        return Generation::query()
            ->where('user_id', $user->id)
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Get recent generations for a user (e.g. for dashboard).
     */
    public function getRecentForUser(User $user, int $limit = 10): Collection
    {
        return Generation::query()
            ->where('user_id', $user->id)
            ->latest()
            ->limit($limit)
            ->get();
    }

    /**
     * Get total generation count for a user.
     */
    public function getTotalCountForUser(User $user): int
    {
        return Generation::query()
            ->where('user_id', $user->id)
            ->count();
    }

    /**
     * Get most used tool for a user.
     */
    public function getMostUsedToolForUser(User $user): ?string
    {
        $top = Generation::query()
            ->where('user_id', $user->id)
            ->selectRaw('tool, count(*) as count')
            ->groupBy('tool')
            ->orderByDesc('count')
            ->first();

        return $top?->tool;
    }

    /**
     * Get generations count by tool for a user (for charts).
     */
    public function getCountByToolForUser(User $user): Collection
    {
        return Generation::query()
            ->where('user_id', $user->id)
            ->selectRaw('tool, count(*) as count')
            ->groupBy('tool')
            ->orderByDesc('count')
            ->get();
    }
}
