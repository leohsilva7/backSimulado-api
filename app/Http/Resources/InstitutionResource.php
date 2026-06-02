<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InstitutionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'nomeInstituicao' => $this->name,
            'enderecoInstituicao' => $this->address,
            'telefoneInstituicao' => $this->phone_number,
            'emailInstituicao' => $this->email,
            'ativa' => $this->is_active,
            'diretor' => new ContactResource($this->whenLoaded('diretor')),
            'contatoAdministrativo' => new ContactResource($this->whenLoaded('contatoAdministrativo')),
            'obras' => WorkResource::collection($this->whenLoaded('works')),
        ];
    }
}
