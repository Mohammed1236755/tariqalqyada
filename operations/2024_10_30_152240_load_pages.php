<?php

use TimoKoerber\LaravelOneTimeOperations\OneTimeOperation;

return new class extends OneTimeOperation
{
    /**
     * Determine if the operation is being processed asynchronously.
     */
    protected bool $async = true;

    /**
     * The queue that the job will be dispatched to.
     */
    protected string $queue = 'default';

    /**
     * A tag name, that this operation can be filtered by.
     */
    protected ?string $tag = null;

    /**
     * Process the operation.
     */
    public function process(): void
    {
        $pages = [
            [
                'id'      => \App\Models\Page::SERVICES,
                'name'    => ['ar' => __('Services'), 'en' => __('Services')],
                'content' => ['ar' => __('Services'), 'en' => __('Services')]
            ],
            [
                'id'      => \App\Models\Page::PRIVACY_AND_POLICY,
                'name'    => ['ar' => __('Privacy and Policy'), 'en' => __('Privacy and Policy')],
                'content' => ['ar' => __('Privacy and Policy'), 'en' => __('Privacy and Policy')]
            ],
            [
                'id'      => \App\Models\Page::TERMS_AND_CONDITIONS,
                'name'    => ['ar' => __('Terms And Conditions'), 'en' => __('Terms And Conditions')],
                'content' => ['ar' => __('Terms And Conditions'), 'en' => __('Terms And Conditions')]
            ]
        ];

        foreach ($pages as $page) {
            \App\Models\Page::create($page);
        }
    }
};
