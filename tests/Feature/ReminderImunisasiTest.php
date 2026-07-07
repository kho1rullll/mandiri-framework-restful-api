<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\ReminderImunisasi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReminderImunisasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_get_all_reminders_without_token_fails()
    {
        $response = $this->getJson('/api/reminders');
        $response->assertStatus(401);
    }

    public function test_get_all_reminders_with_token_succeeds()
    {
        $user = User::factory()->create();
        $token = $user->createToken('auth_token')->plainTextToken;

        ReminderImunisasi::create([
            'nama_anak' => 'Ahmad',
            'jenis_vaksin' => 'BCG',
            'tanggal_jadwal' => '2026-08-10',
            'status_imunisasi' => 'Terjadwal',
            'catatan' => 'Pemberian vaksin BCG pertama'
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/reminders');

        $response->assertStatus(200)
                 ->assertJsonCount(1, 'data')
                 ->assertJsonPath('data.0.child_name', 'Ahmad')
                 ->assertJsonPath('data.0.vaccine_type', 'BCG')
                 ->assertJsonPath('data.0.schedule_date', '2026-08-10')
                 ->assertJsonPath('data.0.status', 'Terjadwal')
                 ->assertJsonPath('data.0.notes', 'Pemberian vaksin BCG pertama');
    }

    public function test_can_filter_reminders()
    {
        $user = User::factory()->create();
        $token = $user->createToken('auth_token')->plainTextToken;

        ReminderImunisasi::create([
            'nama_anak' => 'Ahmad',
            'jenis_vaksin' => 'BCG',
            'tanggal_jadwal' => '2026-08-10',
            'status_imunisasi' => 'Terjadwal'
        ]);

        ReminderImunisasi::create([
            'nama_anak' => 'Budi',
            'jenis_vaksin' => 'Polio',
            'tanggal_jadwal' => '2026-08-15',
            'status_imunisasi' => 'Selesai'
        ]);

        // Filter by vaccine name
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/reminders?vaccine=BCG');

        $response->assertStatus(200)
                 ->assertJsonCount(1, 'data')
                 ->assertJsonPath('data.0.child_name', 'Ahmad');

        // Filter by date range
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/reminders?start_date=2026-08-12&end_date=2026-08-18');

        $response->assertStatus(200)
                 ->assertJsonCount(1, 'data')
                 ->assertJsonPath('data.0.child_name', 'Budi');
    }

    public function test_user_can_create_reminder()
    {
        $user = User::factory()->create();
        $token = $user->createToken('auth_token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/reminders', [
            'child_name' => 'Cici',
            'vaccine_type' => 'DPT',
            'schedule_date' => '2026-09-01',
            'status' => 'Terjadwal',
            'notes' => 'Vaksin DPT-1'
        ]);

        $response->assertStatus(201)
                 ->assertJsonPath('data.child_name', 'Cici')
                 ->assertJsonPath('data.vaccine_type', 'DPT')
                 ->assertJsonPath('data.schedule_date', '2026-09-01')
                 ->assertJsonPath('data.status', 'Terjadwal')
                 ->assertJsonPath('data.notes', 'Vaksin DPT-1');

        $this->assertDatabaseHas('reminder_imunisasis', [
            'nama_anak' => 'Cici',
            'jenis_vaksin' => 'DPT',
            'tanggal_jadwal' => '2026-09-01',
            'status_imunisasi' => 'Terjadwal',
            'catatan' => 'Vaksin DPT-1'
        ]);
    }

    public function test_user_can_update_reminder()
    {
        $user = User::factory()->create();
        $token = $user->createToken('auth_token')->plainTextToken;

        $reminder = ReminderImunisasi::create([
            'nama_anak' => 'Dedi',
            'jenis_vaksin' => 'Hepatitis B',
            'tanggal_jadwal' => '2026-08-01',
            'status_imunisasi' => 'Terjadwal'
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->putJson("/api/reminders/{$reminder->id}", [
            'child_name' => 'Dedi Wijaya',
            'vaccine_type' => 'Hepatitis B',
            'schedule_date' => '2026-08-02',
            'status' => 'Selesai',
            'notes' => 'Sudah diberikan sore hari'
        ]);

        $response->assertStatus(200)
                 ->assertJsonPath('data.child_name', 'Dedi Wijaya')
                 ->assertJsonPath('data.vaccine_type', 'Hepatitis B')
                 ->assertJsonPath('data.schedule_date', '2026-08-02')
                 ->assertJsonPath('data.status', 'Selesai')
                 ->assertJsonPath('data.notes', 'Sudah diberikan sore hari');

        $this->assertDatabaseHas('reminder_imunisasis', [
            'id' => $reminder->id,
            'nama_anak' => 'Dedi Wijaya',
            'jenis_vaksin' => 'Hepatitis B',
            'tanggal_jadwal' => '2026-08-02',
            'status_imunisasi' => 'Selesai',
            'catatan' => 'Sudah diberikan sore hari'
        ]);
    }

    public function test_user_can_delete_reminder()
    {
        $user = User::factory()->create();
        $token = $user->createToken('auth_token')->plainTextToken;

        $reminder = ReminderImunisasi::create([
            'nama_anak' => 'Eri',
            'jenis_vaksin' => 'Campak',
            'tanggal_jadwal' => '2026-08-20',
            'status_imunisasi' => 'Terjadwal'
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->deleteJson("/api/reminders/{$reminder->id}");

        $response->assertStatus(200)
                 ->assertJsonPath('message', 'Reminder imunisasi berhasil dihapus');

        $this->assertDatabaseMissing('reminder_imunisasis', [
            'id' => $reminder->id,
        ]);
    }

    public function test_validation_error_handler_reminders()
    {
        $user = User::factory()->create();
        $token = $user->createToken('auth_token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/reminders', [
            'child_name' => '', // invalid
            'vaccine_type' => '', // invalid
            'schedule_date' => 'invalid-date', // invalid
            'status' => '', // invalid
        ]);

        $response->assertStatus(422)
                 ->assertJsonStructure(['message', 'errors'])
                 ->assertJsonPath('message', 'Data yang dikirim tidak valid');
    }
}
