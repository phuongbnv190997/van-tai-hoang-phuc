<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'title' => 'Vận chuyển thiết bị dây chuyền & vật tư khu công nghiệp',
                'category' => 'transport',
                'category_label' => 'Vận tải hàng hóa',
                'client' => 'Hệ thống kho vận miền Bắc',
                'location' => 'Mỹ Hào, Hưng Yên – Hải Phòng – Bắc Ninh',
                'duration' => 'Hợp đồng định kỳ 12 tháng',
                'image_url' => 'https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?auto=format&fit=crop&w=1000&q=80',
                'image_path' => null,
                'summary' => 'Điều phối xe tải mui bạt và xe chuyên dụng giao nhận hàng công nghiệp, hàng pallet đúng khung giờ ca sản xuất.',
                'scope' => 'Khảo sát tải trọng, lập lịch chạy tuyến liên tỉnh, giám sát hành trình GPS và bàn giao chứng từ điện tử.',
                'result' => 'Tỷ lệ giao đúng hẹn đạt 99,2%, giảm chi phí chuyến rỗng nhờ tối ưu tuyến khứ hồi.',
                'sort_order' => 1,
            ],
            [
                'title' => 'Thi công biển hiệu mặt dựng & bộ nhận diện chuỗi cửa hàng',
                'category' => 'advertising',
                'category_label' => 'Quảng cáo',
                'client' => 'Chuỗi bán lẻ & dịch vụ tiêu dùng',
                'location' => 'Hưng Yên, Hà Nội & các tỉnh lân cận',
                'duration' => '18 ngày triển khai',
                'image_url' => 'https://images.unsplash.com/photo-1563986768609-322da13575f3?auto=format&fit=crop&w=1000&q=80',
                'image_path' => null,
                'summary' => 'Gia công khung sắt mạ kẽm, ốp alu, chữ nổi mica LED và lắp đặt đồng bộ nhận diện mặt tiền cho chuỗi điểm bán.',
                'scope' => 'Đo đạc thực tế, dựng phối cảnh kỹ thuật, sản xuất tại xưởng và thi công an toàn ban đêm/ngoài giờ.',
                'result' => 'Hoàn thiện 100% điểm bán trước ngày khai trương, tăng khả năng nhận diện từ xa rõ rệt.',
                'sort_order' => 2,
            ],
            [
                'title' => 'Trọn gói vận chuyển & lắp đặt booth sự kiện, POSM toàn tuyến',
                'category' => 'transport',
                'category_label' => 'Vận tải & Triển khai',
                'client' => 'Nhãn hàng FMCG & thiết bị gia dụng',
                'location' => 'Hà Nội – Hưng Yên – Thanh Hóa – Nghệ An',
                'duration' => 'Chiến dịch 3 tuần',
                'image_url' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1000&q=80',
                'image_path' => null,
                'summary' => 'Đóng gói chống sốc cụm trưng bày, vận chuyển liên tỉnh bằng xe thùng kín và dựng lắp trực tiếp tại điểm trưng bày.',
                'scope' => 'Phân loại theo từng điểm giao, bốc xếp an toàn, lắp ráp hoàn chỉnh và chụp ảnh nghiệm thu từng địa điểm.',
                'result' => 'Không phát sinh trầy xước hay hư hỏng vật tư trưng bày trong suốt hành trình.',
                'sort_order' => 3,
            ],
            [
                'title' => 'Sản xuất & lắp đặt pano, hộp đèn và biển chỉ dẫn nhà máy',
                'category' => 'advertising',
                'category_label' => 'Quảng cáo',
                'client' => 'Doanh nghiệp sản xuất & logistics',
                'location' => 'Hưng Yên & Hải Dương',
                'duration' => '10 ngày thi công',
                'image_url' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1000&q=80',
                'image_path' => null,
                'summary' => 'Thiết kế hệ thống biển cảnh báo an toàn, biển phân khu kho bãi, biển cổng chào và hộp đèn chịu thời tiết.',
                'scope' => 'Chọn vật liệu chống ăn mòn ngoài trời, gia công chính xác, neo cố định chắc chắn và kiểm tra điện chiếu sáng.',
                'result' => 'Đáp ứng tiêu chuẩn an toàn trực quan nhà xưởng và vận hành ổn định quanh năm.',
                'sort_order' => 4,
            ],
        ];

        foreach ($projects as $project) {
            Project::updateOrCreate(['title' => $project['title']], $project);
        }
    }
}