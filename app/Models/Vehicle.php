<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Vehicle extends Model
{
    protected $fillable = [
        'user_id', 'nickname', 'type', 'brand', 'model', 'year', 'plate_number', 'current_km',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function serviceLogs()
    {
        return $this->hasMany(ServiceLog::class)->orderByDesc('service_date');
    }

    /**
     * Hitung status reminder untuk setiap jenis servis yang berlaku pada kendaraan ini.
     * Mengembalikan array berisi: service_type, last_log, next_due_km, next_due_date, status.
     */
    public function serviceStatuses()
    {
        $serviceTypes = ServiceType::all();
        $result = [];

        foreach ($serviceTypes as $type) {
            $lastLog = $this->serviceLogs()
                ->where('service_type_id', $type->id)
                ->orderByDesc('service_date')
                ->orderByDesc('km_at_service')
                ->first();

            if (!$lastLog) {
                $result[] = [
                    'service_type' => $type,
                    'last_log' => null,
                    'next_due_km' => null,
                    'next_due_date' => null,
                    'status' => 'Belum Ada Data',
                ];
                continue;
            }

            $nextDueKm = $type->interval_km ? $lastLog->km_at_service + $type->interval_km : null;
            $nextDueDate = $type->interval_months
                ? Carbon::parse($lastLog->service_date)->addMonths($type->interval_months)
                : null;

            $status = 'Aman';

            $kmRemaining = $nextDueKm !== null ? $nextDueKm - $this->current_km : null;
            $daysRemaining = $nextDueDate !== null ? Carbon::now()->diffInDays($nextDueDate, false) : null;

            if (($kmRemaining !== null && $kmRemaining <= 0) || ($daysRemaining !== null && $daysRemaining <= 0)) {
                $status = 'Overdue';
            } elseif (($kmRemaining !== null && $kmRemaining <= 300) || ($daysRemaining !== null && $daysRemaining <= 14)) {
                $status = 'Segera';
            }

            $result[] = [
                'service_type' => $type,
                'last_log' => $lastLog,
                'next_due_km' => $nextDueKm,
                'next_due_date' => $nextDueDate,
                'status' => $status,
            ];
        }

        return $result;
    }

    /**
     * Ringkasan status paling kritis dari seluruh jenis servis (untuk badge di dashboard).
     */
    public function overallStatus(): string
    {
        $statuses = collect($this->serviceStatuses())->pluck('status');
        if ($statuses->contains('Overdue')) return 'Overdue';
        if ($statuses->contains('Segera')) return 'Segera';
        if ($statuses->contains('Aman')) return 'Aman';
        return 'Belum Ada Data';
    }
}
