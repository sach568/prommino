<?php

namespace App\Http\Controllers\Api;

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
    public function createSeller(Request $request)
    {
        try {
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
                return response()->json([
                    'status' => false,
                    'message' => 'Validation error',
                    'errors' => $validator->errors()
                ], 422);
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

            $seller->load(['country', 'state']);

            return response()->json([
                'status' => true,
                'message' => 'Seller created successfully',
                'data' => $seller
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to create seller',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function listSellers(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 10);
            $sellers = User::where('role', 'seller')
                ->with(['country', 'state'])
                ->paginate($perPage);

            return response()->json([
                'status' => true,
                'message' => 'Sellers retrieved successfully',
                'data' => $sellers
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to retrieve sellers',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getSeller($id)
    {
        try {
            $seller = User::where('role', 'seller')
                ->with(['country', 'state'])
                ->find($id);

            if (!$seller) {
                return response()->json([
                    'status' => false,
                    'message' => 'Seller not found'
                ], 404);
            }

            return response()->json([
                'status' => true,
                'message' => 'Seller retrieved successfully',
                'data' => $seller
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to retrieve seller',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getStats()
    {
        try {
            $totalSellers = User::where('role', 'seller')->count();
            $totalCountries = Country::count();
            $totalSkills = Skill::count();

            return response()->json([
                'status' => true,
                'message' => 'Stats retrieved successfully',
                'data' => [
                    'total_sellers' => $totalSellers,
                    'total_countries' => $totalCountries,
                    'total_skills' => $totalSkills
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to retrieve stats',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}