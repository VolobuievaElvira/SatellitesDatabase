<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Satellites | Satellite Hub</title>

    @vite(['resources/css/app.css'])
</head>
<body>
    
    <div class="countries-page">
        <!-- <h1>Satellites</h1> -->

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
                            <td>{{ $country->Country }}</td>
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