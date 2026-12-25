
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SatellitesDatabase: Administration</title>

    @vite(['resources/css/app.css'])
</head>

<body>

    <section class="admin-logout">
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit">Log out</button>
        </form>
    </section>

    <section class="admin-section">

        <h2>SATELLITE DATABASE</h2>

        <div class="admin-table-wrapper">

            <form method="POST" action="{{ route('admin.satellite.add') }}">
            @csrf
                <table class="admin-table">

                    <thead>
                        <tr>
                            <th>NORAD</th>
                            <th>Name</th>
                            <th>Country</th>
                            <th>Status</th>
                            <th>Missions</th>
                            <th>Launch Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        {{-- ADD NEW SATELLITE --}}

                        <tr class="add-satellite-row">

                                <td>
                                    <input name="norad" type="number" min="1" placeholder="NORAD" required>
                                </td>

                                <td>
                                    <input name="name" type="text" placeholder="Name" required>
                                </td>

                                <td>
                                    <select name="country">
                                        <option value="">Select country</option>

                                        @foreach($countries as $country)
                                            <option value="{{ $country->ID }}">
                                                {{ $country->Name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>

                                <td>
                                    <select name="status">
                                        <option value="">Select status</option>

                                        @foreach($statuses as $status)
                                            <option value="{{ $status->ID }}">
                                                {{ $status->Type }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>

                                <td>
                                    <details class="mission-dropdown">
                                        <summary>Select missions</summary>

                                        <div class="mission-options">
                                            @foreach($missions as $mission)
                                                <label>
                                                    <input
                                                        type="checkbox"
                                                        name="missions[]"
                                                        value="{{ $mission->ID }}"
                                                    >
                                                    {{ $mission->Type }}
                                                </label>
                                            @endforeach
                                        </div>
                                    </details>
                                </td>

                                <td>
                                    <input name="launch_date" type="date">
                                </td>

                                <td>
                                    <button type="submit" class="admin-add-button">
                                        ADD
                                    </button>
                                </td>                          

                        </tr>
                    </tbody>
                </table>

        </div>

        <div class="admin-table-wrapper">
            </form>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>NORAD</th>
                        <th>Name</th>
                        <th>Country</th>
                        <th>Status</th>
                        <th>Missions</th>
                        <th>Launch Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    {{-- EXISTING SATELLITES --}}                   
                    

                @foreach($satellites as $satellite)

                    {{-- NORMAL VIEW --}}
                    <tr class="satellite-view">

                        <td>{{ $satellite->NORAD }}</td>
                        <td>{{ $satellite->Name }}</td>
                        <td>{{ $satellite->Country }}</td>
                        <td>{{ $satellite->Status }}</td>
                        <td>{{ $satellite->Missions }}</td>

                        <td>
                            {{ $satellite->{"Launch Date"} && $satellite->{"Launch Date"} !== 'unknown'
                                ? \Carbon\Carbon::parse($satellite->{"Launch Date"})->format('d M Y')
                                : '' }}
                        </td>

                        <td class="admin-actions">
                            <button type="button" class="admin-edit-button">
                                EDIT
                            </button>

                            <form method="POST"
                                action="{{ route('admin.satellite.delete', $satellite->NORAD) }}"
                                onsubmit="return confirm('Delete this satellite?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="admin-delete-button">
                                    DELETE
                                </button>

                            </form>
                        </td>
                    </tr>


                    {{-- EDIT MODE --}}
                    <tr class="edit-row">

                        <td colspan="7">

                            <form method="POST"
                                action="{{ route('admin.satellite.update', $satellite->NORAD) }}">

                                @csrf
                                @method('PUT')

                                <div class="edit-form">
                                    <div>
                                        <label>NORAD</label>
                                        <input type="number"
                                            name="norad"
                                            value="{{ $satellite->NORAD }}"
                                            min="1"
                                            max="2147483647"
                                            required>
                                    </div>
                                    <div>
                                        <label>Name</label>
                                        <input type="text" name="name"
                                            value="{{ $satellite->Name }}" required>
                                    </div>

                                    <div>
                                        <label>Country</label>
                                        <select name="country">
                                            <option value="">Select country</option>

                                            @foreach($countries as $country)
                                                <option value="{{ $country->ID }}"
                                                    {{ $country->Name == $satellite->Country ? 'selected' : '' }}>
                                                    {{ $country->Name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div>
                                        <label>Status</label>
                                        <select name="status">
                                            <option value="">Select status</option>

                                            @foreach($statuses as $status)
                                                <option value="{{ $status->ID }}"
                                                    {{ $status->Type == $satellite->Status ? 'selected' : '' }}>
                                                    {{ $status->Type }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div>
                                        <label>Mission Types</label>

                                        <details class="mission-dropdown">
                                            <summary>Select missions</summary>

                                            <div class="mission-options">
                                                @foreach($missions as $mission)
                                                    <label>
                                                        <input type="checkbox"
                                                            name="missions[]"
                                                            value="{{ $mission->ID }}">
                                                        {{ $mission->Type }}
                                                    </label>
                                                @endforeach
                                            </div>
                                        </details>
                                    </div>

                                    <div>
                                        <label>Launch Date</label>

                                        <input type="date" name="launch_date"
                                            value="{{ $satellite->{'Launch Date'} && $satellite->{'Launch Date'} !== 'unknown'
                                                ? \Carbon\Carbon::parse($satellite->{'Launch Date'})->format('Y-m-d')
                                                : '' }}">
                                    </div>

                                    <div class="edit-actions">
                                        <button type="submit" class="admin-save-button">
                                            SAVE
                                        </button>

                                        <button type="button" class="admin-cancel-button">
                                            CANCEL
                                        </button>
                                    </div>

                                </div>

                            </form>

                        </td>

                    </tr>

                @endforeach

                <script>
                    document.querySelectorAll('.satellite-view').forEach(viewRow => {

                        const editRow = viewRow.nextElementSibling;

                        const editButton = viewRow.querySelector('.admin-edit-button');
                        const cancelButton = editRow.querySelector('.admin-cancel-button');

                        editButton.addEventListener('click', () => {
                            viewRow.style.display = 'none';
                            editRow.style.display = 'table-row';
                        });

                        cancelButton.addEventListener('click', () => {
                            editRow.style.display = 'none';
                            viewRow.style.display = 'table-row';
                        });

                    });
                </script>

                </tbody>

            </table>

        </div>

    </section>

</body>
</html>
