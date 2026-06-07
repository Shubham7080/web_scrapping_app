@extends('layouts.app')

@section('title', 'SERP Search Tool')

@section('content')

    <div class="row justify-content-center mb-4">
        <div class="col-lg-8 text-center">
            <h1 class="fw-bold mb-2" style="font-size:2rem; color:#1a1a2e;">
                Multi-Query <span style="color:#e94560;">SERP</span> Search Tool
            </h1>
            <p class="text-muted mb-0" style="font-size:0.95rem;">
                Enter up to {{ $maxQueries }} search queries. Results from all queries will be displayed together and available for CSV export.
            </p>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card">
                <div class="card-header bg-primary-custom d-flex align-items-center justify-content-between">
                    <div>
                        <i class="fa-solid fa-magnifying-glass me-2"></i>
                        Search Queries
                    </div>
                    <small class="opacity-75">Enter {{ $minQueries }}–{{ $maxQueries }} queries</small>
                </div>
                <div class="card-body p-4">

                    <form action="{{ route('serp.search') }}" method="POST" id="searchForm"
                          data-max="{{ $maxQueries }}" data-min="{{ $minQueries }}">
                        @csrf

                        <div id="queryContainer">

                            <div class="query-row" id="row-1">
                                <div class="query-number">1</div>
                                <input
                                    type="text"
                                    name="queries[]"
                                    class="form-control query-input @error('queries.0') is-invalid @enderror"
                                    placeholder="e.g. Laravel PHP framework"
                                    maxlength="200"
                                    value="{{ old('queries.0') }}"
                                >
                                <button type="button" class="btn-remove" onclick="removeRow(this)" title="Remove" style="visibility:hidden">
                                    <i class="fa-solid fa-xmark"></i>
                                </button>
                            </div>
                            @error('queries.0')
                                <div class="text-danger small mb-2 ms-5">{{ $message }}</div>
                            @enderror

                            <div class="query-row" id="row-2">
                                <div class="query-number">2</div>
                                <input
                                    type="text"
                                    name="queries[]"
                                    class="form-control query-input @error('queries.1') is-invalid @enderror"
                                    placeholder="e.g. Vue.js tutorial for beginners"
                                    maxlength="200"
                                    value="{{ old('queries.1') }}"
                                >
                                <button type="button" class="btn-remove" onclick="removeRow(this)" title="Remove">
                                    <i class="fa-solid fa-xmark"></i>
                                </button>
                            </div>
                            @error('queries.1')
                                <div class="text-danger small mb-2 ms-5">{{ $message }}</div>
                            @enderror

                        </div>

                        @error('queries')
                            <div class="alert alert-danger py-2 px-3 mb-3">
                                <i class="fa-solid fa-circle-exclamation me-1"></i> {{ $message }}
                            </div>
                        @enderror

                        <div class="d-flex align-items-center justify-content-between mt-4 flex-wrap gap-2">
                            <button type="button" id="addQueryBtn" onclick="addRow()" class="btn btn-outline-secondary-custom">
                                <i class="fa-solid fa-plus me-1"></i> Add Query
                                <span class="text-muted ms-1" id="queryCount"></span>
                            </button>

                            <div class="d-flex gap-2">
                                <button type="button" onclick="clearAll()" class="btn btn-light" style="border-radius:8px; font-weight:500; font-size:0.88rem;">
                                    <i class="fa-solid fa-rotate-left me-1"></i> Clear
                                </button>
                                <button type="submit" class="btn btn-search" id="searchBtn">
                                    <i class="fa-solid fa-magnifying-glass me-2"></i> Search All Queries
                                </button>
                            </div>
                        </div>

                    </form>

                </div>
            </div>

            <div class="card mt-3">
                <div class="card-body py-3 px-4">
                    <div class="row g-3 text-center">
                        <div class="col-4">
                            <div style="color:#0f3460; font-size:1.4rem; margin-bottom:4px;">
                                <i class="fa-solid fa-layer-group"></i>
                            </div>
                            <div style="font-size:0.8rem; font-weight:600; color:#1a1a2e;">Up to {{ $maxQueries }} Queries</div>
                            <div style="font-size:0.75rem; color:#6c757d;">Run multiple searches at once</div>
                        </div>
                        <div class="col-4">
                            <div style="color:#e94560; font-size:1.4rem; margin-bottom:4px;">
                                <i class="fa-solid fa-bolt"></i>
                            </div>
                            <div style="font-size:0.8rem; font-weight:600; color:#1a1a2e;">Live Results</div>
                            <div style="font-size:0.75rem; color:#6c757d;">Real-time search data</div>
                        </div>
                        <div class="col-4">
                            <div style="color:#11998e; font-size:1.4rem; margin-bottom:4px;">
                                <i class="fa-solid fa-file-csv"></i>
                            </div>
                            <div style="font-size:0.8rem; font-weight:600; color:#1a1a2e;">CSV Export</div>
                            <div style="font-size:0.75rem; color:#6c757d;">Download all results instantly</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection

@push('scripts')
    <script src="/js/serp-search.js"></script>
@endpush
