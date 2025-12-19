<?php
// app/Http/Resources/TaskResource.php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'          => $this->id,
            'title'       => $this->title,
            'description' => $this->description,
            'due_date'    => optional($this->due_date)->toDateString(),
            'user_id'     => $this->user_id,
            'created_at'  => $this->created_at->toAtomString(),
            'updated_at'  => $this->updated_at->toAtomString(),
        ];
    }
}
