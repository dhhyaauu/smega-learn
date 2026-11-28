<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Log;

class AuditLog extends Model
{
    protected $fillable = [
        'user_id',
        'action',
        'model',
        'model_id',
        'description',
        'ip_address',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function record(
        string $action,
        string $description,
        ?string $model = null,
        ?int $modelId = null
    ): void {
        try {
            self::create([
                'user_id' => auth()->id(),
                'action' => $action,
                'model' => $model,
                'model_id' => $modelId,
                'description' => $description,
                'ip_address' => Request::ip(),
            ]);
        } catch (\Throwable $e) {
            Log::error('AuditLog gagal: ' . $e->getMessage(), [
                'action' => $action,
                'exception' => $e,
            ]);
        }
    }
}
