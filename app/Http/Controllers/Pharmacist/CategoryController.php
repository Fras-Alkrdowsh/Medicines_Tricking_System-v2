<?php

namespace App\Http\Controllers\Pharmacist;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Interfaces\Pharmacy\Category\CategoryRepositoryInterface;
use App\Http\Requests\Category\CategoryRequest;
use App\Http\Requests\Category\UpdateCategoryRequest;

class CategoryController extends Controller
{
    private $categories;

    public function __construct(CategoryRepositoryInterface $categoryRepository)
    {
        $this->categories = $categoryRepository;
    }

    public function index()
    {
        return $this->categories->index();
    }

    public function create()
    {
        return $this->categories->create();
    }

    public function store(CategoryRequest $request)
    {
        return $this->categories->store($request);
    }

    public function show(string $id)
    {
        return $this->categories->show($id);
    }

    public function edit(string $id)
    {
        return $this->categories->edit($id);
    }

    public function update(UpdateCategoryRequest $request, string $id)
    {
        return $this->categories->update($request, $id);
            }

    public function destroy(Request $request, string $id)
    {
        return $this->categories->destroy($request, $id);
    }
}
