<?php

namespace App\Exports;

use App\Models\PlaceCategory;
use App\Models\Rating;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromGenerator;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;

class RatingExport implements FromGenerator, WithHeadings, WithStrictNullComparison
{
    use Exportable;

    public function __construct(
        public int $batchStart,
        public int $batchSize,
        protected array $filters = [],
        protected array $models = []
    ) {}

    /**
     * Stream data row by row from the database or provided models.
     *
     * @return \Generator
     */
    public function generator(): \Generator
    {
        $query = $this->buildQuery();

        // Use cursor for memory-efficient streaming
        foreach ($query->cursor() as $row) {
            // Start time tracking
            $startTime = microtime(true);

            // Process the row and map it
            $mappedRow = $this->mapRowData($row);

            // Calculate elapsed time
            $endTime = microtime(true);
            $elapsedTime = $endTime - $startTime;

            // Log the time taken for processing this row
            Log::channel('daily')->info('Row processed', [
                'row_id' => $row->id,
                'processing_time_seconds' => $elapsedTime,
            ]);

            // add here log لحساب عدد الثواني في كل واحده
            yield $mappedRow;
        }
    }

    /**
     * Build the query for fetching row data.
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    protected function buildQuery()
    {
        $query = Rating::query()
        ->select([
            'ratings.id',
            'ratings.review',
            'ratings.stars',
            'ratings.client_id',
            'ratings.rateable_id',
            'ratings.visible',
            'ratings.created_at',
            DB::raw('(SELECT name FROM clients WHERE clients.id = ratings.client_id) as client_name'),
            DB::raw('(SELECT JSON_UNQUOTE(JSON_EXTRACT(name, "$.ar")) FROM places WHERE places.id = ratings.rateable_id) as place_name_ar'),
            DB::raw('(SELECT COUNT(*) FROM complaints WHERE complaints.rating_id = ratings.id) as complaint_count'),
            DB::raw('(SELECT COALESCE(SUM(likeable_like_counters.count), 0) FROM likeable_like_counters WHERE likeable_like_counters.likeable_id = ratings.id AND likeable_like_counters.likeable_type = "App\\Models\\Rating") as like_count'),
        ])
        ->with('media')
        ->when(!empty($this->models), fn($q) => $q->whereIn('ratings.id', $this->models));


        if (empty($this->models) && !empty($this->filters)) {
            $this->applyFilters($query, $this->filters);
        }
        return $query->latest('id')
            ->offset($this->batchStart)
            ->limit($this->batchSize);
    }
    /**
     * Apply filters to the query based on provided criteria.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param array $filters
     * @return void
     */
    protected function applyFilters($query, array $filters): void
    {
        if ($this->hasFilter($filters, 'category_id')) {
            $categories = $this->getCategoryIds($filters['category_id']);
        }

        $query->when($this->hasFilter($filters, 'keyWord'), fn($q) => $this->applyKeywordFilter($q, $filters['keyWord']));
        $query->when($this->hasFilter($filters, 'place_id'), fn($q) => $q->where('ratings.rateable_id', $filters['place_id']));
        $query->when($this->hasFilter($filters, 'client_id'), fn($q) => $q->where('ratings.client_id', $filters['client_id']));
        $query->when($this->hasFilter($filters, 'category_id'), fn($q) => $this->applyCategoryFilter($q, $categories));
        $query->when($this->hasFilter($filters, 'start_date'), fn($q) => $q->whereDate('ratings.created_at', '>=', Carbon::parse($filters['start_date'])));
        $query->when($this->hasFilter($filters, 'end_date'), fn($q) => $q->whereDate('ratings.created_at', '<=', Carbon::parse($filters['end_date'])));
    }

    /**
     * Check if a specific filter exists and is not empty.
     *
     * @param array $filters
     * @param string $key
     * @return bool
     */
    private function hasFilter(array $filters, string $key): bool
    {
        return isset($filters[$key]) && !empty($filters[$key]);
    }

    /**
     * Apply the keyword filter to the query.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $keyword
     * @return void
     */
    private function applyKeywordFilter($query, string $keyword): void
    {
        $query->whereHas('client', function ($q) use ($keyword) {
            $q->where('name', 'LIKE', "%$keyword%")
                ->orWhere('email', 'LIKE', "%$keyword%")
                ->orWhere('phone_number', 'LIKE', "%$keyword%");
        })->orWhereHas('rateable', function ($q) use ($keyword) {
            $q->where('name->ar', 'LIKE', "%$keyword%")
                ->orWhere('name->en', 'LIKE', "%$keyword%");
        });
    }

    /**
     * Apply the category filter to the query.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param array|null $categories
     * @return void
     */
    private function applyCategoryFilter($query, ?array $categories): void
    {
        $query->whereHas('rateable', function ($q) use ($categories) {
            $q->whereHas('categories', function ($subQuery) use ($categories) {
                $subQuery->whereIn('place_category_id', $categories);
            });
        });
    }

    /**
     * Get category IDs including descendants.
     *
     * @param int $categoryId
     * @return array
     */
    private function getCategoryIds(int $categoryId): array
    {
        return PlaceCategory::descendantsAndSelf($categoryId)->pluck('id')->toArray();
    }


    /**
     * Map  data to an exportable format.
     *
     * @param  $row
     * @return array
     */
    protected function mapRowData($row): array
    {
        return [
            $row->id, // Unique membership number
            $row->place_name_ar,
            $row->client_name,
            $row->review,
            $row->stars,
            $row->complaint_count ?? 0,
            $row->like_count ?? 0,
            $row->galleryWithoutConversions()->implode(',') ?? '-',
            $row->visible? 'مفعل': 'غير مفعل',
            $row->created_at,
        ];
    }

    /**
     * Define the column headings for the exported file.
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'Id',
            'اسم الكائن',
            'اسم العميل',
            'نص التقييم',
            'التقييم',
            'عدد البلاغات',
            'عدد الاعجابات',
            'الصور',
            'الحالة',
            'تاريخ ووقت الاضافة',
        ];
    }
}
