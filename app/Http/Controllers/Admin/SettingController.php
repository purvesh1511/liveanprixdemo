<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Setting\UpdateSettingsRequest;
use App\Models\Setting;
use App\Services\Setting\SettingServiceInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function __construct(
        protected SettingServiceInterface $settingService
    ) {}

    public function index(): View
    {
        $this->authorize('viewAny', Setting::class);

        ['general' => $general, 'social' => $social, 'mail' => $mail] = $this->settingService->getGrouped();

        return view('admin.settings.index', compact('general', 'social', 'mail'));
    }

    public function update(UpdateSettingsRequest $request): RedirectResponse
    {
        $group = $request->input('group', 'general');

        $this->settingService->updateGroup($group, $request->validated());

        return back()->with('success', ucfirst($group) . ' settings updated successfully.');
    }
}