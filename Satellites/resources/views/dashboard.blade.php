<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SatellitesDatabase: Dashboard</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <x-viewer-header />
    <main class="dashboard">
        <section class="dashboard-cards">
            <a href="{{ route('satellites') }}" class="dashboard-card satellite-bg" style="--card-image: url('{{ asset('images/satellite.png') }}')">
                <h2>Satellites</h2>

                <p class="card-count">
                    {{ $stats->satellites_count }}
                </p>

                <span>Every satellite<br> in the database</span>
            </a>

            <a  href="{{ route('countries') }}" class="dashboard-card satellite-bg" style="--card-image: url('{{ asset('images/earth.png') }}')">
                <h2>Countries</h2>

                <p class="card-count">
                    {{ $stats->countries_count }}
                </p>

                <span>Every satellite<br> grouped by country</span>
            </a>
        </section>

        <section class="status-chart">
            <h2>Satellite Status</h2>

            <div class="chart-container">
                <canvas
                    id="statusChart" 
                    data-labels="{{ json_encode($statuses->pluck('status_type')->values()) }}"
                    data-values="{{ json_encode($statuses->pluck('satellites_count')->values()) }}"
                    data-status-ids="{{ json_encode($statuses->pluck('status_id')->values()) }}">
                </canvas>
            </div>
        </section>

    </main>

</body>
</html>