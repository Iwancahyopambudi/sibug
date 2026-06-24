<x-app-layout>

    <div class="max-w-6xl mx-auto py-6">

        {{-- Header --}}
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Edit Project</h1>
                <p class="text-sm text-gray-500 mt-1">
                    Update informasi project yang sudah ada.
                </p>
            </div>

            <a href="{{ route('projects.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm font-medium transition">
                <i class="ti ti-arrow-left"></i> Kembali
            </a>
        </div>

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="mb-5 rounded-xl bg-red-50 border border-red-200 p-4">
                <div class="flex items-center gap-2 mb-2">
                    <i class="ti ti-alert-circle text-red-500"></i>
                    <span class="text-sm font-semibold text-red-700">
                        Terdapat kesalahan:
                    </span>
                </div>

                <ul class="list-disc ml-6 text-sm text-red-600 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('projects.update', $project->id) }}" method="POST" id="projectForm">
            @csrf
            @method('PUT')

            <div class="space-y-5">

                {{-- ── Project Info ── --}}
                <div class="bg-white shadow-sm rounded-xl p-6">

                    <h2 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-5">
                        Informasi Project
                    </h2>

                    <div class="space-y-5">

                        {{-- Nama --}}
                        <div>
                            <label class="text-sm font-medium text-gray-700">Nama Project</label>
                            <input type="text"
                                   name="project_name"
                                   value="{{ old('project_name', $project->project_name) }}"
                                   class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-red-400 focus:outline-none"
                                   required>
                        </div>

                        {{-- Deskripsi --}}
                        <div>
                            <label class="text-sm font-medium text-gray-700">Deskripsi</label>
                            <textarea name="description"
                                      rows="4"
                                      class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-red-400 focus:outline-none">{{ old('description', $project->description) }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            {{-- Status --}}
                            <div>
                                <label class="text-sm font-medium text-gray-700">Status</label>
                                <select name="status"
                                        class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm bg-white focus:ring-2 focus:ring-red-400">
                                    @foreach(['planning','in_progress','completed','cancelled'] as $status)
                                        <option value="{{ $status }}"
                                            {{ old('status', $project->status) == $status ? 'selected' : '' }}>
                                            {{ ucfirst(str_replace('_',' ', $status)) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Priority --}}
                            <div>
                                <label class="text-sm font-medium text-gray-700">Priority</label>
                                <select name="priority"
                                        class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm bg-white focus:ring-2 focus:ring-red-400">
                                    @foreach(['low','medium','high','critical'] as $priority)
                                        <option value="{{ $priority }}"
                                            {{ old('priority', $project->priority) == $priority ? 'selected' : '' }}>
                                            {{ ucfirst($priority) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            {{-- Start --}}
                            <div>
                                <label class="text-sm font-medium text-gray-700">Start Date</label>
                                <input type="date"
                                       name="start_date"
                                       value="{{ old('start_date', $project->start_date) }}"
                                       class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-red-400">
                            </div>

                            {{-- Deadline --}}
                            <div>
                                <label class="text-sm font-medium text-gray-700">Deadline</label>
                                <input type="date"
                                       name="deadline"
                                       value="{{ old('deadline', $project->deadline) }}"
                                       class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-red-400">
                            </div>

                        </div>

                    </div>
                </div>

                {{-- ── Developers ── --}}
                <div class="bg-white shadow-sm rounded-xl p-6">

                    <div class="flex items-center justify-between mb-5">
                        <h2 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">
                            Developer Team
                        </h2>

                        <button type="button"
                                onclick="addMember('dev')"
                                class="px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-lg text-xs font-semibold">
                            + Tambah Developer
                        </button>
                    </div>

                    <div id="dev-list" class="space-y-3"></div>

                </div>

                {{-- ── QA ── --}}
                <div class="bg-white shadow-sm rounded-xl p-6">

                    <div class="flex items-center justify-between mb-5">
                        <h2 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">
                            QA Team
                        </h2>

                        <button type="button"
                                onclick="addMember('qa')"
                                class="px-3 py-1.5 bg-green-50 hover:bg-green-100 text-green-700 rounded-lg text-xs font-semibold">
                            + Tambah QA
                        </button>
                    </div>

                    <div id="qa-list" class="space-y-3"></div>

                </div>

                {{-- Submit --}}
                <div class="bg-white shadow-sm rounded-xl p-5 flex justify-between items-center">

                    <p class="text-xs text-gray-400">
                        Pastikan semua data sudah benar sebelum disimpan
                    </p>

                    <div class="flex gap-3">
                        <a href="{{ route('projects.index') }}"
                           class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 rounded-lg text-sm">
                            Cancel
                        </a>

                        <button type="submit"
                                class="px-5 py-2.5 bg-red-500 hover:bg-red-600 text-white rounded-lg text-sm font-semibold">
                            Update Project
                        </button>
                    </div>

                </div>

            </div>
        </form>

    </div>

    {{-- SCRIPT: preload existing members --}}
    <script>
        const counters = { dev: 0, qa: 0 };

        const config = {
            dev: {
                listId: 'dev-list',
                field: 'developers'
            },
            qa: {
                listId: 'qa-list',
                field: 'qa_members'
            }
        };

        function addMember(type, index = null, name = '', email = '') {
            const cfg = config[type];
            const i = index ?? counters[type]++;

            const el = document.createElement('div');
            el.className = "grid grid-cols-1 md:grid-cols-2 gap-3 p-4 bg-gray-50 border rounded-lg member-row";

            el.innerHTML = `
                <input type="text"
                       name="${cfg.field}[${i}][name]"
                       value="${name}"
                       class="border rounded-lg px-3 py-2 text-sm"
                       placeholder="Name">

                <div class="flex gap-2">
                    <input type="email"
                           name="${cfg.field}[${i}][email]"
                           value="${email}"
                           class="border rounded-lg px-3 py-2 text-sm w-full"
                           placeholder="Email">

                    <button type="button"
                            onclick="this.closest('.member-row').remove()"
                            class="px-3 bg-red-50 text-red-500 rounded-lg">
                        ✕
                    </button>
                </div>
            `;

            document.getElementById(cfg.listId).appendChild(el);
        }

        // preload from backend
        document.addEventListener('DOMContentLoaded', () => {

            @foreach($project->developers ?? [] as $i => $dev)
                addMember('dev', {{ $i }}, @json($dev->name), @json($dev->email));
            @endforeach

            @foreach($project->qaMembers ?? [] as $i => $qa)
                addMember('qa', {{ $i }}, @json($qa->name), @json($qa->email));
            @endforeach

        });
    </script>

</x-app-layout>