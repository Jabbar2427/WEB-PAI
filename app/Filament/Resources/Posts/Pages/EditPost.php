<?php

namespace App\Filament\Resources\Posts\Pages;

use App\Filament\Resources\Posts\PostResource;
use App\Models\Foto;
use App\Models\Galery;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPost extends EditRecord
{
    protected static string $resource = PostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function afterUpdate(): void
    {
        $photos =$this->data['photos'] ?? [];
        
        if (!empty($photos)) {
            $galery = Galery::firstOrCreate([
               ['post_id' => $this->record->id],
               ['position' => 1, 'status' => true]
               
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
