<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BlogCategory\StoreBlogCategoryRequest;
use App\Http\Requests\BlogCategory\UpdateBlogCategoryRequest;
use App\Http\Resources\BlogCategory\BlogCategoryDataTableResource;
use App\Models\BlogCategory;
use App\Services\BlogCategory\BlogCategoryServiceInterface;
use App\Support\DataTables\DataTableRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogCategoryController extends Controller
{
    public function __construct(
        protected BlogCategoryServiceInterface $categoryService
    ) {}

    public function index(): View
    {
        $this->authorize('viewAny', BlogCategory::class);

        return view('admin.blog.categories.index');
    }

    public function data(Request $request): JsonResponse
    {
        $this->authorize('viewAny', BlogCategory::class);

        $result = $this->categoryService->getForDataTable(
            DataTableRequest::fromRequest($request)
        );

        return response()->json([
            'draw' => $result['draw'],
            'recordsTotal' => $result['recordsTotal'],
            'recordsFiltered' => $result['recordsFiltered'],
            'data' => BlogCategoryDataTableResource::collection($result['models'])->resolve(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', BlogCategory::class);

        return view('admin.blog.categories.create');
    }

    public function store(StoreBlogCategoryRequest $request): RedirectResponse
    {
        $this->categoryService->create($request->validated());

        return redirect()
            ->route('admin.blog-categories.index')
            ->with('success', 'Category created successfully.');
    }

    public function edit(BlogCategory $category): View
    {
        $this->authorize('update', $category);

        return view('admin.blog.categories.edit', compact('category'));
    }

    public function update(UpdateBlogCategoryRequest $request, BlogCategory $category): RedirectResponse
    {
        $this->categoryService->update($category, $request->validated());

        return redirect()
            ->route('admin.blog-categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(BlogCategory $category): RedirectResponse
    {
        $this->authorize('delete', $category);

        $this->categoryService->delete($category);

        return redirect()
            ->route('admin.blog-categories.index')
            ->with('success', 'Category deleted.');
    }
}
