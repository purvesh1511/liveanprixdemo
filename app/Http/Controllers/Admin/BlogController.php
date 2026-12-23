<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Blog\StoreBlogRequest;
use App\Http\Requests\Blog\UpdateBlogRequest;
use App\Http\Resources\Blog\BlogDataTableResource;
use App\Models\BlogPost;
use App\Services\Blog\BlogServiceInterface;
use App\Services\BlogCategory\BlogCategoryServiceInterface;
use App\Support\DataTables\DataTableRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function __construct(
        protected BlogServiceInterface $blogService,
        protected BlogCategoryServiceInterface $categoryService
    ) {}

    public function index(): View
    {
        $this->authorize('viewAny', BlogPost::class);

        return view('admin.blog.index');
    }

    public function data(Request $request): JsonResponse
    {
        $this->authorize('viewAny', BlogPost::class);

        $result = $this->blogService->getForDataTable(
            DataTableRequest::fromRequest($request)
        );

        return response()->json([
            'draw' => $result['draw'],
            'recordsTotal' => $result['recordsTotal'],
            'recordsFiltered' => $result['recordsFiltered'],
            'data' => BlogDataTableResource::collection($result['models'])->resolve(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', BlogPost::class);

        $categories = $this->categoryService->getActive();

        return view('admin.blog.create', compact('categories'));
    }

    public function store(StoreBlogRequest $request): RedirectResponse
    {
        $this->blogService->create($request->validated());

        return redirect()
            ->route('admin.blog.index')
            ->with('success', 'Blog post created successfully.');
    }

    public function edit(BlogPost $blog): View
    {
        $this->authorize('update', $blog);

        $categories = $this->categoryService->getActive();

        return view('admin.blog.edit', ['post' => $blog, 'categories' => $categories]);
    }

    public function update(UpdateBlogRequest $request, BlogPost $blog): RedirectResponse
    {
        $this->blogService->update($blog, $request->validated());

        return redirect()
            ->route('admin.blog.index')
            ->with('success', 'Blog post updated successfully.');
    }

    public function destroy(BlogPost $blog): RedirectResponse
    {
        $this->authorize('delete', $blog);

        $this->blogService->delete($blog);

        return redirect()
            ->route('admin.blog.index')
            ->with('success', 'Blog post deleted.');
    }
}
