<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Services\CategoryService;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    protected CategoryService $service;

    public function __construct(CategoryService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $categories = $this->service->getAllCategories();
        return view('categories.index', compact('categories'));
    }

    public function store(CategoryRequest $request)
    {
        $this->service->createCategory($request->validated());
        return redirect()->route('categories.index')->with('toast', [
            'type' => 'success',
            'message' => 'Category created successfully!'
        ]);
    }

    public function update(CategoryRequest $request, $id)
    {
        $this->service->updateCategory($id, $request->validated());
        return redirect()->route('categories.index')->with('toast', [
            'type' => 'success',
            'message' => 'Category updated successfully!'
        ]);
    }

    public function destroy($id)
    {
        try {
            $this->service->deleteCategory($id);
            return redirect()->route('categories.index')->with('toast', [
                'type' => 'success',
                'message' => 'Category deleted successfully!'
            ]);
        } catch (\Exception $e) {
            return redirect()->route('categories.index')->with('toast', [
                'type' => 'error',
                'message' => 'Cannot delete category as it is currently in use.'
            ]);
        }
    }
}
