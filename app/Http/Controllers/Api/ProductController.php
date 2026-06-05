<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    /**
     * Append real review stats and sold count to a product collection or paginator.
     * Runs two efficient aggregate queries instead of N+1.
     */
    private function appendStats($products)
    {
        // Collect all product IDs in this batch
        $isCollection = $products instanceof \Illuminate\Database\Eloquent\Collection;
        $isSingle     = $products instanceof Product;

        $ids = $isSingle
            ? [$products->id]
            : ($isCollection ? $products->pluck('id')->all() : $products->pluck('id')->all());

        if (empty($ids)) return $products;

        // Aggregate review stats per product in one query
        $reviewStats = DB::table('reviews')
            ->whereIn('product_id', $ids)
            ->select(
                'product_id',
                DB::raw('COUNT(*) as reviews_count'),
                DB::raw('ROUND(AVG(rating), 1) as avg_rating')
            )
            ->groupBy('product_id')
            ->get()
            ->keyBy('product_id');

        // Aggregate sold quantities per product in one query
        $soldStats = DB::table('order_items')
            ->whereIn('product_id', $ids)
            ->select('product_id', DB::raw('SUM(quantity) as sold_count'))
            ->groupBy('product_id')
            ->get()
            ->keyBy('product_id');

        $applyStats = function ($product) use ($reviewStats, $soldStats) {
            $rs = $reviewStats->get($product->id);
            $ss = $soldStats->get($product->id);
            $product->reviews_count = $rs ? (int) $rs->reviews_count : 0;
            $product->avg_rating    = $rs ? (float) $rs->avg_rating  : null;
            $product->sold_count    = $ss ? (int) $ss->sold_count     : 0;
            return $product;
        };

        if ($isSingle) {
            return $applyStats($products);
        }

        if ($isCollection) {
            return $products->each($applyStats);
        }

        // Paginator — mutate the underlying items collection
        $products->getCollection()->each($applyStats);
        return $products;
    }

    /**
     * Display a listing of the resource (paginated).
     */
    public function index()
    {
        $products = Product::with('category:id,name')->latest()->paginate(15);
        $this->appendStats($products);
        return $this->sendResponse($products, 'showing all products');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation error',
                'errors'  => $validator->errors()
            ], 422);
        }

        $product = Product::create($validator->validated());

        return response()->json([
            'message' => 'Product created successfully',
            'product' => $product
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        $product->load('category:id,name');
        $this->appendStats($product);
        return $this->sendResponse($product, 'showing product details');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validator = Validator::make($request->all(), [
            'name'        => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'sometimes|required|numeric|min:0',
            'stock'       => 'sometimes|required|integer|min:0',
            'category_id' => 'sometimes|required|exists:categories,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation error',
                'errors'  => $validator->errors()
            ], 422);
        }

        $product->update($validator->validated());

        return response()->json([
            'message' => 'Product updated successfully',
            'product' => $product
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return response()->json([
            'message' => 'Product deleted successfully'
        ]);
    }

    /**
     * Search for products by name or description.
     */
    public function search(Request $request)
    {
        $query = $request->query('query', '');

        if (trim($query) === '') {
            return response()->json([
                'message' => 'Search query is required',
                'data'    => []
            ], 400);
        }

        $products = Product::with('category:id,name')
            ->where('name', 'LIKE', '%' . $query . '%')
            ->orWhere('description', 'LIKE', '%' . $query . '%')
            ->get();

        $this->appendStats($products);

        return $this->sendResponse($products, 'showing search results');
    }
}
