<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Service\StoreServiceRequest;
use App\Http\Requests\Service\UpdateServiceRequest;
use App\Http\Resources\Service\ServiceDataTableResource;
use App\Models\Service;
use App\Services\Service\ServiceServiceInterface;
use App\Support\DataTables\DataTableRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function __construct(
        protected ServiceServiceInterface $serviceService
    ) {}

    public function index(): View
    {
        $this->authorize('viewAny', Service::class);

        return view('admin.services.index');
    }

    /**
     * Server-side DataTables data source for the services listing.
     */
    public function data(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Service::class);

        $result = $this->serviceService->getForDataTable(
            DataTableRequest::fromRequest($request)
        );

        return response()->json([
            'draw' => $result['draw'],
            'recordsTotal' => $result['recordsTotal'],
            'recordsFiltered' => $result['recordsFiltered'],
            'data' => ServiceDataTableResource::collection($result['models'])->resolve(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Service::class);

        return view('admin.services.create');
    }

    public function store(StoreServiceRequest $request): RedirectResponse
    {
        $this->serviceService->create($request->validated());

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Service created successfully.');
    }

    public function edit(Service $service): View
    {
        $this->authorize('update', $service);

        return view('admin.services.edit', compact('service'));
    }

    public function update(UpdateServiceRequest $request, Service $service): RedirectResponse
    {
        $this->serviceService->update($service, $request->validated());

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Service updated successfully.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $this->authorize('delete', $service);

        $this->serviceService->delete($service);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Service deleted.');
    }
}
