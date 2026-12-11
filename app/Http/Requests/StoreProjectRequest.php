<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'category' => ['required', 'in:transport,advertising'],
            'category_label' => ['nullable', 'string', 'max:100'],
            'client' => ['required', 'string', 'max:150'],
            'location' => ['required', 'string', 'max:180'],
            'duration' => ['required', 'string', 'max:120'],
            'image_url' => ['nullable', 'url', 'max:500'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'summary' => ['required', 'string', 'max:2000'],
            'scope' => ['required', 'string', 'max:2000'],
            'result' => ['required', 'string', 'max:2000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Vui lòng nhập tên dự án.',
            'category.required' => 'Vui lòng chọn nhóm dịch vụ.',
            'client.required' => 'Vui lòng nhập tên khách hàng.',
            'location.required' => 'Vui lòng nhập khu vực triển khai.',
            'duration.required' => 'Vui lòng nhập thời gian thực hiện.',
            'image_url.url' => 'Đường dẫn ảnh URL chưa hợp lệ.',
            'image_file.image' => 'Tệp tải lên phải là hình ảnh.',
            'image_file.max' => 'Dung lượng ảnh tối đa là 4MB.',
            'summary.required' => 'Vui lòng nhập tóm tắt dự án.',
            'scope.required' => 'Vui lòng nhập phạm vi công việc.',
            'result.required' => 'Vui lòng nhập kết quả đạt được.',
        ];
    }
}