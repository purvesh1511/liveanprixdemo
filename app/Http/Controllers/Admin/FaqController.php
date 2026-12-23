<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Faq\StoreFaqRequest;
use App\Http\Requests\Faq\UpdateFaqRequest;
use App\Http\Resources\Faq\FaqDataTableResource;
use App\Models\Faq;
use App\Services\Faq\FaqServiceInterface;
use App\Support\DataTables\DataTableRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function __construct(
        protected FaqServiceInterface $faqService
    ) {}

    public function index(): View
    {
        $this->authorize('viewAny', Faq::class);

        return view('admin.faqs.index');
    }

    public function data(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Faq::class);

        $result = $this->faqService->getForDataTable(
            DataTableRequest::fromRequest($request)
        );

        return response()->json([
            'draw' => $result['draw'],
            'recordsTotal' => $result['recordsTotal'],
            'recordsFiltered' => $result['recordsFiltered'],
            'data' => FaqDataTableResource::collection($result['models'])->resolve(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Faq::class);

        return view('admin.faqs.create');
    }

    public function store(StoreFaqRequest $request): RedirectResponse
    {
        $this->faqService->create($request->validated());

        return redirect()
            ->route('admin.faqs.index')
            ->with('success', 'FAQ created successfully.');
    }

    public function edit(Faq $faq): View
    {
        $this->authorize('update', $faq);

        return view('admin.faqs.edit', compact('faq'));
    }

    public function update(UpdateFaqRequest $request, Faq $faq): RedirectResponse
    {
        $this->faqService->update($faq, $request->validated());

        return redirect()
            ->route('admin.faqs.index')
            ->with('success', 'FAQ updated successfully.');
    }

    public function destroy(Faq $faq): RedirectResponse
    {
        $this->authorize('delete', $faq);

        $this->faqService->delete($faq);

        return redirect()
            ->route('admin.faqs.index')
            ->with('success', 'FAQ deleted.');
    }
}
