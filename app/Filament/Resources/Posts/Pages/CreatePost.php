<?php

namespace App\Filament\Resources\Posts\Pages;

use App\Filament\Resources\Posts\PostResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePost extends CreateRecord
{
    protected static string $resource = PostResource::class;
    protected function afterCreate(): void
    {
        $photos =$this->data['photos'] ?? [];
        
        if (!empty($photos)) {
            $galery = Galery::create([
                'post_id' => $this->record->id,
                'position' => 1,
                'status' => true,
            ]);

            foreach ($photos as $photo) {
                $foto = Foto::create([
                    'galery_id' => $galery->id,
                    'file' => $photo,
                    'judul' => null,
                ]);
            }
            
        }
    }
}
