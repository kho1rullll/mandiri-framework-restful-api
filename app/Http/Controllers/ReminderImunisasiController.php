<?php

namespace App\Http\Controllers;

use App\Models\ReminderImunisasi;
use App\Http\Requests\StoreReminderImunisasiRequest;
use App\Http\Resources\ReminderImunisasiResource;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ReminderImunisasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = ReminderImunisasi::query();

        // Fitur Filter Jenis Vaksin
        if ($request->has('vaccine')) {
            $query->where('jenis_vaksin', 'like', '%' . $request->vaccine . '%');
        }

        // Fitur Filter Rentang Tanggal
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('tanggal_jadwal', [$request->start_date, $request->end_date]);
        }

        if ($request->expectsJson() || $request->is('api/*')) {
            $reminders = $query->paginate(10);
            return ReminderImunisasiResource::collection($reminders);
        }

        $dataReminder = $query->get();
        return response()->json($dataReminder);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreReminderImunisasiRequest $request)
    {
        $data = $request->validated();

        if ($request->expectsJson() || $request->is('api/*')) {
            $reminder = ReminderImunisasi::create([
                'nama_anak' => $data['child_name'],
                'jenis_vaksin' => $data['vaccine_type'],
                'tanggal_jadwal' => $data['schedule_date'],
                'status_imunisasi' => $data['status'],
                'catatan' => $data['notes'] ?? null,
            ]);

            return (new ReminderImunisasiResource($reminder))
                ->additional(['message' => 'Reminder imunisasi berhasil dicatat'])
                ->response()
                ->setStatusCode(201);
        }

        $reminder = ReminderImunisasi::create($data);
        return response()->json(['message' => 'Reminder imunisasi berhasil dicatat', 'data' => $reminder], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $reminder = ReminderImunisasi::findOrFail($id);
            return new ReminderImunisasiResource($reminder);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'error' => 'Resource tidak ditemukan',
                'message' => 'Data reminder imunisasi dengan ID ' . $id . ' tidak ada di sistem.'
            ], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreReminderImunisasiRequest $request, $id)
    {
        try {
            $reminder = ReminderImunisasi::findOrFail($id);
            $data = $request->validated();

            if ($request->expectsJson() || $request->is('api/*')) {
                $reminder->update([
                    'nama_anak' => $data['child_name'],
                    'jenis_vaksin' => $data['vaccine_type'],
                    'tanggal_jadwal' => $data['schedule_date'],
                    'status_imunisasi' => $data['status'],
                    'catatan' => $data['notes'] ?? null,
                ]);
                return new ReminderImunisasiResource($reminder);
            }

            $reminder->update($data);
            return response()->json(['message' => 'Reminder imunisasi berhasil diperbarui', 'data' => $reminder], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'error' => 'Resource tidak ditemukan',
                'message' => 'Data reminder imunisasi dengan ID ' . $id . ' tidak ada di sistem.'
            ], 404);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        try {
            $reminder = ReminderImunisasi::findOrFail($id);
            $reminder->delete();

            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'message' => 'Reminder imunisasi berhasil dihapus'
                ], 200);
            }

            return response()->json(['message' => 'Reminder imunisasi berhasil dihapus'], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'error' => 'Resource tidak ditemukan',
                'message' => 'Data reminder imunisasi dengan ID ' . $id . ' tidak ada di sistem.'
            ], 404);
        }
    }
}
