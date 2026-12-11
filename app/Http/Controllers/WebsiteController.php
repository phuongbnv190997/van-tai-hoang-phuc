<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreQuoteRequest;
use App\Models\Project;
use App\Models\QuoteRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WebsiteController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->query('category', 'all');

        $projectsQuery = Project::orderBy('sort_order')->orderBy('id');
        if (in_array($category, ['transport', 'advertising'], true)) {
            $projectsQuery->where('category', $category);
        }

        $projects = $projectsQuery->get();

        $companyInfo = [
            'name' => 'Công ty Vận tải Quảng cáo Hoàng Phúc',
            'short_name' => 'Hoàng Phúc',
            'tagline' => 'Công ty Vận tải Quảng cáo Hoàng Phúc',
            'hotline' => '0333797968',
            'hotline_raw' => '0333797968',
            'email' => 'lienhe@vantaiquangcaohoangphuc.vn',
            'address' => 'Thị xã Mỹ Hào, tỉnh Hưng Yên',
            'hours' => 'Các ngày trong tuần (Hỗ trợ điều xe & thi công theo lịch)',
        ];

        $stats = [
            ['value' => '10+', 'label' => 'Năm kinh nghiệm vận hành'],
            ['value' => '99,2%', 'label' => 'Tỷ lệ giao hàng đúng hẹn'],
            ['value' => '100+', 'label' => 'Công trình & chuyến hàng lớn'],
            ['value' => '24/7', 'label' => 'Điều phối & hỗ trợ tuyến'],
        ];

        return view('home', compact('projects', 'category', 'companyInfo', 'stats'));
    }

    public function projectDetail(Project $project): JsonResponse
    {
        return response()->json([
            'id' => $project->id,
            'title' => $project->title,
            'category' => $project->category,
            'category_label' => $project->category_label,
            'client' => $project->client,
            'location' => $project->location,
            'duration' => $project->duration,
            'image_url' => $project->display_image,
            'summary' => $project->summary,
            'scope' => $project->scope,
            'result' => $project->result,
        ]);
    }

    public function storeQuote(StoreQuoteRequest $request): JsonResponse
    {
        $quote = QuoteRequest::create($request->validated());

        return response()->json([
            'ok' => true,
            'message' => 'Đã tiếp nhận yêu cầu báo giá của bạn. Hoàng Phúc sẽ liên hệ tư vấn sớm nhất.',
            'data' => [
                'id' => $quote->id,
                'full_name' => $quote->full_name,
            ],
        ], 201);
    }
}