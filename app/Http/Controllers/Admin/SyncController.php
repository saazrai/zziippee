<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\ExamSetting;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\ProductType;
use App\Models\Vendor;
use App\Services\GoogleSheetsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use Throwable;

class SyncController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/Sync', [
            'courses' => Course::where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name', 'code']),
        ]);
    }

    public function compare(Request $request): JsonResponse
    {
        if (function_exists('set_time_limit')) {
            @set_time_limit(0);
        }

        $vendorsSheetName = trim((string) $request->input('vendors_sheet', 'Vendors')) ?: 'Vendors';
        $coursesSheetName = trim((string) $request->input('courses_sheet', 'Courses')) ?: 'Courses';
        $productsSheetName = trim((string) $request->input('products_sheet', 'Products')) ?: 'Products';
        $productTypesSheetName = trim((string) $request->input('product_types_sheet', 'Product Types')) ?: 'Product Types';

        $googleSheets = app(GoogleSheetsService::class);

        $sheetsData = [
            'vendors' => $this->inspectSheet($googleSheets, $vendorsSheetName, ['Vendors']),
            'courses' => $this->inspectSheet($googleSheets, $coursesSheetName, ['Courses', 'Exam Settings']),
            'products' => $this->inspectSheet($googleSheets, $productsSheetName, ['Products', 'Prices', 'Types']),
            'product_types' => $this->inspectSheet($googleSheets, $productTypesSheetName, ['Product Types', 'Types']),
        ];

        $dbData = [
            'vendors' => [
                'count' => Vendor::count(),
                'items' => Vendor::orderBy('sort_order')->orderBy('name')->get(['id', 'code', 'name', 'website', 'is_active', 'sort_order']),
            ],
            'courses' => [
                'count' => Course::count(),
                'items' => Course::with('vendor:id,code,name', 'courseLevel:id,code,name')->orderBy('code')->get(['id', 'vendor_id', 'code', 'name', 'course_level_id', 'is_active']),
            ],
            'exam_settings' => [
                'count' => ExamSetting::count(),
                'items' => ExamSetting::with(['course:id,code,name', 'examType:id,name'])->get(['id', 'course_id', 'exam_type_id', 'question_count', 'duration_minutes', 'passing_percentage', 'is_active']),
            ],
            'products' => [
                'count' => Product::count(),
                'items' => Product::with('course:id,code,name')->orderBy('name')->get(['id', 'course_id', 'name', 'slug', 'is_active', 'starts_at', 'ends_at']),
            ],
            'prices' => [
                'count' => ProductPrice::count(),
                'items' => ProductPrice::with('product:id,name')->get(['id', 'product_id', 'price', 'currency_code', 'plan', 'duration', 'is_active']),
            ],
            'product_types' => [
                'count' => ProductType::count(),
                'items' => ProductType::orderBy('name')->get(['id', 'name', 'slug', 'description', 'is_active']),
            ],
            'product_type_links' => [
                'count' => DB::table('product_product_type')->count(),
                'items' => DB::table('product_product_type')
                    ->join('products', 'product_product_type.product_id', '=', 'products.id')
                    ->join('product_types', 'product_product_type.product_type_id', '=', 'product_types.id')
                    ->select('product_product_type.id', 'products.name as product_name', 'product_types.name as type_name', 'product_product_type.sort_order')
                    ->orderBy('products.name')
                    ->get(),
            ],
        ];

        return response()->json([
            'db' => $dbData,
            'sheets' => $sheetsData,
        ]);
    }

    /**
     * @param  array<int, string>  $tabNames
     * @return array<string, mixed>
     */
    private function inspectSheet(GoogleSheetsService $googleSheets, string $sheetName, array $tabNames): array
    {
        try {
            $spreadsheetId = $googleSheets->findSpreadsheetByName($sheetName);
            $result = [
                'sheet_name' => $sheetName,
                'spreadsheet_id' => $spreadsheetId,
                'tabs' => [],
                'error' => null,
            ];

            foreach ($tabNames as $tabName) {
                try {
                    $rows = $googleSheets->readTab($spreadsheetId, $tabName);
                    if (! empty($rows)) {
                        $count = max(0, count($rows) - 1);
                        $result['tabs'][$tabName] = [
                            'row_count' => $count,
                            'header' => $rows[0] ?? [],
                            'rows' => array_slice($rows, 1, 100),
                        ];
                    } else {
                        $result['tabs'][$tabName] = [
                            'row_count' => 0,
                            'header' => [],
                            'rows' => [],
                        ];
                    }
                } catch (Throwable $e) {
                    $result['tabs'][$tabName] = [
                        'row_count' => 0,
                        'header' => [],
                        'rows' => [],
                        'error' => $e->getMessage(),
                    ];
                }
            }

            return $result;
        } catch (Throwable $e) {
            return [
                'sheet_name' => $sheetName,
                'spreadsheet_id' => null,
                'tabs' => [],
                'error' => $e->getMessage(),
            ];
        }
    }
}
