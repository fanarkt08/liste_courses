<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $base = url('/api/items/' . $this->id);

        return [
            'id'   => $this->id,
            'name' => $this->name,
            '_links' => [
                'self'   => ['href' => $base,               'method' => 'GET'],
                'update' => ['href' => $base,               'method' => 'PUT'],
                'delete' => ['href' => $base,               'method' => 'DELETE'],
                'list'   => ['href' => url('/api/list'),    'method' => 'GET'],
            ],
        ];
    }
}
