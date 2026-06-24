<x-app-layout>
    <x-slot name="header">
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
            <div>
                <h2 style="font-size:16px;font-weight:600;color:#1E293B;margin:0;">
                    Dashboard Project Manager
                </h2>
                <p style="font-size:12px;color:#94A3B8;margin-top:4px;">
                    Selamat datang kembali,
                    {{ auth()->user()?->name ?? 'Guest' }} 👋
                </p>
            </div>

            <a href="{{ route('projects.create') }}"
                style="display:inline-flex;align-items:center;gap:6px;padding:8px 14px;background:#2563EB;color:#fff;border-radius:7px;text-decoration:none;font-size:12px;font-weight:600;">
                <i class="ti ti-plus"></i>
                Buat Project
            </a>
        </div>
    </x-slot>

    <style>

        body{
            background:#F8FAFC;
        }

        /* =========================
           STATS
        ==========================*/

        .db-stats{
            display:grid;
            grid-template-columns:repeat(6,1fr);
            gap:14px;
            margin-bottom:22px;
        }

        .db-stat{
            background:#fff;
            border:1px solid #E2E8F0;
            border-radius:10px;
            padding:16px;
        }

        .db-stat-top{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:10px;
        }

        .db-stat-label{
            font-size:11px;
            color:#94A3B8;
            text-transform:uppercase;
            font-weight:600;
            letter-spacing:.04em;
        }

        .db-stat-icon{

            width:34px;
            height:34px;

            display:flex;
            align-items:center;
            justify-content:center;

            border-radius:8px;
            font-size:16px;
        }

        .blue{
            background:#DBEAFE;
            color:#2563EB;
        }

        .green{
            background:#DCFCE7;
            color:#16A34A;
        }

        .orange{
            background:#FEF3C7;
            color:#D97706;
        }

        .red{
            background:#FEE2E2;
            color:#DC2626;
        }

        .purple{
            background:#F3E8FF;
            color:#9333EA;
        }

        .pink{
            background:#FCE7F3;
            color:#DB2777;
        }

        .db-value{
            font-size:30px;
            font-weight:700;
            color:#1E293B;
            line-height:1;
        }

        .db-change{

            margin-top:5px;
            font-size:11px;
            color:#64748B;

        }

        /* =========================
            GRID
        ==========================*/

        .grid2{

            display:grid;
            grid-template-columns:1fr 1fr;
            gap:18px;
            margin-bottom:20px;

        }

        .card{

            background:#fff;
            border:1px solid #E2E8F0;
            border-radius:10px;
            padding:18px;

        }

        .card-header{

            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:16px;

        }

        .card-title{

            font-size:13px;
            font-weight:600;
            color:#1E293B;

            display:flex;
            align-items:center;
            gap:8px;

        }

        .card-link{

            text-decoration:none;
            font-size:11px;
            color:#2563EB;

        }

        /* =========================
            PROJECT LIST
        ==========================*/

        .project{

            padding:12px 0;
            border-bottom:1px solid #F1F5F9;

        }

        .project:last-child{

            border-bottom:none;

        }

        .project-top{

            display:flex;
            justify-content:space-between;
            align-items:center;

        }

        .project-name{

            font-size:13px;
            font-weight:600;
            color:#1E293B;

        }

        .project-status{

            padding:4px 10px;
            border-radius:20px;
            font-size:10px;
            font-weight:600;

        }

        .status-progress{

            background:#FEF3C7;
            color:#92400E;

        }

        .status-finish{

            background:#DCFCE7;
            color:#166534;

        }

        .status-delay{

            background:#FEE2E2;
            color:#991B1B;

        }

        .project-info{

            font-size:11px;
            color:#94A3B8;
            margin-top:4px;

        }

        .progress{

            margin-top:10px;
            height:8px;
            background:#E2E8F0;
            border-radius:99px;
            overflow:hidden;

        }

        .progress-bar{

            height:100%;
            border-radius:99px;

        }

        .bg-blue{

            background:#2563EB;

        }

        .bg-green{

            background:#16A34A;

        }

        .bg-orange{

            background:#F59E0B;

        }

        /* =========================
            RESPONSIVE
        ==========================*/

        @media(max-width:1200px){

            .db-stats{

                grid-template-columns:repeat(3,1fr);

            }

        }

        @media(max-width:900px){

            .grid2{

                grid-template-columns:1fr;

            }

            .db-stats{

                grid-template-columns:repeat(2,1fr);

            }

        }

        @media(max-width:600px){

            .db-stats{

                grid-template-columns:1fr;

            }

        }

    </style>

    <!-- ===============================
            STATISTICS
    ================================= -->

    <div class="db-stats">

        <div class="db-stat">

            <div class="db-stat-top">

                <span class="db-stat-label">
                    Total Project
                </span>

                <div class="db-stat-icon blue">

                    <i class="ti ti-folders"></i>

                </div>

            </div>

            <div class="db-value">

                {{ $totalProjects ?? 24 }}

            </div>

            <div class="db-change">

                +3 bulan ini

            </div>

        </div>

        <div class="db-stat">

            <div class="db-stat-top">

                <span class="db-stat-label">

                    Project Selesai

                </span>

                <div class="db-stat-icon green">

                    <i class="ti ti-circle-check"></i>

                </div>

            </div>

            <div class="db-value">

                {{ $completedProjects ?? 12 }}

            </div>

            <div class="db-change">

                50% completion

            </div>

        </div>

        <div class="db-stat">

            <div class="db-stat-top">

                <span class="db-stat-label">

                    Sedang Berjalan

                </span>

                <div class="db-stat-icon orange">

                    <i class="ti ti-loader-2"></i>

                </div>

            </div>

            <div class="db-value">

                {{ $ongoingProjects ?? 8 }}

            </div>

            <div class="db-change">

                aktif sekarang

            </div>

        </div>

        <div class="db-stat">

            <div class="db-stat-top">

                <span class="db-stat-label">

                    Terlambat

                </span>

                <div class="db-stat-icon red">

                    <i class="ti ti-alert-triangle"></i>

                </div>

            </div>

            <div class="db-value">

                {{ $lateProjects ?? 4 }}

            </div>

            <div class="db-change">

                perlu perhatian

            </div>

        </div>

        <div class="db-stat">

            <div class="db-stat-top">

                <span class="db-stat-label">

                    Total Tim

                </span>

                <div class="db-stat-icon purple">

                    <i class="ti ti-users"></i>

                </div>

            </div>

            <div class="db-value">

                {{ $totalTeams ?? 18 }}

            </div>

            <div class="db-change">

                developer & tester

            </div>

        </div>

        <div class="db-stat">

            <div class="db-stat-top">

                <span class="db-stat-label">

                    Bug Aktif

                </span>

                <div class="db-stat-icon pink">

                    <i class="ti ti-bug"></i>

                </div>

            </div>

            <div class="db-value">

                {{ $activeBugs ?? 31 }}

            </div>

            <div class="db-change">

                open & progress

            </div>

        </div>

    </div>

    <!-- ===========================================
            ROW 2
    ============================================ -->

    <div class="grid2">

        <!-- PROJECT TERBARU -->

        <div class="card">

            <div class="card-header">

                <div class="card-title">

                    <i class="ti ti-folder"></i>

                    Project Terbaru

                </div>

                <a href="#" class="card-link">

                    Lihat Semua →

                </a>

            </div>

            {{-- ===========================
                    Project List
            ============================ --}}

            <div class="project">

                <div class="project-top">

                    <div class="project-name">
                        CRM Management System
                    </div>

                    <span class="project-status status-progress">
                        Berjalan
                    </span>

                </div>

                <div class="project-info">
                    Deadline 25 Juli 2025 • Progress 82%
                </div>

                <div class="progress">
                    <div class="progress-bar bg-blue" style="width:82%"></div>
                </div>

            </div>


            <div class="project">

                <div class="project-top">

                    <div class="project-name">
                        Inventory Management
                    </div>

                    <span class="project-status status-progress">
                        Berjalan
                    </span>

                </div>

                <div class="project-info">
                    Deadline 30 Juli 2025 • Progress 55%
                </div>

                <div class="progress">
                    <div class="progress-bar bg-orange" style="width:55%"></div>
                </div>

            </div>


            <div class="project">

                <div class="project-top">

                    <div class="project-name">
                        Company Website
                    </div>

                    <span class="project-status status-finish">
                        Selesai
                    </span>

                </div>

                <div class="project-info">
                    Progress 100%
                </div>

                <div class="progress">
                    <div class="progress-bar bg-green" style="width:100%"></div>
                </div>

            </div>


            <div class="project">

                <div class="project-top">

                    <div class="project-name">
                        ERP Integration
                    </div>

                    <span class="project-status status-delay">
                        Terlambat
                    </span>

                </div>

                <div class="project-info">
                    Deadline lewat 3 hari • Progress 68%
                </div>

                <div class="progress">
                    <div class="progress-bar bg-orange" style="width:68%"></div>
                </div>

            </div>

        </div>


        {{-- ==================================
                Aktivitas Tim
        =================================== --}}

        <div class="card">

            <div class="card-header">

                <div class="card-title">

                    <i class="ti ti-activity"></i>

                    Aktivitas Tim

                </div>

                <a href="#" class="card-link">

                    Semua →

                </a>

            </div>


            <div style="display:flex;flex-direction:column;gap:15px;">

                <div>

                    <div style="font-size:13px;font-weight:600;color:#1E293B;">
                        Budi menyelesaikan Task UI Dashboard
                    </div>

                    <div style="font-size:11px;color:#94A3B8;">
                        5 menit lalu
                    </div>

                </div>


                <div>

                    <div style="font-size:13px;font-weight:600;color:#1E293B;">
                        Sari membuat Project CRM
                    </div>

                    <div style="font-size:11px;color:#94A3B8;">
                        20 menit lalu
                    </div>

                </div>


                <div>

                    <div style="font-size:13px;font-weight:600;color:#1E293B;">
                        Andi menambahkan 2 Developer
                    </div>

                    <div style="font-size:11px;color:#94A3B8;">
                        1 jam lalu
                    </div>

                </div>


                <div>

                    <div style="font-size:13px;font-weight:600;color:#1E293B;">
                        QA melaporkan 3 Bug baru
                    </div>

                    <div style="font-size:11px;color:#94A3B8;">
                        2 jam lalu
                    </div>

                </div>


                <div>

                    <div style="font-size:13px;font-weight:600;color:#1E293B;">
                        Project Inventory mencapai 55%
                    </div>

                    <div style="font-size:11px;color:#94A3B8;">
                        Hari ini
                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- ============================================
            ROW 3
    ============================================= --}}

    <div class="grid2">

        {{-- Distribusi Status --}}

        <div class="card">

            <div class="card-header">

                <div class="card-title">

                    <i class="ti ti-chart-bar"></i>

                    Distribusi Status Project

                </div>

            </div>


            <div style="margin-bottom:15px;">

                <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:6px;">
                    <span>Selesai</span>
                    <strong>12</strong>
                </div>

                <div class="progress">
                    <div class="progress-bar bg-green" style="width:50%"></div>
                </div>

            </div>


            <div style="margin-bottom:15px;">

                <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:6px;">
                    <span>Berjalan</span>
                    <strong>8</strong>
                </div>

                <div class="progress">
                    <div class="progress-bar bg-blue" style="width:35%"></div>
                </div>

            </div>


            <div style="margin-bottom:15px;">

                <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:6px;">
                    <span>Planning</span>
                    <strong>3</strong>
                </div>

                <div class="progress">
                    <div class="progress-bar bg-orange" style="width:15%"></div>
                </div>

            </div>


            <div>

                <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:6px;">
                    <span>Terlambat</span>
                    <strong>1</strong>
                </div>

                <div class="progress">
                    <div class="progress-bar" style="width:8%;background:#DC2626;"></div>
                </div>

            </div>

        </div>


        {{-- Deadline --}}

        <div class="card">

            <div class="card-header">

                <div class="card-title">

                    <i class="ti ti-calendar-event"></i>

                    Deadline Terdekat

                </div>

            </div>

            <table style="width:100%;font-size:12px;">

                <thead>

                <tr>

                    <th align="left">Project</th>

                    <th align="left">Deadline</th>

                    <th align="right">Sisa</th>

                </tr>

                </thead>

                <tbody>

                <tr>

                    <td>CRM</td>

                    <td>25 Juli</td>

                    <td align="right" style="color:#DC2626;">
                        2 Hari
                    </td>

                </tr>

                <tr>

                    <td>Inventory</td>

                    <td>28 Juli</td>

                    <td align="right">
                        5 Hari
                    </td>

                </tr>

                <tr>

                    <td>ERP</td>

                    <td>30 Juli</td>

                    <td align="right">
                        7 Hari
                    </td>

                </tr>

                <tr>

                    <td>HRIS</td>

                    <td>2 Agustus</td>

                    <td align="right">
                        10 Hari
                    </td>

                </tr>

                </tbody>

            </table>

        </div>

    </div>

    {{-- ============================================
            ROW 4
    ============================================= --}}

    <div class="grid2">

        {{-- Ringkasan Tim --}}

        <div class="card">

            <div class="card-header">

                <div class="card-title">

                    <i class="ti ti-users-group"></i>

                    Ringkasan Tim

                </div>

            </div>

            <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:12px;">

                <div style="background:#EFF6FF;padding:15px;border-radius:8px;">
                    <div style="font-size:11px;color:#3B82F6;">Developer</div>
                    <div style="font-size:28px;font-weight:700;color:#1E3A8A;">8</div>
                </div>

                <div style="background:#FEF3C7;padding:15px;border-radius:8px;">
                    <div style="font-size:11px;color:#D97706;">Tester</div>
                    <div style="font-size:28px;font-weight:700;color:#92400E;">3</div>
                </div>

                <div style="background:#DCFCE7;padding:15px;border-radius:8px;">
                    <div style="font-size:11px;color:#16A34A;">Project Manager</div>
                    <div style="font-size:28px;font-weight:700;color:#166534;">2</div>
                </div>

                <div style="background:#F3E8FF;padding:15px;border-radius:8px;">
                    <div style="font-size:11px;color:#9333EA;">Admin</div>
                    <div style="font-size:28px;font-weight:700;color:#6B21A8;">1</div>
                </div>

            </div>

        </div>


        {{-- Progress Task --}}

        <div class="card">

            <div class="card-header">

                <div class="card-title">

                    <i class="ti ti-list-check"></i>

                    Progress Task

                </div>

            </div>

            <div style="margin-bottom:18px;">

                <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:6px;">
                    <span>Task Selesai</span>
                    <strong>96 / 128</strong>
                </div>

                <div class="progress">
                    <div class="progress-bar bg-green" style="width:75%"></div>
                </div>

            </div>

            <div style="margin-bottom:18px;">

                <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:6px;">
                    <span>Bug Fix</span>
                    <strong>64%</strong>
                </div>

                <div class="progress">
                    <div class="progress-bar bg-blue" style="width:64%"></div>
                </div>

            </div>

            <div>

                <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:6px;">
                    <span>Milestone</span>
                    <strong>82%</strong>
                </div>

                <div class="progress">
                    <div class="progress-bar bg-orange" style="width:82%"></div>
                </div>

            </div>

        </div>

    </div>


    {{-- ============================================
            TOP PERFORMER
    ============================================= --}}

    <div class="card" style="margin-bottom:20px;">

        <div class="card-header">

            <div class="card-title">

                <i class="ti ti-award"></i>

                Top Performer Minggu Ini

            </div>

        </div>

        <table style="width:100%;font-size:13px;border-collapse:collapse;">

            <thead>

                <tr style="border-bottom:1px solid #E2E8F0;">

                    <th align="left" style="padding:10px 0;">Nama</th>
                    <th align="left">Role</th>
                    <th align="center">Task</th>
                    <th align="center">Bug Fix</th>
                    <th align="right">Skor</th>

                </tr>

            </thead>

            <tbody>

                <tr>

                    <td style="padding:12px 0;">Budi Santoso</td>
                    <td>Developer</td>
                    <td align="center">23</td>
                    <td align="center">11</td>
                    <td align="right">
                        <strong>98</strong>
                    </td>

                </tr>

                <tr>

                    <td style="padding:12px 0;">Andi Saputra</td>
                    <td>Developer</td>
                    <td align="center">19</td>
                    <td align="center">8</td>
                    <td align="right">
                        <strong>92</strong>
                    </td>

                </tr>

                <tr>

                    <td style="padding:12px 0;">Sari Wijaya</td>
                    <td>Tester</td>
                    <td align="center">15</td>
                    <td align="center">17</td>
                    <td align="right">
                        <strong>90</strong>
                    </td>

                </tr>

            </tbody>

        </table>

    </div>


    {{-- ============================================
            QUICK SUMMARY
    ============================================= --}}

    <div class="card">

        <div class="card-header">

            <div class="card-title">

                <i class="ti ti-report"></i>

                Ringkasan Dashboard

            </div>

        </div>

        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:14px;">

            <div style="background:#F8FAFC;padding:18px;border-radius:10px;text-align:center;">

                <div style="font-size:12px;color:#64748B;">
                    Completion Rate
                </div>

                <div style="font-size:30px;font-weight:700;color:#16A34A;">
                    75%
                </div>

            </div>

            <div style="background:#F8FAFC;padding:18px;border-radius:10px;text-align:center;">

                <div style="font-size:12px;color:#64748B;">
                    Total Task
                </div>

                <div style="font-size:30px;font-weight:700;color:#2563EB;">
                    128
                </div>

            </div>

            <div style="background:#F8FAFC;padding:18px;border-radius:10px;text-align:center;">

                <div style="font-size:12px;color:#64748B;">
                    Bug Aktif
                </div>

                <div style="font-size:30px;font-weight:700;color:#DC2626;">
                    31
                </div>

            </div>

            <div style="background:#F8FAFC;padding:18px;border-radius:10px;text-align:center;">

                <div style="font-size:12px;color:#64748B;">
                    Tim Aktif
                </div>

                <div style="font-size:30px;font-weight:700;color:#9333EA;">
                    18
                </div>

            </div>

        </div>

    </div>
    {{-- ============================================
            ROW 5
    ============================================= --}}

    <div class="grid2" style="margin-top:20px;">

        {{-- Statistik Bug --}}

        <div class="card">

            <div class="card-header">

                <div class="card-title">
                    <i class="ti ti-bug"></i>
                    Statistik Bug
                </div>

            </div>

            <div style="display:flex;flex-direction:column;gap:18px;">

                <div>

                    <div style="display:flex;justify-content:space-between;">
                        <span>Critical</span>
                        <strong style="color:#DC2626;">5</strong>
                    </div>

                    <div class="progress">
                        <div class="progress-bar" style="width:15%;background:#DC2626;"></div>
                    </div>

                </div>

                <div>

                    <div style="display:flex;justify-content:space-between;">
                        <span>High</span>
                        <strong style="color:#EA580C;">8</strong>
                    </div>

                    <div class="progress">
                        <div class="progress-bar" style="width:30%;background:#F97316;"></div>
                    </div>

                </div>

                <div>

                    <div style="display:flex;justify-content:space-between;">
                        <span>Medium</span>
                        <strong style="color:#CA8A04;">12</strong>
                    </div>

                    <div class="progress">
                        <div class="progress-bar bg-orange" style="width:45%;"></div>
                    </div>

                </div>

                <div>

                    <div style="display:flex;justify-content:space-between;">
                        <span>Low</span>
                        <strong style="color:#16A34A;">6</strong>
                    </div>

                    <div class="progress">
                        <div class="progress-bar bg-green" style="width:20%;"></div>
                    </div>

                </div>

            </div>

        </div>

        {{-- Timeline Project --}}

        <div class="card">

            <div class="card-header">

                <div class="card-title">
                    <i class="ti ti-timeline"></i>
                    Timeline Project
                </div>

            </div>

            <div style="display:flex;flex-direction:column;gap:18px;">

                <div style="display:flex;gap:12px;">

                    <div style="width:12px;height:12px;border-radius:50%;background:#2563EB;margin-top:5px;"></div>

                    <div>

                        <strong>CRM Management</strong>

                        <div style="font-size:12px;color:#64748B;">
                            Kickoff Project
                        </div>

                    </div>

                </div>

                <div style="display:flex;gap:12px;">

                    <div style="width:12px;height:12px;border-radius:50%;background:#16A34A;margin-top:5px;"></div>

                    <div>

                        <strong>Inventory System</strong>

                        <div style="font-size:12px;color:#64748B;">
                            Milestone 2 selesai
                        </div>

                    </div>

                </div>

                <div style="display:flex;gap:12px;">

                    <div style="width:12px;height:12px;border-radius:50%;background:#F59E0B;margin-top:5px;"></div>

                    <div>

                        <strong>ERP Integration</strong>

                        <div style="font-size:12px;color:#64748B;">
                            Menunggu approval client
                        </div>

                    </div>

                </div>

                <div style="display:flex;gap:12px;">

                    <div style="width:12px;height:12px;border-radius:50%;background:#DC2626;margin-top:5px;"></div>

                    <div>

                        <strong>HRIS</strong>

                        <div style="font-size:12px;color:#64748B;">
                            Deadline terlewat
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- Footer Dashboard --}}

    <div style="margin-top:25px;text-align:center;color:#94A3B8;font-size:12px;">

        © {{ date('Y') }} Project Management System • Dashboard Project Manager

    </div>
</x-app-layout>
