<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WorkResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'titulo' => $this->title,
            'descricao' => $this->description,
            'isbn' => $this->isbn,
            'editora' => $this->publisher,
            'paisOrigem' => $this->origin_country,
            'imagemUrl' => "/localhost:8000/api/{$this->image_path}",
            'peso' => [
                'bruto' => $this->gross_weight,
                'liquido' => $this->net_weight,
                'unidade' => $this->unit_weight,
            ],
            'instituicao' => new InstitutionResource($this->whenLoaded('institution')),
        ];
    }
}
