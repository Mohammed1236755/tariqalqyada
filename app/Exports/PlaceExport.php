<?php

namespace App\Exports;

use App\Models\Place;
use App\Models\PlaceCategory;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromGenerator;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;

class PlaceExport implements FromGenerator, WithHeadings, WithStrictNullComparison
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

            yield $this->mapRowData($row);
        }
    }

    /**
     * Build the query for fetching row data.
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    protected function buildQuery()
    {

        $query = Place::query()
            ->select([
                'places.id',
                'places.name->ar as place_name_ar',
                DB::raw("(SELECT GROUP_CONCAT(DISTINCT JSON_UNQUOTE(JSON_EXTRACT(pc1.name, '$.ar')) SEPARATOR ', ')
            FROM place_categories AS pc1
            JOIN category_place cp1 ON cp1.place_category_id = pc1.id
            WHERE cp1.place_id = places.id AND pc1.parent_id IS NULL AND pc1.deleted_at IS NULL) as top_level_categories"),
                DB::raw("(SELECT GROUP_CONCAT(DISTINCT JSON_UNQUOTE(JSON_EXTRACT(pc2.name, '$.ar')) SEPARATOR ', ')
            FROM place_categories AS pc2
            JOIN category_place cp2 ON cp2.place_category_id = pc2.id
            WHERE cp2.place_id = places.id AND pc2.parent_id IN (
                SELECT id FROM place_categories WHERE parent_id IS NULL AND deleted_at IS NULL) AND pc2.deleted_at IS NULL) as second_level_categories"),
                DB::raw("(SELECT GROUP_CONCAT(DISTINCT JSON_UNQUOTE(JSON_EXTRACT(pc3.name, '$.ar')) SEPARATOR ', ')
            FROM place_categories AS pc3
            JOIN category_place cp3 ON cp3.place_category_id = pc3.id
            WHERE cp3.place_id = places.id AND pc3.parent_id IN (
                SELECT id FROM place_categories WHERE parent_id IN (
                    SELECT id FROM place_categories WHERE parent_id IS NULL AND deleted_at IS NULL
                ) AND deleted_at IS NULL) AND pc3.deleted_at IS NULL) as third_level_categories"),
                DB::raw("(SELECT GROUP_CONCAT(tags.name SEPARATOR ', ')
                FROM tags
                JOIN place_tags ON place_tags.tag_id = tags.id
                WHERE place_tags.place_id = places.id) as tags"),
                DB::raw("(SELECT COUNT(*)
            FROM ratings
            WHERE ratings.rateable_id = places.id AND ratings.deleted_at IS NULL) as ratings_count"),
                DB::raw("(SELECT COUNT(*)
            FROM branches
            WHERE branches.place_id = places.id AND branches.deleted_at IS NULL) as branches_count"),
                DB::raw("(SELECT COUNT(*)
            FROM complaints
            JOIN ratings ON complaints.rating_id = ratings.id
            WHERE ratings.rateable_id = places.id AND complaints.deleted_at IS NULL AND ratings.deleted_at IS NULL) as complaints_count"),
                'places.published',
                'places.created_at',
            ])
            ->with('media')
            ->when(!empty($this->models), fn($q) => $q->whereIn('places.id', $this->models));



        if (empty($this->models) && !empty($this->filters)) {
            $this->applyFilters($query, $this->filters);
        }
        return $query->latest('id')
            ->offset($this->batchStart)
            ->limit($this->batchSize);
    }

    /**
     * Resolve category-related filters.
     */
    private function resolveCategoryFilters(): ?array
    {
        if ($this->hasFilter('sub_sub_category_id')) {
            return [$this->filters['sub_sub_category_id']];
        }

        if ($this->hasFilter('sub_category_id')) {
            return $this->getCategoryIds($this->filters['sub_category_id']);
        }

        if ($this->hasFilter('category_id')) {
            return $this->getCategoryIds($this->filters['category_id']);
        }

        return null;
    }


    /**
     * Check if a specific filter exists.
     */
    private function hasFilter(string $key): bool
    {
        return !empty($this->filters[$key]);
    }


    /**
     * Apply filters to the query based on provided criteria.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param array $filters
     * @return void
     */
    protected function applyFilters($query): void
    {

        if ($categories = $this->resolveCategoryFilters()) {
            $query->whereHas('categories', fn($q) => $q->whereIn('place_category_id', $categories));
        }
        $query->when($this->hasFilter('keyWord'), fn($q) => $this->applyKeywordFilter($q, $this->filters['keyWord']))
            ->when($this->hasFilter('is_published') && $this->filters['is_published'] != 'all', fn($q) => $q->where('places.published', $this->filters['is_published']));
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
        $query->where(function ($q) use ($keyword) {
            $q->where('name->ar', 'LIKE', "%$keyword%")
                ->orWhere('name->en', 'LIKE', "%$keyword%");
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
            $row->top_level_categories,
            $row->second_level_categories,
            $row->third_level_categories,
            $row->tags,
            $row->ratings_count ?? 0,
            $row->branches_count ?? 0,
            $row->complaints_count ?? 0,
            $row->published ? 'مفعل' : 'غير مفعل',
            $row->image() ?? '-',
            $row->galleryWithoutConversions()->implode(',') ?? '-',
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
            'id',
            'الاسم',
            'التصنيف',
            'التصنيف الفرعي',
            'التصنيف الفرعي الفرعي',
            'الكلمات المفتاحية',
            'عدد التقييمات',
            'عدد الفروع',
            'عدد البلاغات',
            'حالة العرض',
            'صورة الكائن',
            'الصور الاضافية',
            'تاريخ ووقت الاضافة',
        ];
    }
}
