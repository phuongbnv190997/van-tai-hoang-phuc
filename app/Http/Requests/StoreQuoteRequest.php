<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreQuoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'company' => ['nullable', 'string', 'max:150'],
            'service_type' => ['required', 'in:transport,advertising,combo'],
            'route_or_scope' => ['required', 'string', 'max:255'],
            'estimated_cost' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.required' => 'Vui lòng nhập họ và tên của bạn.',
            'phone.required' => 'Vui lòng nhập số điện thoại liên hệ.',
            'email.email' => 'Địa chỉ email chưa đúng định dạng.',
            'service_type.required' => 'Vui lòng chọn loại dịch vụ cần báo giá.',
            'route_or_scope.required' => 'Vui lòng nhập tuyến vận chuyển hoặc hạng mục thi công.',
        ];
    }
}