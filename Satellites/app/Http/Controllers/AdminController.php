<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function login()
    {
        return view('admin.login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (
            $credentials['login'] !== env('ADMIN_LOGIN') ||
            !Hash::check($credentials['password'], env('ADMIN_PASSWORD_HASH'))
        ) {
            return back()->withErrors([
                'login' => 'Incorrect login or password.',
            ]);
        }

        $request->session()->regenerate();

        $request->session()->put('is_admin', true);

        return redirect()->route('admin.dashboard');
    }

    public function dashboard()
    {
        $norads = DB::table('satellites')
        ->pluck('NORAD');

        $satellites = [];

        foreach ($norads as $norad) {
            $result = DB::select('CALL FindSatelliteByNorad(?)', [$norad]);

            if (!empty($result)) {
                $satellites[] = $result[0];
            }
        }

        $countries = DB::table('country')->get();
        $statuses = DB::table('status')->get();
        $missions = DB::table('mission_type')->get();

        return view('admin.dashboard', compact('satellites', 'countries', 'statuses', 'missions'));
    }

    public function logout(Request $request)
    {
        $request->session()->forget('is_admin');

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }


    public function addSatellite(Request $request)
    {  
        $data = $request->validate([
            'norad' => 'required|integer|min:1|max:2147483647|unique:satellites,NORAD',
            'name' => 'required|string|max:30',
            'country' => 'nullable|integer',
            'status' => 'nullable|integer',
            'launch_date' => 'nullable|date',
            'missions' => 'nullable|array',
            'missions.*' => 'integer',
        ]);

        $satelliteId = DB::connection('mysql_admin')
            ->table('satellites')
            ->insertGetId([
                'NORAD' => $data['norad'],
                'Name' => $data['name'],
                'CountryID' => $data['country'],
                'StatusID' => $data['status'],
                'LaunchDate' => $data['launch_date'],
        ]);

        foreach ($data['missions'] ?? [] as $missionId) {

            DB::connection('mysql_admin')
                ->table('mission_satellite')
                ->insert([
                    'MissionTypeID' => $missionId,
                    'SatelliteID' => $satelliteId,                    
            ]);

        }

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Satellite successfully added!');
    }

    public function updateSatellite(Request $request, $norad)
    {
        $data = $request->validate([
            'norad' => 'required|integer|min:1|max:2147483647|unique:satellites,NORAD,' . $norad . ',NORAD',
            'name' => 'required|string|max:30',
            'country' => 'nullable|integer',
            'status' => 'nullable|integer',
            'launch_date' => 'nullable|date',
            'missions' => 'nullable|array',
            'missions.*' => 'integer',
        ]);

        DB::connection('mysql_admin')
            ->table('satellites')
            ->where('NORAD', $norad)
            ->update([
                'NORAD' => $data['norad'],
                'Name' => $data['name'],
                'CountryID' => $data['country'] ?? null,
                'StatusID' => $data['status'] ?? null,
                'LaunchDate' => $data['launch_date'] ?? null,
            ]);

        DB::connection('mysql_admin')
            ->table('mission_satellite')
            ->where('SatelliteID', function ($query) use ($norad) {
                $query->select('ID')
                    ->from('satellites')
                    ->where('NORAD', $norad);
            })
            ->delete();

        $satelliteId = DB::connection('mysql_admin')
            ->table('satellites')
            ->where('NORAD', $norad)
            ->value('ID');

        foreach ($data['missions'] ?? [] as $missionId) {
            DB::connection('mysql_admin')
                ->table('mission_satellite')
                ->insert([
                    'SatelliteID' => $satelliteId,
                    'MissionTypeID' => $missionId,
                ]);
        }

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Satellite successfully updated!');
    }

    public function deleteSatellite($norad)
    {
        $db = DB::connection('mysql_admin');

        $satelliteId = $db->table('satellites')
            ->where('NORAD', $norad)
            ->value('ID');

        if (!$satelliteId) {
            abort(404);
        }

        $db->transaction(function () use ($db, $satelliteId, $norad) {

            $db->table('satellites')
                ->where('NORAD', $norad)
                ->delete();
        });

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Satellite successfully deleted!');
    }
}