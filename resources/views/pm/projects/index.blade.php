<x-app-layout>

    <div class="max-w-7xl mx-auto py-6">

        {{-- HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">

            <div>
                <h1 class="text-3xl font-bold text-gray-800 tracking-tight">
                    Projects Dashboard
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    Manage all projects in one place with real-time overview.
                </p>
            </div>

            <a href="{{ route('projects.create') }}"
               class="inline-flex items-center gap-2 px-5 py-3 bg-gradient-to-r from-red-500 to-pink-500 hover:from-red-600 hover:to-pink-600 text-white rounded-xl text-sm font-semibold shadow-md hover:shadow-lg transition">
                <i class="ti ti-plus text-lg"></i>
                New Project
            </a>

        </div>

        {{-- FLASH --}}
        @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm">
                <i class="ti ti-check-circle mr-1"></i>
                {{ session('success') }}
            </div>
        @endif

        {{-- GRID --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            @forelse ($projects as $project)

                @php
                    $status = [
                        'planning'    => 'bg-yellow-100 text-yellow-700 ring-yellow-200',
                        'in_progress' => 'bg-blue-100 text-blue-700 ring-blue-200',
                        'completed'   => 'bg-green-100 text-green-700 ring-green-200',
                        'cancelled'   => 'bg-red-100 text-red-700 ring-red-200',
                    ];

                    $priority = [
                        'low'      => 'text-gray-500',
                        'medium'   => 'text-blue-500',
                        'high'     => 'text-orange-500',
                        'critical' => 'text-red-600 font-bold',
                    ];
                @endphp

                {{-- CARD --}}
                <div class="group bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden">

                    {{-- TOP GRADIENT BAR --}}
                    <div class="h-1 bg-gradient-to-r from-red-400 via-pink-400 to-purple-400"></div>

                    <div class="p-5">

                        {{-- HEADER CARD --}}
                        <div class="flex items-start justify-between mb-3">

                            <div>
                                <p class="text-xs text-gray-400 font-medium">
                                    {{ $project->project_code }}
                                </p>

                                <h2 class="text-lg font-bold text-gray-800 group-hover:text-red-500 transition">
                                    {{ $project->project_name }}
                                </h2>
                            </div>

                            <span class="text-xs px-3 py-1 rounded-full font-semibold ring-1
                                {{ $status[$project->status] ?? 'bg-gray-100 text-gray-600' }}">
                                {{ ucfirst(str_replace('_',' ', $project->status)) }}
                            </span>

                        </div>

                        {{-- DESCRIPTION --}}
                        <p class="text-sm text-gray-500 line-clamp-2 mb-4">
                            {{ $project->description ?? 'No description available.' }}
                        </p>

                        {{-- INFO --}}
                        <div class="space-y-2 text-sm mb-4">

                            <div class="flex justify-between">
                                <span class="text-gray-400">Priority</span>
                                <span class="{{ $priority[$project->priority] ?? 'text-gray-500' }}">
                                    {{ ucfirst($project->priority) }}
                                </span>
                            </div>

                            <div class="flex justify-between">
                                <span class="text-gray-400">Start</span>
                                <span class="text-gray-700">{{ $project->start_date ?? '-' }}</span>
                            </div>

                            <div class="flex justify-between">
                                <span class="text-gray-400">Deadline</span>
                                <span class="text-gray-700">{{ $project->deadline ?? '-' }}</span>
                            </div>

                        </div>

                        {{-- TEAM AVATARS (fake UI placeholder) --}}
                        <div class="flex items-center justify-between mb-4">

                            <div class="flex -space-x-2">
                                <div class="w-8 h-8 rounded-full bg-red-200 flex items-center justify-center text-xs font-bold text-red-700">D</div>
                                <div class="w-8 h-8 rounded-full bg-blue-200 flex items-center justify-center text-xs font-bold text-blue-700">Q</div>
                                <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center text-xs font-bold text-gray-700">+</div>
                            </div>

                            <span class="text-xs text-gray-400">
                                Team members
                            </span>

                        </div>

                        {{-- ACTIONS --}}
                        <div class="flex items-center justify-between">

                            <a href="{{ route('projects.show', $project->id) }}"
                               class="text-xs font-semibold text-gray-600 hover:text-red-500 transition">
                                View Details →
                            </a>

                            <div class="flex gap-2">

                                <a href="{{ route('projects.edit', $project->id) }}"
                                   class="px-3 py-1.5 text-xs rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-600 font-medium">
                                    Edit
                                </a>

                                <form action="{{ route('projects.destroy', $project->id) }}" method="POST"
                                      onsubmit="return confirm('Delete this project?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="px-3 py-1.5 text-xs rounded-lg bg-red-50 hover:bg-red-100 text-red-600 font-medium">
                                        Delete
                                    </button>
                                </form>

                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-span-full text-center py-16">
                    <i class="ti ti-folder-off text-5xl text-gray-300"></i>
                    <p class="text-gray-400 mt-2">No projects found</p>
                </div>

            @endforelse

        </div>

        {{-- PAGINATION --}}
        @if(method_exists($projects, 'links'))
            <div class="mt-8">
                {{ $projects->links() }}
            </div>
        @endif

    </div>

</x-app-layout>