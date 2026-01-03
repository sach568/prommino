<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class SellerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:seller');
    }

    public function dashboard()
    {
        $totalProducts = Product::where('seller_id', auth()->id())->count();
        return view('seller.dashboard', compact('totalProducts'));
    }

    public function addProductForm()
    {
        return view('seller.add-product');
    }

    public function addProduct(Request $request)
    {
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
            return back()->withErrors($validator)->withInput()->with('error', 'Validation failed!');
        }

        try {
            DB::beginTransaction();

            $product = Product::create([
                'seller_id' => auth()->id(),
                'product_name' => $request->product_name,
                'product_description' => $request->product_description,
            ]);

            foreach ($request->brands as $index => $brandData) {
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

            DB::commit();

            return redirect()->route('seller.products')->with('success', 'Product added successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to add product: ' . $e->getMessage());
        }
    }

    public function listProducts()
    {
        $products = Product::with('brands')
            ->where('seller_id', auth()->id())
            ->paginate(10);

        return view('seller.products', compact('products'));
    }

    public function generateProductPdf($productId)
    {
        try {
            $product = Product::with('brands')
                ->where('id', $productId)
                ->where('seller_id', auth()->id())
                ->firstOrFail();

            $totalPrice = $product->brands->sum('price');

            $pdf = Pdf::loadView('pdf.product-details', [
                'product' => $product,
                'totalPrice' => $totalPrice,
            ]);

            return $pdf->download("product_{$product->product_name}.pdf");

        } catch (\Exception $e) {
            return back()->with('error', 'Failed to generate PDF.');
        }
    }

    public function deleteProduct($productId)
    {
        try {
            $product = Product::where('id', $productId)
                ->where('seller_id', auth()->id())
                ->first();

            if (!$product) {
                return back()->with('error', 'Product not found.');
            }

            $product->delete();

            return redirect('/seller/products')->with('success', 'Product deleted successfully.');

        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete product.');
        }
    }
}