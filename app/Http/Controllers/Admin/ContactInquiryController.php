<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\ContactInquiry\ContactInquiryDataTableResource;
use App\Models\ContactInquiry;
use App\Services\ContactInquiry\ContactInquiryServiceInterface;
use App\Support\DataTables\DataTableRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactInquiryController extends Controller
{
    public function __construct(
        protected ContactInquiryServiceInterface $inquiryService
    ) {}

    public function index(): View
    {
        $this->authorize('viewAny', ContactInquiry::class);

        return view('admin.contact-inquiries.index');
    }

    public function data(Request $request): JsonResponse
    {
        $this->authorize('viewAny', ContactInquiry::class);

        $result = $this->inquiryService->getForDataTable(
            DataTableRequest::fromRequest($request)
        );

        return response()->json([
            'draw' => $result['draw'],
            'recordsTotal' => $result['recordsTotal'],
            'recordsFiltered' => $result['recordsFiltered'],
            'data' => ContactInquiryDataTableResource::collection($result['models'])->resolve(),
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
            ->route('admin.contact-inquiries.index')
            ->with('success', 'Contact inquiry deleted.');
    }
}
