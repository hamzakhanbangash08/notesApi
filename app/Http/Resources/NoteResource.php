<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class NoteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'title'      => $this->title,
            'content'    => $this->content,
            'tags'       => $this->tags->pluck('name'), // only tag names

            // multiple attachments
            'attachments' => $this->attachments->map(function ($file) {
                return [
                    'id'   => $file->id,
                    'url'  => asset($file->file_path), // direct /public path
                    'type' => $file->file_type,
                ];
            }),


            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at->toDateTimeString(),
        ];
    }
}
