<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class AuditService
{
    public function log(string $aksi, ?string $modelType = null, ?int $modelId = null, ?array $dataLama = null, ?array $dataBaru = null): void
    {
        AuditLog::create([
            'user_id'    => Auth::id(),
            'aksi'       => $aksi,
            'model_type' => $modelType,
            'model_id'   => $modelId,
            'data_lama'  => $dataLama,
            'data_baru'  => $dataBaru,
            'ip_address' => request()->ip(),
            'user_agent' => substr((string) request()->userAgent(), 0, 255),
        ]);
    }
}
