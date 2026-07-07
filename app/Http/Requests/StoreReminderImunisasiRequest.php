<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReminderImunisasiRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        if ($this->expectsJson() || $this->is('api/*')) {
            return [
                'child_name' => 'required|string|max:255',
                'vaccine_type' => 'required|string|max:255',
                'schedule_date' => 'required|date',
                'status' => 'required|string|max:255',
                'notes' => 'nullable|string',
            ];
        }

        return [
            'nama_anak' => 'required|string|max:255',
            'jenis_vaksin' => 'required|string|max:255',
            'tanggal_jadwal' => 'required|date',
            'status_imunisasi' => 'required|string|max:255',
            'catatan' => 'nullable|string',
        ];
    }
}
