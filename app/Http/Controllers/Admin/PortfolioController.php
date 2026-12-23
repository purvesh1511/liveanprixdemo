<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portfolio\StorePortfolioRequest;
use App\Http\Requests\Portfolio\UpdatePortfolioRequest;
use App\Http\Resources\Portfolio\PortfolioDataTableResource;
use App\Models\Portfolio;
use App\Services\Portfolio\PortfolioServiceInterface;
use App\Support\DataTables\DataTableRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function __construct(
        protected PortfolioServiceInterface $portfolioService
    ) {}

    public function index(): View
    {
        $this->authorize('viewAny', Portfolio::class);

        return view('admin.portfolios.index');
    }

    public function data(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Portfolio::class);

        $result = $this->portfolioService->getForDataTable(
            DataTableRequest::fromRequest($request)
        );

        return response()->json([
            'draw' => $result['draw'],
            'recordsTotal' => $result['recordsTotal'],
            'recordsFiltered' => $result['recordsFiltered'],
            'data' => PortfolioDataTableResource::collection($result['models'])->resolve(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Portfolio::class);

        return view('admin.portfolios.create');
    }

    public function store(StorePortfolioRequest $request): RedirectResponse
    {
        $this->portfolioService->create($request->validated());

        return redirect()
            ->route('admin.portfolios.index')
            ->with('success', 'Portfolio item created successfully.');
    }

    public function edit(Portfolio $portfolio): View
    {
        $this->authorize('update', $portfolio);

        return view('admin.portfolios.edit', compact('portfolio'));
    }

    public function update(UpdatePortfolioRequest $request, Portfolio $portfolio): RedirectResponse
    {
        $this->portfolioService->update($portfolio, $request->validated());

        return redirect()
            ->route('admin.portfolios.index')
            ->with('success', 'Portfolio item updated successfully.');
    }

    public function destroy(Portfolio $portfolio): RedirectResponse
    {
        $this->authorize('delete', $portfolio);

        $this->portfolioService->delete($portfolio);

        return redirect()
            ->route('admin.portfolios.index')
            ->with('success', 'Portfolio item deleted.');
    }
}
