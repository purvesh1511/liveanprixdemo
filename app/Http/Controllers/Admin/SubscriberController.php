<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Subscriber\SubscriberDataTableResource;
use App\Models\NewsletterSubscriber;
use App\Services\Subscriber\SubscriberServiceInterface;
use App\Support\DataTables\DataTableRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubscriberController extends Controller
{
    public function __construct(
        protected SubscriberServiceInterface $subscriberService
    ) {}

    public function index(): View
    {
        $this->authorize('viewAny', NewsletterSubscriber::class);

        return view('admin.subscribers.index');
    }

    public function data(Request $request): JsonResponse
    {
        $this->authorize('viewAny', NewsletterSubscriber::class);

        $result = $this->subscriberService->getForDataTable(
            DataTableRequest::fromRequest($request)
        );

        return response()->json([
            'draw' => $result['draw'],
            'recordsTotal' => $result['recordsTotal'],
            'recordsFiltered' => $result['recordsFiltered'],
            'data' => SubscriberDataTableResource::collection($result['models'])->resolve(),
        ]);
    }

    public function destroy($id): RedirectResponse
    {
        $subscriber = $this->subscriberService->findOrFail((int) $id);

        $this->authorize('delete', $subscriber);

        $this->subscriberService->delete($subscriber->id);

        return back()->with('success', 'Subscriber removed.');
    }
}
