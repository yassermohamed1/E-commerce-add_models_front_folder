<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Request as HttpFoundationRequest;

use function Laravel\Prompts\select;

class CategoryController extends Controller
{
    //     public function __construct()
    //     {
    //         $this->middleware(['auth']);
    //     }

    public function index()
    {
        // return all categories
        $e = request();

        $categories = Category::with('parent')->withCount('products')
            // ->select('categories.*')
            // ->selectRaw('(select count(*) from products where category_id = categories.id) as products_count')
            ->filter($e->query())
            ->paginate(10);



        return view('admin.categories.list', compact('categories'));
    }

    public function create()
    {
        // return all categories

        $parents =  Category::get();


        return view('admin.categories.create', compact('parents'));
    }
    public function show(Category $category)
    {
        $products = $category->products()->paginate(2);

        return view('admin.categories.show', compact('category', 'products'));
    }


    public function store(Request $request)
    {
        $request->validate(Category::rules(), [
            'unique' => 'this is the name already exists',
        ]);

        $request->merge(
            [
                "slug" => Str::slug($request->post("name"))
            ]
        );
        $data = $request->except("image");
        $data["image"] = $this->uploadimage($request);
        $category = Category::create($data);
        // PRG
        return Redirect::route("categories.index")->with("success", "Category Added");
    }


    public function showupdate(Category $category)
    {
        $parents = Category::whereNull('parent_id')
            ->where('id', '!=', $category->id)
            ->get();

        return view('admin.categories.edit', compact('category', 'parents'));
    }



    public function update(CategoryRequest $request, $id)
    {


        $category = Category::find($id);
        $old_image = $category->image;
        $data = $request->except("image");

        $path = $this->uploadimage($request);
        if ($path) {
            $data["image"] = $path;
        }



        $category->update($data);
        if ($old_image && $path) {
            Storage::disk("public")->delete($old_image);
        }
        return Redirect::route("categories.index")->with("success", "Category updated");

        // update a specific category
    }

    public function delete($id)
    {

        $category = Category::findOrFail($id);



        $category->delete();
        if ($category->image) {
            Storage::disk("public")->delete($category->image);
        }
        return Redirect::route("categories.index")->with("success", "Category deleted");

        // delete a specific category
    }
    public function trash()
    {
        $categories = Category::onlyTrashed()->paginate();
        return view('admin.categories.trash', compact('categories'));
    }

    public function restore(Request $request, $id)
    {
        $category = Category::withTrashed()->findOrFail($id);
        $category->restore();

        return Redirect::route("categories.trash")->with("success", "Category restored");
    }

    public function forceDelete(Request $request, $id)
    {
        $category = Category::withTrashed()->findOrFail($id);
        $category->forceDelete();

        return Redirect::route("categories.trash")->with("success", "Category deleted permanently");
    }



    protected function uploadimage(Request $request)
    {
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $path = $file->store('upload', 'public');
            return $path;
        }
    }
}
