<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('admin.products.list', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        // إنشاء slug من الاسم
        $request->merge(['slug' => Str::slug($request->post('name'))]);

        $data = $request->except('image');
        $data['image'] = $this->uploadImage($request);          // رفع الصورة
        $data['compare_price'] = $request->post('compare_price') ?: 0;
        $data['active'] = $request->has('active') ? 1 : 0;

        Product::create($data);

        return Redirect::route('products.index')->with('success', 'Product Added');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id); // لو مش موجود → 404
        $categories = Category::all();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $old_image = $product->image;

        $data = $request->except('image');
        $data['slug'] = Str::slug($request->post('name'));
        $data['active'] = $request->has('active') ? 1 : 0;

        $path = $this->uploadImage($request);
        if ($path) {
            $data['image'] = $path;
        }

        $product->update($data);

        // حذف الصورة القديمة لو اتغيرت
        if ($old_image && $path) {
            Storage::disk('public')->delete($old_image);
        }

        return Redirect::route('products.index')->with('success', 'Product Updated');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return Redirect::route('products.index')->with('success', 'Product Deleted');
    }

    // دالة رفع الصورة
    protected function uploadImage(Request $request)
    {
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            // يخزن الصورة في storage/app/public/upload
            return $file->store('upload', 'public');
        }
        return null;
    }
}
