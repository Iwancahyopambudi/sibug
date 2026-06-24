<x-app-layout>

    <div class="max-w-6xl mx-auto py-6">

        {{-- Header --}}
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">
                    Project Detail
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    Informasi lengkap project.
                </p>
            </div>

            <div class="flex gap-2">
                <a href="{{ route('projects.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm font-medium transition">
                    <i class="ti ti-arrow-left"></i> Kembali
                </a>

                <a href="{{ route('projects.edit', $project->id) }}"
                   class="inline-flex items-center gap-2 px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg text-sm font-medium transition">
                    <i class="ti ti-edit"></i> Edit
                </a>
            </div>
        </div>

        {{-- Project Info --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            {{-- Main Info --}}
            <div class="md:col-span-2 space-y-6">

                <div class="bg-white shadow-sm rounded-xl p-6">

                    <h2 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">
                        Informasi Project
                    </h2>

                    <div class="space-y-4">

                        <div>
                            <p class="text-xs text-gray-400">Project Name</p>
                            <p class="text-lg font-semibold text-gray-800">
                                {{ $project->project_name }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-400">Description</p>
                            <p class="text-sm text-gray-700 leading-relaxed">
                                {{ $project->description ?? '-' }}
                            </p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                            {{-- Status --}}
                            <div>
                                <p class="text-xs text-gray-400">Status</p>
                                @php
                                    $statusColors = [
                                        'planning'    => 'bg-yellow-100 text-yellow-700',
                                        'in_progress' => 'bg-blue-100 text-blue-700',
                                        'completed'   => 'bg-green-100 text-green-700',
                                        'cancelled'   => 'bg-red-100 text-red-700',
                                    ];
                                @endphp

                                <span class="inline-block mt-1 px-3 py-1 rounded-full text-xs font-semibold
                                    {{ $statusColors[$project->status] ?? 'bg-gray-100 text-gray-600' }}">
                                    {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                                </span>
                            </div>

                            {{-- Priority --}}
                            <div>
                                <p class="text-xs text-gray-400">Priority</p>

                                @php
                                    $priorityColors = [
                                        'low'      => 'text-gray-500',
                                        'medium'   => 'text-blue-500',
                                        'high'     => 'text-orange-500',
                                        'critical' => 'text-red-600 font-semibold',
                                    ];
                                @endphp

                                <p class="mt-1 {{ $priorityColors[$project->priority] ?? 'text-gray-500' }}">
                                    {{ ucfirst($project->priority) }}
                                </p>
                            </div>

                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                            <div>
                                <p class="text-xs text-gray-400">Start Date</p>
                                <p class="text-sm text-gray-700">
                                    {{ $project->start_date ?? '-' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-400">Deadline</p>
                                <p class="text-sm text-gray-700">
                                    {{ $project->deadline ?? '-' }}
                                </p>
                            </div>

                        </div>

                    </div>
                </div>

                {{-- Developers --}}
                <div class="bg-white shadow-sm rounded-xl p-6">

                    <h2 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">
                        Developer Team
                    </h2>

                    <div class="space-y-3">

                        @forelse($project->developers ?? [] as $dev)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-gray-100">
                                <div>
                                    <p class="text-sm font-medium text-gray-800">
                                        {{ $dev->name ?? '-' }}
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        {{ $dev->email ?? '-' }}
                                    </p>
                                </div>

                                <i class="ti ti-code text-blue-400"></i>
                            </div>
                        @empty
                            <p class="text-sm text-gray-400">Tidak ada developer</p>
                        @endforelse

                    </div>
                </div>

                {{-- QA --}}
                <div class="bg-white shadow-sm rounded-xl p-6">

                    <h2 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">
                        QA / Tester Team
                    </h2>

                    <div class="space-y-3">

                        @forelse($project->qaMembers ?? [] as $qa)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-gray-100">
                                <div>
                                    <p class="text-sm font-medium text-gray-800">
                                        {{ $qa->name ?? '-' }}
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        {{ $qa->email ?? '-' }}
                                    </p>
                                </div>

                                <i class="ti ti-test-pipe text-green-500"></i>
                            </div>
                        @empty
                            <p class="text-sm text-gray-400">Tidak ada QA tester</p>
                        @endforelse

                    </div>
                </div>

            </div>

            {{-- Sidebar --}}
            <div class="space-y-6">

                {{-- Project Code --}}
                <div class="bg-white shadow-sm rounded-xl p-5">
                    <p class="text-xs text-gray-400">Project Code</p>
                    <p class="text-lg font-bold text-gray-800">
                        {{ $project->project_code }}
                    </p>
                </div>

                {{-- Quick Info --}}
                <div class="bg-white shadow-sm rounded-xl p-5 space-y-3">

                    <h3 class="text-xs font-semibold text-gray-500 uppercase">
                        Quick Info
                    </h3>

                    <div class="text-sm text-gray-700 space-y-2">

                        <div class="flex justify-between">
                            <span class="text-gray-500">Created</span>
                            <span>{{ $project->created_at->format('d M Y') }}</span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-gray-500">Updated</span>
                            <span>{{ $project->updated_at->format('d M Y') }}</span>
                        </div>

                    </div>
                </div>

            </div>

        </div>

    </div>

</x-app-layout>