<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Country;
use App\Models\State;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin');
    }

    public function dashboard()
    {
        $totalSellers = User::where('role', 'seller')->count();
        $totalCountries = Country::count();
        $totalSkills = Skill::count();

        return view('admin.dashboard', compact('totalSellers', 'totalCountries', 'totalSkills'));
    }

    public function createSellerForm()
    {
        $countries = Country::all();
        $states = State::all(); // Get ALL states initially
        $skills = Skill::all();

        return view('admin.create-seller', compact('countries', 'states', 'skills'));
    }

    public function createSeller(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => 'required|email|unique:users',
            'mobile_no' => 'required|string|max:15',
            'country_id' => 'required|exists:countries,id',
            'state_id' => 'required|exists:states,id',
            'skills' => 'required|array|min:1',
            'skills.*' => 'exists:skills,id',
            'password' => 'required|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            // Validate that state belongs to selected country
            $state = State::where('id', $request->state_id)
                ->where('country_id', $request->country_id)
                ->first();

            if (!$state) {
                return back()->with('error', 'Selected state does not belong to the selected country.')
                    ->withInput();
            }

            $seller = User::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'mobile_no' => $request->mobile_no,
                'country_id' => $request->country_id,
                'state_id' => $request->state_id,
                'skills' => json_encode($request->skills),
                'password' => Hash::make($request->password),
                'role' => 'seller',
            ]);

            return redirect()->route('admin.sellers')->with('success', 'Seller created successfully!');

        } catch (\Exception $e) {
            return back()->with('error', 'Failed to create seller: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function listSellers()
    {
        $sellers = User::where('role', 'seller')
            ->with(['country', 'state'])
            ->paginate(10);

        return view('admin.sellers', compact('sellers'));
    }

    public function listCountries()
    {
        $countries = Country::with('states')->get();
        return view('admin.countries', compact('countries'));
    }

    public function listSkills()
    {
        $skills = Skill::all();
        return view('admin.skills', compact('skills'));
    }
}