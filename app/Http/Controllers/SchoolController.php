<?php

namespace App\Http\Controllers;

use App\Models\School;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SchoolController extends Controller
{
    /**
     * Authorize admin users only.
     */
    private function authorizeAdmin(Request $request): void
    {
        $user = $request->user();
        if (! $user || ! $user->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }
    }

    /**
     * Display a listing of schools.
     */
    public function index(Request $request): View
    {
        $this->authorizeAdmin($request);

        $search = trim((string) $request->query('search', ''));

        $schools = School::query()
            ->withCount('profiles')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('head', 'like', "%{$search}%")
                        ->orWhere('district', 'like', "%{$search}%")
                        ->orWhere('state', 'like', "%{$search}%")
                        ->orWhere('contactno', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('schools.index', compact('schools', 'search'));
    }

    /**
     * Store a newly created school in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $validated = $this->validateSchool($request);

        School::create($validated);

        return redirect()
            ->route('schools.index')
            ->with('status', 'School created successfully.');
    }

    /**
     * Update the specified school in storage.
     */
    public function update(Request $request, School $school): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $validated = $this->validateSchool($request);

        $school->update($validated);

        return redirect()
            ->route('schools.index')
            ->with('status', 'School updated successfully.');
    }

    /**
     * Remove the specified school from storage.
     */
    public function destroy(Request $request, School $school): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $school->delete();

        return redirect()
            ->route('schools.index')
            ->with('status', 'School deleted successfully.');
    }

    /**
     * Validate school input fields.
     *
     * @return array{
     *     name: string,
     *     address: ?string,
     *     contactno: ?string,
     *     head: ?string,
     *     district: ?string,
     *     state: ?string,
     *     country: string
     * }
     */
    private function validateSchool(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'contactno' => ['nullable', 'string', 'max:50'],
            'head' => ['nullable', 'string', 'max:255'],
            'district' => ['nullable', 'string', 'max:255'],
            'state' => ['nullable', 'string', 'max:255'],
            'country' => ['nullable', 'string', 'max:255'],
        ]);

        $validated['country'] = trim((string) ($validated['country'] ?? '')) !== ''
            ? trim((string) $validated['country'])
            : 'India';

        return $validated;
    }
}
