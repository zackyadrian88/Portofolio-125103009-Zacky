<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PortofolioResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'profil_id' => $this->profil_id,
            'judul' => $this->judul,
            'tahun' => $this->tahun,
            'kategori' => $this->kategori,
            'deskripsi' => $this->deskripsi,
            'link_demo' => $this->link_demo,
            'link_github' => $this->link_github,
            'link_detail' => $this->link_detail,
            'urutan' => $this->urutan,
        ];
    }
}
