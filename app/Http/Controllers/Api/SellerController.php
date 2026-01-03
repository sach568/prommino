<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class SellerController extends Controller
{
    public function addProduct(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'product_name' => 'required|string|max:255',
                'product_description' => 'nullable|string',
                'brands' => 'required|array|min:1',
                'brands.*.brand_name' => 'required|string|max:255',
                'brands.*.detail' => 'nullable|string',
                'brands.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'brands.*.price' => 'required|numeric|min:0',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validation error',
                    'errors' => $validator->errors()
                ], 422);
            }

            $product = Product::create([
                'seller_id' => auth()->id(),
                'product_name' => $request->product_name,
                'product_description' => $request->product_description,
            ]);

            foreach ($request->brands as $brandData) {
                $imagePath = null;

                if (isset($brandData['image']) && $brandData['image']->isValid()) {
                    $imagePath = $brandData['image']->store('brands', 'public');
                }

                Brand::create([
                    'product_id' => $product->id,
                    'brand_name' => $brandData['brand_name'],
                    'detail' => $brandData['detail'] ?? null,
                    'image' => $imagePath,
                    'price' => $brandData['price'],
                ]);
            }

            $product->load('brands');

            return response()->json([
                'status' => true,
                'message' => 'Product added successfully',
                'data' => $product
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to add product',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function listProducts(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 10);
            $products = Product::with('brands')
                ->where('seller_id', auth()->id())
                ->paginate($perPage);

            return response()->json([
                'status' => true,
                'message' => 'Products retrieved successfully',
                'data' => $products
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to retrieve products',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getProduct($id)
    {
        try {
            $product = Product::with('brands')
                ->where('seller_id', auth()->id())
                ->find($id);

            if (!$product) {
                return response()->json([
                    'status' => false,
                    'message' => 'Product not found'
                ], 404);
            }

            return response()->json([
                'status' => true,
                'message' => 'Product retrieved successfully',
                'data' => $product
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to retrieve product',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function generateProductPdf($id)
    {
        try {
            $product = Product::with('brands')
                ->where('seller_id', auth()->id())
                ->find($id);

            if (!$product) {
                return response()->json([
                    'status' => false,
                    'message' => 'Product not found'
                ], 404);
            }

            $totalPrice = $product->brands->sum('price');

            $pdf = Pdf::loadView('pdf.product-details', [
                'product' => $product,
                'totalPrice' => $totalPrice,
            ]);

            return $pdf->download("product_{$product->product_name}.pdf");

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to generate PDF',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function deleteProduct($id)
    {
        try {
            $product = Product::where('seller_id', auth()->id())
                ->find($id);

            if (!$product) {
                return response()->json([
                    'status' => false,
                    'message' => 'Product not found'
                ], 404);
            }

            // Delete associated brands images
            foreach ($product->brands as $brand) {
                if ($brand->image && Storage::disk('public')->exists($brand->image)) {
                    Storage::disk('public')->delete($brand->image);
                }
            }

            $product->delete();

            return response()->json([
                'status' => true,
                'message' => 'Product deleted successfully'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to delete product',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}