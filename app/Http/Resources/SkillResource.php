<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SkillResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'profil_id' => $this->profil_id,
            'kategori' => $this->kategori,
            'nama_skill' => $this->nama_skill,
            'urutan' => $this->urutan,
        ];
    }
}
