<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\VoitureResource;
use App\Http\Resources\CampusResource;

class EmployeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'       => $this->id,
            'nom'      => $this->nom,
            'prenom'   => $this->prenom,
            'email'    => $this->email,
            'voitures' => VoitureResource::collection($this->whenLoaded('voitures')),
            'campuses' => CampusResource::collection($this->whenLoaded('campuses')),
        ];
    }
}