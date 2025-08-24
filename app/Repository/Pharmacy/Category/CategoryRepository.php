<?php

namespace App\Repository\Pharmacy\Category;

use App\Models\Category;
use App\Traits\UploadTrait;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Interfaces\Pharmacy\Category\CategoryRepositoryInterface;

class CategoryRepository implements CategoryRepositoryInterface
{
    use UploadTrait;

    public function index()
    {
        $categories = Category::where('pharmacist_id', Auth::user()->id)->get();
        return view('pharmacist.Categories.index', compact('categories'));
    }

    public function create()
    {
        return view('pharmacist.Categories.create');
    }

    public function store($request)
    {
        DB::beginTransaction();
        try {
            $categories = new Category();
            $categories->name = $request->name;
            $categories->description = $request->description;
            $categories->pharmacist_id = Auth::user()->id;
            $categories->save();
            $this->verifyAndStoreImage($request, 'category_image', 'categories', 'upload_image', $categories->id, 'App\\Models\\Category');
            DB::commit();
            session()->flash('add');
            return redirect()->route('pharmacist.Category.index');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show($id)
    {
        $medicines = Category::findOrFail($id)->medicines;
        $category = Category::where('id', $id)->first();
        return view('pharmacist.Categories.show', compact('category', 'medicines'));
    }

    public function edit($id)
    {
        $category = Category::where('id', $id)->first();
        return view('pharmacist.Categories.edit', compact('category'));
    }

    public function update($request, $id)
    {
        DB::beginTransaction();
        try {
            $category = Category::findorfail($id);
            $category->name = $request->name;
            $category->description = $request->description;
            $category->save();
            if ($request->has('category_image')) {
                if ($category->image) {
                    $old_img = $category->image->path;
                    $this->Delete_attachment('upload_image', 'categories/' . $old_img, $id);
                }
                $this->verifyAndStoreImage($request, 'category_image', 'categories', 'upload_image', $category->id, 'App\\Models\\Category');
            }
            DB::commit();
            session()->flash('edit');
            return redirect()->route('pharmacist.Category.index');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy($request, $id)
    {
        if ($request->image) {
            $this->Delete_attachment('upload_image', 'categories/' . $request->image, $id, $request->image);
        }
        Category::where('id', $id)->delete();
        session()->flash('delete');
        return redirect()->route('pharmacist.Category.index')->with('success', 'data deleted successfully');
    }
} 