<?php

namespace App\Exports;

use App\Models\Client;
use Illuminate\Support\Facades\Context;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromGenerator;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ClientExport implements FromGenerator, WithHeadings
{
    use Exportable;

    public function __construct(
        public int $batchStart,
        public int $batchSize,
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
        foreach ($query->cursor() as $client) {
            yield $this->mapClientData($client);
        }
    }

    /**
     * Build the query for fetching client data.
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    protected function buildQuery()
    {
        if (!empty($this->models)) {
            // Query by specific models
            return Client::whereIn('id', $this->models)
                ->select(['id', 'client_random_id', 'name', 'email', 'gender', 'status'])
                ->latest('id');
        }

        // Default query with filters
        $query = Client::select(['id', 'client_random_id', 'name', 'email', 'gender', 'status']);

        if (Context::has('filters')) {
            $this->applyFilters($query, Context::get('filters'));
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
        $query->when(isset($filters['keyWord']), function ($q) use ($filters) {
            $q->where(function ($subQuery) use ($filters) {
                $subQuery->where('name', 'LIKE', '%' . $filters['keyWord'] . '%')
                    ->orWhere('email', 'LIKE', '%' . $filters['keyWord'] . '%')
                    ->orWhere('phone_number', 'LIKE', '%' . ltrim($filters['keyWord'], '0') . '%');
            });
        });

        $query->when(isset($filters['membership_id']), fn($q) =>
            $q->whereHas('subscription.membership', fn($sub) =>
                $sub->where('memberships.id', $filters['membership_id'])
            )
        );

        $query->when(isset($filters['shipping_status_filter']), fn($q) =>
            $q->whereHas('subscription', fn($sub) =>
                $sub->where('subscriptions.shipping_status', $filters['shipping_status_filter'])
            )
        );

        $query->when(isset($filters['status']), fn($q) =>
            $q->where('status', $filters['status'])
        );

        $query->when(isset($filters['gender']), fn($q) =>
            $q->where('gender', $filters['gender'])
        );

        $query->when(isset($filters['start_date']), fn($q) =>
            $q->whereDate('created_at', '>=', $filters['start_date'])
        );

        $query->when(isset($filters['end_date']), fn($q) =>
            $q->whereDate('created_at', '<=', $filters['end_date'])
        );

        $query->when(isset($filters['country_id']), fn($q) =>
            $q->where('country_id', $filters['country_id'])
        );

        $query->when(isset($filters['city_id']), fn($q) =>
            $q->whereHas('location', fn($sub) =>
                $sub->where('city_id', $filters['city_id'])
            )
        );
    }

    /**
     * Map client data to an exportable format.
     *
     * @param Client $client
     * @return array
     */
    protected function mapClientData(Client $client): array
    {
        return [
            $client->client_random_id, // Unique membership number
            $client->name,             // Client's name
            $client->email,            // Client's email address
            $client->genderName(),     // Gender description (Male/Female)
            $client->statusName(),     // Status description (Active/Inactive)
            $client->age() ?? '-',      // Age or a dash if null
            $client->country ? $client->country->name : '-',
            $client->phone_number ? $client->phoneNumberWithCountryCode() : '-',
            $client->subscription && $client->subscription->membership ? $client->subscription->membership->name : '-',
            $client->subscription ? $client->subscription->shippingStatusName() : '-',
            $client->totalBalance()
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
            __('Membership number'),
            __('Name'),
            __('Email'),
            __('Gender'),
            __('Status'),
            __('Age'),
            __('Country'),
            __('Phone Number'),
            __('Membership'),
            __('Execution Status'),
            __('Wallet Balance'),
        ];
    }
}
