<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\HireInquiry\HireInquiryDataTableResource;
use App\Models\HireInquiry;
use App\Services\HireInquiry\HireInquiryServiceInterface;
use App\Support\DataTables\DataTableRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HireInquiryController extends Controller
{
    public function __construct(
        protected HireInquiryServiceInterface $inquiryService
    ) {}

    public function index(): View
    {
        $this->authorize('viewAny', HireInquiry::class);

        return view('admin.hire-inquiries.index');
    }

    public function data(Request $request): JsonResponse
    {
        $this->authorize('viewAny', HireInquiry::class);

        $result = $this->inquiryService->getForDataTable(
            DataTableRequest::fromRequest($request)
        );

        return response()->json([
            'draw' => $result['draw'],
            'recordsTotal' => $result['recordsTotal'],
            'recordsFiltered' => $result['recordsFiltered'],
            'data' => HireInquiryDataTableResource::collection($result['models'])->resolve(),
        ]);
    }

    public function show($id): View
    {
        $inquiry = $this->inquiryService->findOrFail((int) $id);

        $this->authorize('view', $inquiry);

        if (! $inquiry->is_read) {
            $inquiry = $this->inquiryService->markRead($inquiry->id);
        }

        return view('admin.inquiries.show', ['inquiry' => $inquiry]);
    }

    public function markRead($id): RedirectResponse
    {
        $inquiry = $this->inquiryService->findOrFail((int) $id);

        $this->authorize('update', $inquiry);

        $this->inquiryService->markRead($inquiry->id);

        return back()->with('success', 'Marked as read.');
    }

    public function destroy($id): RedirectResponse
    {
        $inquiry = $this->inquiryService->findOrFail((int) $id);

        $this->authorize('delete', $inquiry);

        $this->inquiryService->delete($inquiry->id);

        return redirect()
            ->route('admin.hire-inquiries.index')
            ->with('success', 'Hire inquiry deleted.');
    }
}
