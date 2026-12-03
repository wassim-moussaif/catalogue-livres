<?php 
namespace App\Http\Resources;
use Illuminate\http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class BookResource extends JsonResource
{ 
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'author' => $this->author,
            'price' => $this->price,
            'available' => (bool) $this->available,
        ];
    }
}