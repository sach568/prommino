<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\State;
use App\Models\Skill;
use Illuminate\Http\Request;

class UtilityController extends Controller
{
    public function getCountries()
    {
        try {
            $countries = Country::all();

            return response()->json([
                'status' => true,
                'message' => 'Countries retrieved successfully',
                'data' => $countries
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to retrieve countries',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getStates($countryId)
    {
        try {
            // Validate if country exists
            $country = Country::find($countryId);

            if (!$country) {
                return response()->json([
                    'status' => false,
                    'message' => 'Country not found'
                ], 404);
            }

            $states = State::where('country_id', $countryId)->get();

            if ($states->isEmpty()) {
                return response()->json([
                    'status' => true,
                    'message' => 'No states found for this country',
                    'data' => []
                ], 200);
            }

            return response()->json([
                'status' => true,
                'message' => 'States retrieved successfully',
                'data' => $states
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to retrieve states',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getSkills()
    {
        try {
            $skills = Skill::all();

            return response()->json([
                'status' => true,
                'message' => 'Skills retrieved successfully',
                'data' => $skills
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to retrieve skills',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}