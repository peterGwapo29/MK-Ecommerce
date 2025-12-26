<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Yajra\DataTables\DataTables;

class ProductApiController extends Controller
{
    public function index()
    {
        $products = Product::with('category')
            ->where('status', 'active')
            ->get();

        return response()->json($products, 200);
    }

    public function show($id)
    {
        $product = Product::with('category')->find($id);

        if (!$product) {
            return response()->json(['message' => '❌ Product not found'], 404);
        }

        return response()->json($product, 200);
    }

    /* =========================
        DATATABLES API
    ========================== */
    public function datatables()
    {
        $products = Product::with('category')
            ->select('id', 'name', 'price', 'category_id', 'stock', 'image', 'status');

        return DataTables::of($products)
            ->addColumn('category', fn ($p) => $p->category->category_name ?? 'N/A')
            ->make(true);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric',
            'category_id' => 'required|integer',
            'stock'       => 'nullable|integer|min:0',
            'status'      => 'nullable|in:active,inactive',
        ]);

        $validated['status'] = $validated['status'] ?? 'active';
        $validated['stock']  = $validated['stock'] ?? 0;

        $product = Product::create($validated);

        return response()->json([
            'message' => '✅ Product created successfully',
            'data'    => $product
        ], 201);
    }

    /**
     * Supports PUT and PATCH
     * - PUT: send all required fields
     * - PATCH: send only fields you want to change
     */
    public function update(Request $request, $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => '❌ Product not found'], 404);
        }

        $validated = $request->validate([
            'name'        => 'sometimes|required|string|max:255',
            'price'       => 'sometimes|required|numeric',
            'category_id' => 'sometimes|required|integer',
            'stock'       => 'sometimes|nullable|integer|min:0',
            'status'      => 'sometimes|nullable|in:active,inactive',
        ]);

        $product->update($validated);

        return response()->json([
            'message' => '✅ Product updated successfully',
            'data'    => $product
        ], 200);
    }

    /* =========================
        SOFT DELETE (INACTIVE)
    ========================== */
    public function destroy($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => '❌ Product not found'], 404);
        }

        $product->update(['status' => 'inactive']);

        return response()->json(['message' => '✅ Product set to inactive'], 200);
    }

    /* =========================
        RESTORE PRODUCT
    ========================== */
    public function restore($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => '❌ Product not found'], 404);
        }

        $product->update(['status' => 'active']);

        return response()->json(['message' => '✅ Product restored'], 200);
    }

    /* =========================
        FILTER & SORT PRODUCTS
    ========================== */
    public function filter(Request $request)
    {
        $query = Product::with('category')
            ->where('status', 'active');

        if ($request->filled('category') && $request->category !== 'all') {
            $cat = strtolower($request->category);
            $query->whereHas('category', function ($q) use ($cat) {
                $q->whereRaw('LOWER(category_name) = ?', [$cat]);
            });
        }

        match ($request->sort) {
            'highlow' => $query->orderBy('price', 'desc'),
            'lowhigh' => $query->orderBy('price', 'asc'),
            default   => $query->orderBy('created_at', 'desc'),
        };

        return response()->json($query->get(), 200);
    }
}
