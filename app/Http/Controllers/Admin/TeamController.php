<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Team\StoreTeamRequest;
use App\Http\Requests\Team\UpdateTeamRequest;
use App\Http\Resources\Team\TeamDataTableResource;
use App\Models\TeamMember;
use App\Services\Team\TeamServiceInterface;
use App\Support\DataTables\DataTableRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeamController extends Controller
{
    public function __construct(
        protected TeamServiceInterface $teamService
    ) {}

    public function index(): View
    {
        $this->authorize('viewAny', TeamMember::class);

        return view('admin.team.index');
    }

    public function data(Request $request): JsonResponse
    {
        $this->authorize('viewAny', TeamMember::class);

        $result = $this->teamService->getForDataTable(
            DataTableRequest::fromRequest($request)
        );

        return response()->json([
            'draw' => $result['draw'],
            'recordsTotal' => $result['recordsTotal'],
            'recordsFiltered' => $result['recordsFiltered'],
            'data' => TeamDataTableResource::collection($result['models'])->resolve(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', TeamMember::class);

        return view('admin.team.create');
    }

    public function store(StoreTeamRequest $request): RedirectResponse
    {
        $this->teamService->create($request->validated());

        return redirect()
            ->route('admin.team.index')
            ->with('success', 'Team member created successfully.');
    }

    public function edit(TeamMember $team): View
    {
        $this->authorize('update', $team);

        return view('admin.team.edit', ['teamMember' => $team]);
    }

    public function update(UpdateTeamRequest $request, TeamMember $team): RedirectResponse
    {
        $this->teamService->update($team, $request->validated());

        return redirect()
            ->route('admin.team.index')
            ->with('success', 'Team member updated successfully.');
    }

    public function destroy(TeamMember $team): RedirectResponse
    {
        $this->authorize('delete', $team);

        $this->teamService->delete($team);

        return redirect()
            ->route('admin.team.index')
            ->with('success', 'Team member deleted.');
    }
}
