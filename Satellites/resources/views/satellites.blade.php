<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Satellites | Satellite Hub</title>

    @vite(['resources/css/app.css'])
</head>
<body>
    
    <div class="satellites-page">
        <h1>Satellites</h1>

        <form id="satellite-search">
            <input type="text" id="norad" placeholder="Enter NORAD ID..." required>
            <button type="submit">Search</button>
        </form>
        <script>
            document.getElementById('satellite-search')
                .addEventListener('submit', function(e) {
                    e.preventDefault();

                    const norad = document.getElementById('norad').value.trim();

                    if (norad) {
                        window.location.href = `/satellite/${encodeURIComponent(norad)}`;
                    }
                });
        </script>


        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        @if(isset($satellites[0]))
                            @foreach(array_keys((array) $satellites[0]) as $column)
                                <th>{{ $column }}</th>
                            @endforeach
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @foreach($satellites as $satellite)
                        <tr onclick="window.location.href='{{ route('satellite.details', ['norad' => $satellite->NORAD]) }}'"
                            style="cursor: pointer;"
                        >
                            @foreach((array) $satellite as $value)
                                <td>{{ $value }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    
</body>

</html>