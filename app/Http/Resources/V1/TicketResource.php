<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */


    public function toArray(Request $request): array
    {
        return [
            'type' => 'ticket',
            'id' => $this->id,
            $this->mergeWhen($this->id % 2 == 0, [
                'doubled' => $this->id * 2,
                'x10' => $this->id * 10,
            ]),
            'user' => $this->user,
            'status' => $this->status,

        ];
    }
}
