<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AlatResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nama_alat' => $this->nama_alat,
            'kategori' => $this->kategori,
            'deskripsi' => $this->deskripsi,
            'harga_per_hari' => $this->harga_per_hari,
            'stok' => $this->stok,
            'gambar' => $this->gambar,
        ];
    }
}
