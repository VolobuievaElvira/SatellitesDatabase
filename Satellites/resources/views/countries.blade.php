<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SatellitesDatabase: Countries</title>

    @vite(['resources/css/app.css'])
</head>
<body>
    <x-viewer-header />
    
    <div class="countries-page">

        <section class="page-info">
            <h1>Satellites by Country</h1>
            <p>All satellites are grouped by the countries responsible for them.<br>Click on any country to view all its satellites.</p>
        </section>

        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Country</th>
                        <th>Number of Satellites</th>
                        <th>Active Satellites</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($countries as $country)
                        <tr
                            onclick="window.location.href='{{ route('satellites.country', ['id' => $country->ID]) }}'"
                            style="cursor: pointer;"
                        >
                            <td>{{ mb_chr(ord($country->ShortName[0]) + 127397, 'UTF-8') }}{{ mb_chr(ord($country->ShortName[1]) + 127397, 'UTF-8') }} {{ $country->Country }}</td>
                            <td>{{ $country->{'Number of Satellites'} }}</td>
                            <td>{{ $country->{'Active Satellites'} }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    
</body>

</html>