<?php

namespace App\Http\Controllers;

use App\Constants\Messages;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SerpController extends Controller
{
    public function index(): View
    {
        return view('serp.index', [
            'maxQueries' => config('serp.max_queries'),
            'minQueries' => config('serp.min_queries'),
        ]);
    }

    public function results(): View|RedirectResponse
    {
        if (! session()->has('serp_results')) {
            return redirect()->route('serp.index');
        }

        return view('serp.results');
    }

    public function search(Request $request): RedirectResponse
    {
        $max = config('serp.max_queries');
        $min = config('serp.min_queries');

        $request->validate([
            'queries'   => ['required', 'array', "min:{$min}", "max:{$max}"],
            'queries.*' => ['required', 'string', 'min:2', 'max:200'],
        ], [
            'queries.required'   => 'Please enter at least one search query.',
            'queries.min'        => "Please enter at least {$min} search query.",
            'queries.max'        => "You can enter a maximum of {$max} queries.",
            'queries.*.required' => 'Query cannot be empty.',
            'queries.*.min'      => 'Each query must be at least 2 characters.',
            'queries.*.max'      => 'Each query must not exceed 200 characters.',
        ]);

        $queries = array_filter(
            array_map('trim', $request->input('queries', [])),
            fn ($q) => $q !== ''
        );

        if (empty($queries)) {
            return back()->with('error', Messages::ENTER_VALID_QUERY);
        }

        $apiKey = config('services.valueserp.key');

        if (empty($apiKey)) {
            return back()->with('error', Messages::SERVICE_UNAVAILABLE);
        }

        $allResults = [];
        $apiErrors  = [];

        foreach ($queries as $query) {
            try {
                $response = Http::timeout(15)->get('https://api.valueserp.com/search', [
                    'api_key' => $apiKey,
                    'q'       => $query,
                    'num'     => 10,
                    'output'  => 'json',
                ]);

                if ($response->status() === 401) {
                    return back()->with('error', Messages::INVALID_API_KEY);
                }

                if ($response->status() === 429) {
                    return back()->with('error', Messages::RATE_LIMIT_REACHED);
                }

                if ($response->failed()) {
                    $apiErrors[] = $query;
                    continue;
                }

                $data = $response->json();

                if (isset($data['request_info']['success']) && $data['request_info']['success'] === false) {
                    return back()->with('error', Messages::API_ERROR);
                }

                foreach ($data['organic_results'] ?? [] as $result) {
                    $allResults[] = [
                        'query'    => $query,
                        'position' => $result['position'] ?? '—',
                        'title'    => $result['title'] ?? '—',
                        'link'     => $result['link'] ?? '—',
                        'snippet'  => $result['snippet'] ?? '—',
                    ];
                }
            } catch (\Illuminate\Http\Client\ConnectionException) {
                return back()->with('error', Messages::CONNECTION_FAILED);
            } catch (\Exception) {
                $apiErrors[] = $query;
                continue;
            }
        }

        if (! empty($apiErrors) && empty($allResults)) {
            return back()->with('error', Messages::ALL_QUERIES_FAILED);
        }

        if (empty($allResults)) {
            return back()->with('warning', Messages::NO_RESULTS);
        }

        session([
            'serp_results' => $allResults,
            'serp_queries' => array_values($queries),
        ]);

        return redirect()->route('serp.results');
    }

    public function export(): StreamedResponse|RedirectResponse
    {
        $results = session('serp_results');

        if (empty($results)) {
            return redirect()->route('serp.index')->with('error', Messages::NO_RESULTS_TO_EXPORT);
        }

        $filename = 'serp-results-' . date('Y-m-d-His') . '.csv';

        return response()->streamDownload(function () use ($results) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, ['Query', 'Position', 'Title', 'URL', 'Snippet']);

            foreach ($results as $row) {
                fputcsv($handle, [
                    $row['query'],
                    $row['position'],
                    $row['title'],
                    $row['link'],
                    $row['snippet'],
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }
}
