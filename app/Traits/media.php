<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Model;
use App\Models\Type;

trait Media
{
    public function attachMedia(Model $model, \Illuminate\Http\UploadedFile $file, string $typeName): void
    {
        $type = Type::where('name', $typeName)->first();
        if (!$type) return;

        $folder = "uploads/{$model->getTable()}";
        $filePath = $file->store($folder, 'public');
        $model->medias()->create([
            'type_id' => $type->id,
            'url' => $filePath,
        ]);
    }
}

