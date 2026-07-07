<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReminderImunisasiResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'child_name' => $this->nama_anak,
            'vaccine_type' => $this->jenis_vaksin,
            'schedule_date' => $this->tanggal_jadwal,
            'status' => $this->status_imunisasi,
            'notes' => $this->catatan,
            'created_format' => $this->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
