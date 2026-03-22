<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\CampusResource;
use App\Http\Resources\EmployeResource;
use App\Http\Resources\VoitureResource;

class TrajetResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
        'id'                  => $this->id,
        'date_time_depart'    => $this->date_time_depart,
        'date_time_arrivee'   => $this->date_time_arrivee,
        'campus_depart'       => new CampusResource($this->whenLoaded('campusDepart')),
        'campus_arrivee'      => new CampusResource($this->whenLoaded('campusArrivee')),
        'conducteur'          => new EmployeResource($this->whenLoaded('conducteur')),
        'voiture'             => new VoitureResource($this->whenLoaded('voiture')),
    ];
    }
}
