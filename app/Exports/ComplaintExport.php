<?php

namespace App\Exports;

use App\Models\Complaint;
use App\Models\Place;
use App\Models\PlaceCategory;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromGenerator;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;

class ComplaintExport implements FromGenerator, WithHeadings, WithStrictNullComparison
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


        // select client.name where clients.id = Complaints.client_id as complaint_client
        // select rating where rating.id =  Complaints.rating_id as rating
        // select rating.place where place.id =  ratings.rateable_id as place
        // select rating.client where client.id =  ratings.client_id as rating_client

        $query = Complaint::query()
            ->select([
                'complaints.id',
                'complaints.visible',
                'complaints.created_at',
                'complaints.comment',
                'clients.name as complaint_client', // Complaint Client
                'ratings.id as rating_id',         // Rating ID
                'ratings.stars as rating_stars',         // Rating ID
                'ratings.review as rating_review',         // Rating ID
                'ratings.created_at as rating_created_at',         // Rating ID
                'places.name->ar as place_name',   // Place Name (Arabic)
                'rating_clients.name as rating_client' // Rating Client Name
            ])
            ->join('clients', 'clients.id', '=', 'complaints.client_id') // Join with Clients for Complaint Client
            ->join('ratings', 'ratings.id', '=', 'complaints.rating_id') // Join with Ratings
            ->join('places', 'places.id', '=', 'ratings.rateable_id')    // Join with Places
            ->join('clients as rating_clients', 'rating_clients.id', '=', 'ratings.client_id') // Join with Clients for Rating Client
            ->when(!empty($this->models), fn($q) => $q->whereIn('complaints.id', $this->models));



        if (empty($this->models) && !empty($this->filters)) {
            $this->applyFilters($query, $this->filters);
        }
        return $query->latest('id')
            ->offset($this->batchStart)
            ->limit($this->batchSize);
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
    protected function appwlyFilters($query): void
    {

        // ->where(function ($query) {
        //     return $query->whereHas('client', function ($query) {
        //         return $query->where('name', 'LIKE', $this->getKeyWord())
        //             ->orWhere('email', 'LIKE', $this->getKeyWord())
        //             ->orWhere('phone_number', 'LIKE', $this->getKeyWord());
        //     })->orWhereHas('rating', function ($query) {
        //         return $query->WhereHas('rateable', function ($query) {
        //             return $query->where('name->ar', 'LIKE', $this->getKeyWord())
        //                 ->orWhere('name->en', 'LIKE', $this->getKeyWord());
        //         })->orWhereHas('client', function ($query) {
        //             return $query->where('name', 'LIKE', $this->getKeyWord())
        //                 ->orWhere('email', 'LIKE', $this->getKeyWord())
        //                 ->orWhere('phone_number', 'LIKE', $this->getKeyWord());
        //         });
        //     });
        // })

        // ->when($this->place_id, function ($query) {
        //     $query->whereHas('rating', function ($query) {
        //         return $query->WhereHas('rateable', function ($query) {
        //             return $query->where('rateable_id', $this->place_id);
        //         });
        //     });
        // })

        // ->when($this->client_id, function ($query) {
        //     return $query->where('client_id', $this->client_id)
        //         ->orWhereHas('rating', function ($query) {
        //             return $query->where('client_id', $this->client_id);
        //         });
        // })
        // ->when($this->rating_id, function ($query) {
        //     $query->where('rating_id', $this->rating_id);
        // })
        // ->when($this->start_date, function ($query) {
        //     $query->whereDate('created_at', '>=', Carbon::parse($this->start_date));
        // })
        // ->when($this->end_date, function ($query) {
        //     $query->whereDate('created_at', '<=', Carbon::parse($this->end_date));
        // })

        $query->when($this->hasFilter('keyWord'), fn($q) => $this->applyKeywordFilter($q, $this->filters['keyWord']))
            ->when($this->hasFilter('is_published') && $this->filters['is_published'] != 'all', fn($q) => $q->where('places.published', $this->filters['is_published']));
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
        $query->where(function ($query) use ($filters) {
            // Filter by keyword
            if ($this->hasFilter('keyWord')) {
                $keyword = "%{$filters['keyWord']}%";
                $query->whereHas('client', function ($q) use ($keyword) {
                    $q->where('name', 'LIKE', $keyword)
                        ->orWhere('email', 'LIKE', $keyword)
                        ->orWhere('phone_number', 'LIKE', $keyword);
                })->orWhereHas('rating', function ($q) use ($keyword) {
                    $q->whereHas('rateable', function ($q) use ($keyword) {
                        $q->where('name->ar', 'LIKE', $keyword)
                            ->orWhere('name->en', 'LIKE', $keyword);
                    })->orWhereHas('client', function ($q) use ($keyword) {
                        $q->where('name', 'LIKE', $keyword)
                            ->orWhere('email', 'LIKE', $keyword)
                            ->orWhere('phone_number', 'LIKE', $keyword);
                    });
                });
            }

            // Filter by place ID
            if ($this->hasFilter('place_id')) {
                $query->whereHas('rating', function ($q) use ($filters) {
                    $q->whereHas('rateable', function ($q) use ($filters) {
                        $q->where('id', $filters['place_id']);
                    });
                });
            }

            // Filter by client ID
            if ($this->hasFilter('client_id')) {
                $query->where('complaints.client_id', $filters['client_id'])
                    ->orWhereHas('rating', function ($q) use ($filters) {
                        $q->where('client_id', $filters['client_id']);
                    });
            }

            // Filter by rating ID
            if ($this->hasFilter('rating_id')) {
                $query->where('complaints.rating_id', $filters['rating_id']);
            }


            $query->when($this->hasFilter('start_date'), fn($q) => $q->whereDate('complaints.created_at', '>=', Carbon::parse($filters['start_date'])));
            $query->when($this->hasFilter('end_date'), fn($q) => $q->whereDate('complaints.created_at', '<=', Carbon::parse($filters['end_date'])));


        });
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
            \Carbon\Carbon::parse($row?->created_at)->locale(app()->getLocale())->inApplicationTimezone()->translatedFormat('l,d M, Y') . ' ' .\Carbon\Carbon::parse($row?->created_at)->locale(app()->getLocale())->inApplicationTimezone()->translatedFormat('g:i:s A'),
            $row->comment, // Unique membership number
            $row->complaint_client, // Unique membership number
            $row->rating_id, // Unique membership number
            $row->rating_client, // Unique membership number
            $row->rating_stars ?? 0, // Unique membership number
            $row->rating_review, // Unique membership number
            \Carbon\Carbon::parse($row?->rating_created_at)->locale(app()->getLocale())->inApplicationTimezone()->translatedFormat('l,d M, Y') . ' ' .\Carbon\Carbon::parse($row?->rating_created_at)->locale(app()->getLocale())->inApplicationTimezone()->translatedFormat('g:i:s A'),
            $row->place_name, // Unique membership number
            $row->visible ? 'مفعل' : 'غير مفعل',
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
            'تاريخ البلاغ',
            'البلاغ',
            'مقدم البلاغ',
            'Id التقييم',
            'صاحب التقييم',
            'التقييم',
            'نص التقييم',
            'تاريخ التقييم',
            'الكائن',
            'حالة العرض',
        ];
    }
}
