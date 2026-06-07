<?php

namespace App\Constants;

class Messages
{
    const SERVICE_UNAVAILABLE    = 'Search service is currently unavailable. Please check  api key.';
    const INVALID_API_KEY        = 'Search service could not authenticate. Please try again later.';
    const RATE_LIMIT_REACHED     = 'Too many requests. Please wait a moment and try again.';
    const CONNECTION_FAILED      = 'Unable to reach the search service. Please check your internet connection and try again.';
    const API_ERROR              = 'Something went wrong while fetching results. Please try again.';
    const ALL_QUERIES_FAILED     = 'We could not retrieve results for any of your queries. Please try again.';
    const NO_RESULTS             = 'No results found for your search queries. Please try different keywords.';
    const NO_RESULTS_TO_EXPORT   = 'There are no results to export. Please run a search first.';
    const ENTER_VALID_QUERY      = 'Please enter at least one valid search query.';
}
