<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

class ProjectResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'title'        => $this->judul,
            'slug'         => $this->slug,
            'summary'      => $this->short_description ?? Str::limit($this->deskripsi, 120),
            'thumbnail'    => $this->thumbnail ? asset('storage/'.$this->thumbnail) : null,
            'category'     => $this->category?->name,
            'technologies' => $this->technologies->pluck('name'),
        ];
    }
}
