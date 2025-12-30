<?php

namespace App\Services;

use App\Models\Client;

class ClientSearchService
{
    public function searchClients($searchTerm)
    {
        // Start the query to find active clients
        $query = Client::active();

        // If no ID is provided, return 15 matching clients
        $clients = $this->buildQuery($query, $searchTerm)->select(['id', 'name'])->latest()->take(15)->get();

        return $this->formatClientsWithImages($clients);
    }

    // Helper method to construct the query based on the search term
    protected function buildQuery($query, $searchTerm)
    {
        return $query->when($searchTerm, function ($query) use ($searchTerm) {
            $query->where(function ($query) use ($searchTerm) {
                $query->where('name', 'LIKE', '%' . $searchTerm . '%')
                    ->orWhere('phone_number', 'LIKE', '%' . $searchTerm . '%');
            });
        });
    }

    // Helper method to append 'image' attribute to each client
    protected function formatClientsWithImages($clients)
    {
        return $clients->map(function ($client) {
            return array_merge($client->toArray(), [
                'original_url' => $client->thumbnail() ?? $client->image() ?? asset('/dashboard_assets/assets/images/user/default-user.png')
            ]);
        });
    }
}
