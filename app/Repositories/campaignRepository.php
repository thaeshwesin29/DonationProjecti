<?php

namespace App\Repositories;

use Illuminate\Support\Collection;
use App\Contracts\campaignInterface;


class campaignRepository extends baseRepository implements campaignInterface
{
    public function __construct()
    {
        parent::__construct(class_basename("Campaign"));
    }
    public function getcampaignbyId($campaignId)
    {
        return $this->currentModel->find($campaignId);
    }

    public function filter(array $filters)
    {
        return $this->currentModel->where('status', 'active')->get();

        if (!empty($filters['type_id'])) {
            $query->where('type_id', $filters['type_id']);
        }

        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (!empty($filters['start_date']) && !empty($filters['end_date'])) {
            $query->whereBetween('created_at', [$filters['start_date'], $filters['end_date']]);
        }

        return $query->get();
    }

    public function getFeaturedCampaignsByType(string $type, int $limit): Collection
    {
        return $this->currentModel->newQuery()
            ->where('type_id', $type)
            ->whereIn('status_id', [2, 3, 5, 8])
            ->whereRaw('current_amount >= goal_amount * 0.5')
            ->orderByRaw('current_amount / goal_amount DESC')
            ->limit($limit)
            ->get();
    }

    public function getAlphabeticalCampaignsByType(string $type, int $limit, array $excludeIds = []): Collection
    {
        return $this->currentModel->newQuery()
                ->where('type_id', $type)
                ->whereIn('status_id', [2, 3, 5, 8])
                ->whereNotIn('id', $excludeIds)
                ->orderBy('title')
                ->limit($limit)
                ->get();
    }

}
