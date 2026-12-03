<x-layouts.app title="Schools Management - Study App">
    <div class="py-8 w-full px-4 sm:px-6 lg:px-8 space-y-8">

        <!-- Header Banner -->
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-indigo-950 via-slate-900 to-slate-900 border border-indigo-500/30 p-6 sm:p-8 shadow-2xl">
            <div class="relative z-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
                <div>
                    <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-indigo-500/20 border border-indigo-500/40 text-indigo-300 text-xs font-semibold uppercase tracking-wider mb-3">
                        <span class="w-2 h-2 rounded-full bg-indigo-400 animate-pulse"></span>
                        <span>Admin Only</span>
                    </div>
                    <h1 class="text-3xl font-extrabold text-white tracking-tight sm:text-4xl">
                        Schools Management
                    </h1>
                    <p class="mt-2 text-slate-300 text-sm max-w-xl">
                        Create, update, and manage schools registered in the platform.
                    </p>
                </div>

                <div class="flex items-center flex-wrap gap-3">
                    <a href="{{ route('dashboard') }}" class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 font-medium text-sm transition-all flex items-center space-x-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    <button type="button" onclick="openCreateSchoolModal()" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-sm transition-all shadow-lg shadow-indigo-600/30 flex items-center space-x-2 cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Add New School</span>
                    </button>
                </div>
            </div>
        </div>

        @if (session('status'))
            <div class="p-4 rounded-xl bg-emerald-950/70 border border-emerald-500/40 text-emerald-300 text-sm font-semibold flex items-center space-x-2">
                <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        <!-- Search & Directory Card -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center space-x-3">
                    <h3 class="text-lg font-bold text-white">All Schools</h3>
                    <span class="text-xs text-slate-400 bg-slate-800 px-3 py-1 rounded-full border border-slate-700">
                        Total: {{ $schools->total() }}
                    </span>
                </div>

                <form method="GET" action="{{ route('schools.index') }}" class="flex items-center gap-2 w-full sm:w-auto">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Search school, head, district, state..." class="w-full sm:w-72 px-3.5 py-2 rounded-xl bg-slate-950 border border-slate-700 text-slate-100 placeholder-slate-500 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs sm:text-sm font-semibold transition-colors cursor-pointer shrink-0">
                        Search
                    </button>
                    @if ($search !== '')
                        <a href="{{ route('schools.index') }}" class="px-3 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-medium border border-slate-700 transition-colors shrink-0">
                            Clear
                        </a>
                    @endif
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-950/60 border-b border-slate-800 text-slate-400 uppercase text-[11px] font-semibold tracking-wider">
                            <th class="py-3.5 px-6">School Name &amp; Address</th>
                            <th class="py-3.5 px-6">Head / Principal</th>
                            <th class="py-3.5 px-6">Contact No.</th>
                            <th class="py-3.5 px-6">Location</th>
                            <th class="py-3.5 px-6 text-center">Linked Users</th>
                            <th class="py-3.5 px-6 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60 text-slate-300">
                        @forelse ($schools as $school)
                            <tr class="hover:bg-slate-800/40 transition-colors">
                                <td class="py-4 px-6 max-w-xs">
                                    <div class="font-semibold text-white">{{ $school->name }}</div>
                                    @if ($school->address)
                                        <div class="text-xs text-slate-400 mt-0.5 line-clamp-2">{{ $school->address }}</div>
                                    @endif
                                </td>
                                <td class="py-4 px-6 text-xs text-slate-300">
                                    {{ $school->head ?: '—' }}
                                </td>
                                <td class="py-4 px-6 text-xs font-mono text-slate-300">
                                    {{ $school->contactno ?: '—' }}
                                </td>
                                <td class="py-4 px-6 text-xs text-slate-300">
                                    {{ collect([$school->district, $school->state, $school->country])->filter()->implode(', ') ?: '—' }}
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-500/15 text-indigo-300 border border-indigo-500/30">
                                        {{ $school->profiles_count }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-right space-x-2 whitespace-nowrap">
                                    <button type="button" onclick="openEditSchoolModal({{ json_encode([
                                        'id' => $school->id,
                                        'name' => $school->name,
                                        'head' => $school->head,
                                        'contactno' => $school->contactno,
                                        'district' => $school->district,
                                        'state' => $school->state,
                                        'country' => $school->country,
                                        'address' => $school->address,
                                    ]) }})" class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-indigo-300 text-xs font-semibold border border-slate-700 transition-colors inline-flex items-center space-x-1 cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        <span>Edit</span>
                                    </button>

                                    <form method="POST" action="{{ route('schools.destroy', $school) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete this school?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-950/60 hover:bg-red-900/60 text-red-300 text-xs font-semibold border border-red-800/40 transition-colors inline-flex items-center space-x-1 cursor-pointer">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            <span>Delete</span>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-10 text-center text-slate-500">
                                    No schools found. Click "Add New School" to create one.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($schools->hasPages())
                <div class="px-6 py-4 border-t border-slate-800">
                    {{ $schools->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- CREATE SCHOOL MODAL -->
    @php
        $isCreateSchoolModalOpen = $errors->any() && old('_method') !== 'PUT';
    @endphp
    <div id="createSchoolModal" class="{{ $isCreateSchoolModalOpen ? '' : 'hidden' }} fixed inset-0 z-50 bg-black/75 backdrop-blur-sm overflow-y-auto p-2 sm:p-4 flex justify-center items-start">
        <div class="bg-slate-900 border border-slate-800 rounded-2xl w-full max-w-2xl overflow-hidden shadow-2xl my-8">
            <div class="px-6 py-4 border-b border-slate-800 flex items-center justify-between bg-slate-950/80">
                <h3 class="text-lg font-bold text-white">Add New School</h3>
                <button type="button" onclick="closeCreateSchoolModal()" class="text-slate-400 hover:text-white transition-colors cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form method="POST" action="{{ route('schools.store') }}" class="p-6 space-y-4">
                @csrf

                <div>
                    <label for="create_school_name" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1">School Name <span class="text-red-400">*</span></label>
                    <input type="text" id="create_school_name" name="name" required value="{{ old('_method') !== 'PUT' ? old('name') : '' }}" placeholder="Enter school name..." class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-slate-100 placeholder-slate-500 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    @error('name')
                        @if (old('_method') !== 'PUT')
                            <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                        @endif
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="create_school_head" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1">Head / Principal</label>
                        <input type="text" id="create_school_head" name="head" value="{{ old('_method') !== 'PUT' ? old('head') : '' }}" placeholder="Principal / Head name" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-slate-100 placeholder-slate-500 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="create_school_contactno" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1">Contact No.</label>
                        <input type="text" id="create_school_contactno" name="contactno" value="{{ old('_method') !== 'PUT' ? old('contactno') : '' }}" placeholder="Phone number" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-slate-100 placeholder-slate-500 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="create_school_district" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1">District</label>
                        <input type="text" id="create_school_district" name="district" value="{{ old('_method') !== 'PUT' ? old('district') : '' }}" placeholder="District" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-slate-100 placeholder-slate-500 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="create_school_state" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1">State</label>
                        <input type="text" id="create_school_state" name="state" value="{{ old('_method') !== 'PUT' ? old('state') : '' }}" placeholder="State" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-slate-100 placeholder-slate-500 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="create_school_country" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1">Country</label>
                        <input type="text" id="create_school_country" name="country" value="{{ old('_method') !== 'PUT' ? old('country', 'India') : 'India' }}" placeholder="India" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-slate-100 placeholder-slate-500 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>

                <div>
                    <label for="create_school_address" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1">Address</label>
                    <textarea id="create_school_address" name="address" rows="3" placeholder="Full school address..." class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-slate-100 placeholder-slate-500 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('_method') !== 'PUT' ? old('address') : '' }}</textarea>
                </div>

                <div class="pt-4 border-t border-slate-800 flex justify-end space-x-3">
                    <button type="button" onclick="closeCreateSchoolModal()" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold border border-slate-700 transition-colors cursor-pointer">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-semibold shadow-lg shadow-indigo-600/30 transition-all cursor-pointer">Save School</button>
                </div>
            </form>
        </div>
    </div>

    <!-- EDIT SCHOOL MODAL -->
    @php
        $isEditSchoolModalOpen = $errors->any() && old('_method') === 'PUT';
    @endphp
    <div id="editSchoolModal" class="{{ $isEditSchoolModalOpen ? '' : 'hidden' }} fixed inset-0 z-50 bg-black/75 backdrop-blur-sm overflow-y-auto p-2 sm:p-4 flex justify-center items-start">
        <div class="bg-slate-900 border border-slate-800 rounded-2xl w-full max-w-2xl overflow-hidden shadow-2xl my-8">
            <div class="px-6 py-4 border-b border-slate-800 flex items-center justify-between bg-slate-950/80">
                <h3 class="text-lg font-bold text-white">Edit School</h3>
                <button type="button" onclick="closeEditSchoolModal()" class="text-slate-400 hover:text-white transition-colors cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form id="editSchoolForm" method="POST" action="{{ old('_method') === 'PUT' ? old('_edit_action_url', '') : '' }}" class="p-6 space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" id="edit_school_action_url" name="_edit_action_url" value="{{ old('_method') === 'PUT' ? old('_edit_action_url', '') : '' }}">

                <div>
                    <label for="edit_school_name" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1">School Name <span class="text-red-400">*</span></label>
                    <input type="text" id="edit_school_name" name="name" required value="{{ old('_method') === 'PUT' ? old('name') : '' }}" placeholder="Enter school name..." class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-slate-100 placeholder-slate-500 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    @error('name')
                        @if (old('_method') === 'PUT')
                            <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                        @endif
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="edit_school_head" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1">Head / Principal</label>
                        <input type="text" id="edit_school_head" name="head" value="{{ old('_method') === 'PUT' ? old('head') : '' }}" placeholder="Principal / Head name" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-slate-100 placeholder-slate-500 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="edit_school_contactno" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1">Contact No.</label>
                        <input type="text" id="edit_school_contactno" name="contactno" value="{{ old('_method') === 'PUT' ? old('contactno') : '' }}" placeholder="Phone number" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-slate-100 placeholder-slate-500 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="edit_school_district" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1">District</label>
                        <input type="text" id="edit_school_district" name="district" value="{{ old('_method') === 'PUT' ? old('district') : '' }}" placeholder="District" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-slate-100 placeholder-slate-500 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="edit_school_state" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1">State</label>
                        <input type="text" id="edit_school_state" name="state" value="{{ old('_method') === 'PUT' ? old('state') : '' }}" placeholder="State" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-slate-100 placeholder-slate-500 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="edit_school_country" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1">Country</label>
                        <input type="text" id="edit_school_country" name="country" value="{{ old('_method') === 'PUT' ? old('country') : '' }}" placeholder="India" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-slate-100 placeholder-slate-500 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>

                <div>
                    <label for="edit_school_address" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1">Address</label>
                    <textarea id="edit_school_address" name="address" rows="3" placeholder="Full school address..." class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-slate-100 placeholder-slate-500 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('_method') === 'PUT' ? old('address') : '' }}</textarea>
                </div>

                <div class="pt-4 border-t border-slate-800 flex justify-end space-x-3">
                    <button type="button" onclick="closeEditSchoolModal()" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold border border-slate-700 transition-colors cursor-pointer">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-semibold shadow-lg shadow-indigo-600/30 transition-all cursor-pointer">Update School</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openCreateSchoolModal() {
            document.getElementById('createSchoolModal').classList.remove('hidden');
        }

        function closeCreateSchoolModal() {
            document.getElementById('createSchoolModal').classList.add('hidden');
        }

        function openEditSchoolModal(data) {
            const actionUrl = '/schools/' + data.id;
            document.getElementById('editSchoolForm').action = actionUrl;
            document.getElementById('edit_school_action_url').value = actionUrl;
            document.getElementById('edit_school_name').value = data.name || '';
            document.getElementById('edit_school_head').value = data.head || '';
            document.getElementById('edit_school_contactno').value = data.contactno || '';
            document.getElementById('edit_school_district').value = data.district || '';
            document.getElementById('edit_school_state').value = data.state || '';
            document.getElementById('edit_school_country').value = data.country || 'India';
            document.getElementById('edit_school_address').value = data.address || '';
            document.getElementById('editSchoolModal').classList.remove('hidden');
        }

        function closeEditSchoolModal() {
            document.getElementById('editSchoolModal').classList.add('hidden');
        }
    </script>
</x-layouts.app>
