@extends('layouts.app-team')

@section('title', 'QA Dashboard')

@section('content')

<div class="container mx-auto px-6 py-6">

    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">
            QA Dashboard
        </h1>
        <p class="text-gray-500 mt-2">
            Monitoring project, bug report, dan hasil perbaikan developer.
        </p>
    </div>

    <!-- Statistik -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">

        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-sm text-gray-500">Total Project</p>
            <h2 class="text-3xl font-bold mt-2">
                {{ $totalProjects }}
            </h2>
        </div>

        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-sm text-gray-500">Project Progress</p>
            <h2 class="text-3xl font-bold text-blue-600 mt-2">
                {{ $progressProjects }}
            </h2>
        </div>

        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-sm text-gray-500">Project Selesai</p>
            <h2 class="text-3xl font-bold text-green-600 mt-2">
                {{ $completedProjects }}
            </h2>
        </div>

        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-sm text-gray-500">Total Bug</p>
            <h2 class="text-3xl font-bold text-red-600 mt-2">
                {{ $totalBugs }}
            </h2>
        </div>

    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">

        <div class="bg-orange-50 rounded-xl p-5 border border-orange-100">
            <p class="text-sm text-orange-600">
                Bug Diproses Developer
            </p>

            <h2 class="text-3xl font-bold mt-2">
                {{ $devProgress }}
            </h2>
        </div>

        <div class="bg-blue-50 rounded-xl p-5 border border-blue-100">
            <p class="text-sm text-blue-600">
                Bug Selesai Developer
            </p>

            <h2 class="text-3xl font-bold mt-2">
                {{ $devFinished }}
            </h2>
        </div>

        <div class="bg-green-50 rounded-xl p-5 border border-green-100">
            <p class="text-sm text-green-600">
                Bug Terverifikasi QA
            </p>

            <h2 class="text-3xl font-bold mt-2">
                {{ $verifiedBug }}
            </h2>
        </div>

    </div>

    <!-- Riwayat Bug -->

    <div class="bg-white rounded-xl shadow mb-8">

        <div class="px-6 py-4 border-b">
            <h2 class="font-semibold text-lg">
                Riwayat Bug
            </h2>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-gray-50">

                    <tr>

                        <th class="text-left px-6 py-3">
                            Judul
                        </th>

                        <th class="text-left px-6 py-3">
                            Project
                        </th>

                        <th class="text-left px-6 py-3">
                            Status
                        </th>

                        <th class="text-left px-6 py-3">
                            Prioritas
                        </th>

                        <th class="text-left px-6 py-3">
                            Tanggal
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($bugHistory as $bug)

                    <tr class="border-t">

                        <td class="px-6 py-4">
                            {{ $bug->title }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $bug->project->name ?? '-' }}
                        </td>

                        <td class="px-6 py-4">
                            {{ ucfirst($bug->status) }}
                        </td>

                        <td class="px-6 py-4">
                            {{ ucfirst($bug->priority) }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $bug->created_at->format('d M Y') }}
                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="5" class="text-center py-6 text-gray-400">
                            Belum ada data bug.
                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <!-- Hasil Perbaikan Developer -->

    <div class="bg-white rounded-xl shadow">

        <div class="px-6 py-4 border-b">
            <h2 class="font-semibold text-lg">
                Hasil Perbaikan Developer Terakhir
            </h2>
        </div>

        <div class="divide-y">

            @forelse($latestFixes as $bug)

                <div class="p-5">

                    <h3 class="font-semibold">
                        {{ $bug->title }}
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        {{ $bug->project->name ?? '-' }}
                    </p>

                    <div class="mt-2 text-sm">

                        Status :
                        <span class="font-semibold text-blue-600">
                            {{ ucfirst($bug->status) }}
                        </span>

                    </div>

                    <div class="text-xs text-gray-400 mt-2">
                        {{ $bug->updated_at->diffForHumans() }}
                    </div>

                </div>

            @empty

                <div class="p-6 text-center text-gray-400">

                    Belum ada perbaikan terbaru.

                </div>

            @endforelse

        </div>

    </div>

</div>

@endsection