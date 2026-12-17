<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

/** Pembungkus ResourceCollection dengan format JSON konsisten { success, message, data, meta }. */
class ApiCollection extends ResourceCollection
{
    public function __construct(mixed $resource, string $collectsClass, private string $message = 'Berhasil mengambil data.')
    {
        $this->collects = $collectsClass;
        parent::__construct($resource);
    }

    public function toArray(Request $request): array
    {
        return [
            'success' => true,
            'message' => $this->message,
            'data' => $this->collection,
        ];
    }
}
