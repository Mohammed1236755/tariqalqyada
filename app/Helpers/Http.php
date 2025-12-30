<?php

use App\Http\Response\HttpResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Response;

/**
 * Helper function for add status, errors, data and message to collection.
 */
function collectionWithAdditional(AnonymousResourceCollection $anonymousResourceCollection, $status = true, $message = '', $appended_data = []): AnonymousResourceCollection
{
    return $anonymousResourceCollection->additional([
        'status'        => $status,
        'message'       => $message,
        'appended_data' => $appended_data
    ]);
}

/**
 * Helper function for add status, errors, data and message to Resource.
 */
function resourceWithAdditional(JsonResource $jsonResource, $status = true, $message = '', $appended_data = []): JsonResource
{
    return $jsonResource->additional([
        'status'        => $status,
        'message'       => $message,
        'appended_data' => $appended_data
    ]);
}

/**
 * Helper function for return empty resource in delete and update opeartions.
 */
function emptyResource()
{
    return HttpResponse::getResponse();
}

/**
 * Helper function to set the response values ($status  , $message and $errors).
 *
 * @param  bool  $status
 * @param  string  $message
 * @param  array  $errors
 * @return void
 */
function setResponse($status = true, $message = '',$appended_data = [])
{
    HttpResponse::setResponse($status, $message,$appended_data);
}

/**
 * Helper function for returning a custom response in case of exception fired.
 *
 * @param  array  $errors
 */
function renderExceptionResponse(string $message, $reason, $statusCode = Response::HTTP_INTERNAL_SERVER_ERROR): \Symfony\Component\HttpFoundation\Response
{
    setResponse(FAILURE, $message, ['reason' => $reason ?: trans('messages.route-not-found')]);

    return response(HttpResponse::getResponse(), $statusCode);
}

function customResource($data = [])
{
    return array_merge(['data' => $data], emptyResource());
}

// define consts for response.

define('SUCCESS', true);
define('FAILURE', false);
