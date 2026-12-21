<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Satellites | Satellite Hub</title>

    @vite(['resources/css/app.css'])
</head>
<body>
    

    <div class="satellite-details">

        <h1 class="satellite-name">{{ $satellite->Name }}</h1>

        <p class="satellite-status">
            @if($satellite->Status == 'active')
                🟢
            @elseif($satellite->Status == 'inactive')
                🟡
            @elseif($satellite->Status == 'unknown')
                ⚪
            @else

            @endif
            
            {{ $satellite->Status }}
        </p>

        <p class="satellite-norad">
            NORAD {{ $satellite->NORAD }}
        </p>

        <div class="satellite-text">
            Country:
        </div>
        <div class="satellite-field">
            {{ $satellite->Country }}
        </div>

        <div class="satellite-text">
            Launch date:
        </div>
        <div class="satellite-field">
            {{ \Carbon\Carbon::parse($satellite->{'Launch Date'})->format('d F Y') }}
        </div>

        <div class="satellite-text">
            Missions:
        </div>
        <div class="satellite-field">
            {{ $satellite->Missions }}
        </div>
    </div>            

    <details class="tle-details">
        <summary>TLE Data</summary>


        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        @if(isset($tle[0]))
                            @foreach(array_keys((array) $tle[0]) as $column)
                            @if($column != 'SatelliteID' && $column != 'ID')
                                <th>{{ preg_replace('/(?<=[a-z])(?=[A-Z])|(?<=[A-Z])(?=[A-Z][a-z])/', ' $1', $column) }}</th>
                            @endif
                            @endforeach
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @foreach($tle as $record)
                        <tr>
                            @foreach((array) $record as $column => $value)
                                @if($column != 'SatelliteID' && $column != 'ID')
                                    <td>{{ $value }}</td>
                                @endif
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </details>

</body>

</html>