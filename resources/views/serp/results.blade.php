@extends('layouts.app')

@section('title', 'Search Results — SERP Search Tool')

@section('content')

    @php
        $results  = session('serp_results', []);
        $queries  = session('serp_queries', []);
        $total    = count($results);
        $queryCount = count($queries);
    @endphp

    <div class="stats-bar">
        <div class="d-flex align-items-center flex-wrap gap-3">
            <div class="stat-item">
                <div class="stat-number">{{ $queryCount }}</div>
                <div class="stat-label">Queries</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">{{ $total }}</div>
                <div class="stat-label">Results</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">{{ $queryCount > 0 ? round($total / $queryCount) : 0 }}</div>
                <div class="stat-label">Avg per Query</div>
            </div>
            <div class="ms-auto d-flex gap-2 flex-wrap">
                <a href="{{ route('serp.export') }}" class="btn btn-export">
                    <i class="fa-solid fa-file-arrow-down me-1"></i> Export CSV
                </a>
                <a href="{{ route('serp.index') }}" class="btn btn-light" style="border-radius:8px; font-weight:500; font-size:0.88rem;">
                    <i class="fa-solid fa-rotate-left me-1"></i> New Search
                </a>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-primary-custom d-flex align-items-center justify-content-between">
            <div>
                <i class="fa-solid fa-table me-2"></i>
                Search Results
            </div>
            <small class="opacity-75">Showing results for: {{ implode(', ', $queries) }}</small>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive p-3">
                <table id="resultsTable" class="table table-hover w-100">
                    <thead>
                        <tr>
                            <th>Query</th>
                            <th>#</th>
                            <th>Title & URL</th>
                            <th>Snippet</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($results as $row)
                            <tr>
                                <td>
                                    <span class="badge-query">{{ $row['query'] }}</span>
                                </td>
                                <td>
                                    <span class="badge-position">{{ $row['position'] }}</span>
                                </td>
                                <td class="result-title" style="min-width:220px; max-width:300px;">
                                    <a href="{{ $row['link'] }}" target="_blank" rel="noopener">
                                        {{ $row['title'] }}
                                    </a>
                                    <div class="result-url mt-1">{{ $row['link'] }}</div>
                                </td>
                                <td class="result-snippet" style="min-width:250px;">
                                    {{ $row['snippet'] ?? '—' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-circle-info fa-2x mb-2 d-block"></i>
                                    No results found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script src="/js/serp-results.js"></script>
@endpush
