<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteRequest extends Model
{
    public const STATUS_LABELS = [
        'new' => 'Mới tiếp nhận',
        'contacted' => 'Đã liên hệ',
        'quoted' => 'Đã gửi báo giá',
        'closed' => 'Hoàn tất / Đóng',
    ];

    public const SERVICE_LABELS = [
        'transport' => 'Vận tải hàng hóa',
        'advertising' => 'Quảng cáo',
        'combo' => 'Trọn gói vận chuyển & lắp đặt',
    ];

    protected $fillable = [
        'full_name',
        'phone',
        'email',
        'company',
        'service_type',
        'route_or_scope',
        'estimated_cost',
        'notes',
        'status',
    ];

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function getServiceLabelAttribute(): string
    {
        return self::SERVICE_LABELS[$this->service_type] ?? $this->service_type;
    }
}