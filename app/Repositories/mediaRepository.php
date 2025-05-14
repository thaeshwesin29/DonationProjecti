<?php

namespace App\Repositories;

use App\Contracts\mediaInterface;
use Illuminate\Support\Collection;
use App\Contracts\categoryInterface;

class mediaRepository extends baseRepository implements mediaInterface
{
    public function __construct()
    {
        parent::__construct(class_basename("media"));
    }
    public function getmediabyId($mediaId)
    {
        return $this->currentModel->find($mediaId);
    }
}
