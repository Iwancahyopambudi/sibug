<x-app-layout>
    <x-slot name="header">
        <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px;">
            <div>
                <h2 style="font-size:16px; font-weight:600; color:#1E293B; margin:0;">Dashboard DEV</h2>
                <p style="font-size:12px; color:#94A3B8; margin:4px 0 0;">Selamat datang kembali, {{ auth()->user()?->name ?? 'Guest' }} 👋</p>
            </div>
            <a href="#" style="display:inline-flex; align-items:center; gap:6px; padding:8px 14px; background:#EF4444; color:#fff; border-radius:7px; font-size:12px; font-weight:600; text-decoration:none; transition:opacity 0.15s;" onmouseover="this.style.opacity='.85'" onmouseout="this.style.opacity='1'">
                <i class="ti ti-plus" style="font-size:14px;"></i>
                Laporkan Bug
            </a>
        </div>
    </x-slot>

    <style>
        /* ── Stat Cards ── */
        .db-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 20px;
        }
        .db-stat {
            background: #fff;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            padding: 16px 18px;
        }
        .db-stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }
        .db-stat-label {
            font-size: 11px;
            font-weight: 600;
            color: #94A3B8;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .db-stat-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }
        .ic-red    { background: #FEE2E2; color: #EF4444; }
        .ic-orange { background: #FEF3C7; color: #F59E0B; }
        .ic-green  { background: #D1FAE5; color: #10B981; }
        .ic-blue   { background: #DBEAFE; color: #3B82F6; }
        .db-stat-val {
            font-size: 26px;
            font-weight: 700;
            color: #1E293B;
            line-height: 1;
        }
        .db-stat-change {
            font-size: 11px;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 3px;
        }
        .change-up   { color: #10B981; }
        .change-down { color: #EF4444; }

        /* ── Two Column Grid ── */
        .db-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            margin-bottom: 20px;
        }

        /* ── Cards ── */
        .db-card {
            background: #fff;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            padding: 18px;
        }
        .db-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }
        .db-card-title {
            font-size: 13px;
            font-weight: 600;
            color: #1E293B;
            display: flex;
            align-items: center;
            gap: 7px;
        }
        .db-card-title i { font-size: 15px; }
        .db-card-link {
            font-size: 11px;
            color: #3B82F6;
            text-decoration: none;
            font-weight: 500;
        }
        .db-card-link:hover { text-decoration: underline; }

        /* ── Bug List ── */
        .bug-row {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 0;
            border-bottom: 1px solid #F1F5F9;
        }
        .bug-row:last-child { border-bottom: none; }
        .priority-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            flex-shrink: 0;
        }
        .p-critical { background: #EF4444; }
        .p-high     { background: #F97316; }
        .p-medium   { background: #F59E0B; }
        .p-low      { background: #10B981; }
        .bug-info { flex: 1; min-width: 0; }
        .bug-name {
            font-size: 12px;
            font-weight: 500;
            color: #1E293B;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .bug-meta {
            font-size: 10px;
            color: #94A3B8;
            margin-top: 2px;
        }
        .bug-status {
            font-size: 10px;
            font-weight: 600;
            padding: 3px 9px;
            border-radius: 20px;
            white-space: nowrap;
        }
        .s-open     { background: #FEE2E2; color: #B91C1C; }
        .s-progress { background: #FEF3C7; color: #92400E; }
        .s-resolved { background: #D1FAE5; color: #065F46; }

        /* ── Activity Feed ── */
        .activity-item {
            display: flex;
            gap: 12px;
            padding: 9px 0;
            border-bottom: 1px solid #F1F5F9;
        }
        .activity-item:last-child { border-bottom: none; }
        .activity-dot {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            flex-shrink: 0;
            margin-top: 1px;
        }
        .activity-text {
            flex: 1;
        }
        .activity-desc {
            font-size: 12px;
            color: #334155;
            line-height: 1.5;
        }
        .activity-desc strong { color: #1E293B; font-weight: 600; }
        .activity-time {
            font-size: 10px;
            color: #94A3B8;
            margin-top: 2px;
        }

        /* ── Priority Bar Chart ── */
        .priority-bar-row {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }
        .priority-bar-row:last-child { margin-bottom: 0; }
        .priority-bar-label {
            font-size: 11px;
            font-weight: 500;
            color: #64748B;
            width: 60px;
            flex-shrink: 0;
        }
        .priority-bar-track {
            flex: 1;
            height: 6px;
            background: #F1F5F9;
            border-radius: 99px;
            overflow: hidden;
        }
        .priority-bar-fill {
            height: 100%;
            border-radius: 99px;
        }
        .priority-bar-count {
            font-size: 11px;
            font-weight: 600;
            color: #1E293B;
            width: 28px;
            text-align: right;
            flex-shrink: 0;
        }

        /* ── Responsive ── */
        @media (max-width: 900px) {
            .db-stats { grid-template-columns: repeat(2, 1fr); }
            .db-grid-2 { grid-template-columns: 1fr; }
        }
        @media (max-width: 520px) {
            .db-stats { grid-template-columns: 1fr; }
        }
    </style>

    {{-- ── Stat Cards ── --}}
    <div class="db-stats">
        <div class="db-stat">
            <div class="db-stat-top">
                <span class="db-stat-label">Total Bug</span>
                <div class="db-stat-icon ic-red"><i class="ti ti-bug"></i></div>
            </div>
            <div class="db-stat-val">142</div>
            <div class="db-stat-change change-down">
                <i class="ti ti-arrow-up-right" style="font-size:11px;"></i> +12 minggu ini
            </div>
        </div>

        <div class="db-stat">
            <div class="db-stat-top">
                <span class="db-stat-label">Bug Terbuka</span>
                <div class="db-stat-icon ic-orange"><i class="ti ti-alert-triangle"></i></div>
            </div>
            <div class="db-stat-val">58</div>
            <div class="db-stat-change change-down">
                <i class="ti ti-arrow-up-right" style="font-size:11px;"></i> +5 hari ini
            </div>
        </div>

        <div class="db-stat">
            <div class="db-stat-top">
                <span class="db-stat-label">Terselesaikan</span>
                <div class="db-stat-icon ic-green"><i class="ti ti-circle-check"></i></div>
            </div>
            <div class="db-stat-val">79</div>
            <div class="db-stat-change change-up">
                <i class="ti ti-arrow-up-right" style="font-size:11px;"></i> +8 minggu ini
            </div>
        </div>

        <div class="db-stat">
            <div class="db-stat-top">
                <span class="db-stat-label">Critical</span>
                <div class="db-stat-icon ic-blue"><i class="ti ti-flame"></i></div>
            </div>
            <div class="db-stat-val">7</div>
            <div class="db-stat-change change-up">
                <i class="ti ti-arrow-down-right" style="font-size:11px;"></i> -2 kemarin
            </div>
        </div>
    </div>

    {{-- ── Row 2: Bug Terbaru + Aktivitas ── --}}
    <div class="db-grid-2">

        {{-- Bug Terbaru --}}
        <div class="db-card">
            <div class="db-card-header">
                <div class="db-card-title">
                    <i class="ti ti-clock-hour-4" style="color:#EF4444;"></i>
                    Bug Terbaru
                </div>
                <a href="#" class="db-card-link">Lihat semua →</a>
            </div>

            <div class="bug-row">
                <div class="priority-dot p-critical"></div>
                <div class="bug-info">
                    <div class="bug-name">Login gagal di browser Safari</div>
                    <div class="bug-meta">#BUG-0091 &middot; Auth Module</div>
                </div>
                <span class="bug-status s-open">Terbuka</span>
            </div>
            <div class="bug-row">
                <div class="priority-dot p-high"></div>
                <div class="bug-info">
                    <div class="bug-name">Upload file melebihi 5MB error</div>
                    <div class="bug-meta">#BUG-0090 &middot; Storage</div>
                </div>
                <span class="bug-status s-progress">Proses</span>
            </div>
            <div class="bug-row">
                <div class="priority-dot p-medium"></div>
                <div class="bug-info">
                    <div class="bug-name">Notifikasi email tidak terkirim</div>
                    <div class="bug-meta">#BUG-0089 &middot; Email Service</div>
                </div>
                <span class="bug-status s-progress">Proses</span>
            </div>
            <div class="bug-row">
                <div class="priority-dot p-low"></div>
                <div class="bug-info">
                    <div class="bug-name">Pagination tidak sinkron</div>
                    <div class="bug-meta">#BUG-0088 &middot; UI Component</div>
                </div>
                <span class="bug-status s-resolved">Selesai</span>
            </div>
            <div class="bug-row">
                <div class="priority-dot p-critical"></div>
                <div class="bug-info">
                    <div class="bug-name">API timeout saat beban tinggi</div>
                    <div class="bug-meta">#BUG-0087 &middot; Backend API</div>
                </div>
                <span class="bug-status s-open">Terbuka</span>
            </div>
        </div>

        {{-- Aktivitas Terbaru --}}
        <div class="db-card">
            <div class="db-card-header">
                <div class="db-card-title">
                    <i class="ti ti-activity" style="color:#3B82F6;"></i>
                    Aktivitas Terbaru
                </div>
                <a href="#" class="db-card-link">Semua log →</a>
            </div>

            <div class="activity-item">
                <div class="activity-dot ic-green"><i class="ti ti-circle-check"></i></div>
                <div class="activity-text">
                    <div class="activity-desc"><strong>Andi R.</strong> menyelesaikan bug <strong>#BUG-0088</strong></div>
                    <div class="activity-time">2 menit lalu</div>
                </div>
            </div>
            <div class="activity-item">
                <div class="activity-dot ic-red"><i class="ti ti-bug"></i></div>
                <div class="activity-text">
                    <div class="activity-desc"><strong>Sari W.</strong> melaporkan bug baru <strong>#BUG-0091</strong></div>
                    <div class="activity-time">18 menit lalu</div>
                </div>
            </div>
            <div class="activity-item">
                <div class="activity-dot ic-orange"><i class="ti ti-user-check"></i></div>
                <div class="activity-text">
                    <div class="activity-desc"><strong>#BUG-0090</strong> ditugaskan ke <strong>Budi S.</strong></div>
                    <div class="activity-time">45 menit lalu</div>
                </div>
            </div>
            <div class="activity-item">
                <div class="activity-dot ic-blue"><i class="ti ti-message"></i></div>
                <div class="activity-text">
                    <div class="activity-desc"><strong>Dewi P.</strong> menambahkan komentar di <strong>#BUG-0087</strong></div>
                    <div class="activity-time">1 jam lalu</div>
                </div>
            </div>
            <div class="activity-item">
                <div class="activity-dot ic-green"><i class="ti ti-circle-check"></i></div>
                <div class="activity-text">
                    <div class="activity-desc"><strong>Riko F.</strong> menyelesaikan bug <strong>#BUG-0085</strong></div>
                    <div class="activity-time">2 jam lalu</div>
                </div>
            </div>
        </div>

    </div>

    {{-- ── Row 3: Distribusi Prioritas + Ringkasan Status ── --}}
    <div class="db-grid-2">

        {{-- Distribusi Prioritas --}}
        <div class="db-card">
            <div class="db-card-header">
                <div class="db-card-title">
                    <i class="ti ti-chart-bar" style="color:#8B5CF6;"></i>
                    Distribusi Prioritas
                </div>
            </div>

            <div class="priority-bar-row">
                <span class="priority-bar-label">Critical</span>
                <div class="priority-bar-track">
                    <div class="priority-bar-fill" style="width:5%; background:#EF4444;"></div>
                </div>
                <span class="priority-bar-count">7</span>
            </div>
            <div class="priority-bar-row">
                <span class="priority-bar-label">High</span>
                <div class="priority-bar-track">
                    <div class="priority-bar-fill" style="width:15%; background:#F97316;"></div>
                </div>
                <span class="priority-bar-count">22</span>
            </div>
            <div class="priority-bar-row">
                <span class="priority-bar-label">Medium</span>
                <div class="priority-bar-track">
                    <div class="priority-bar-fill" style="width:24%; background:#F59E0B;"></div>
                </div>
                <span class="priority-bar-count">34</span>
            </div>
            <div class="priority-bar-row">
                <span class="priority-bar-label">Low</span>
                <div class="priority-bar-track">
                    <div class="priority-bar-fill" style="width:56%; background:#10B981;"></div>
                </div>
                <span class="priority-bar-count">79</span>
            </div>
        </div>

        {{-- Ringkasan Status --}}
        <div class="db-card">
            <div class="db-card-header">
                <div class="db-card-title">
                    <i class="ti ti-layout-list" style="color:#10B981;"></i>
                    Ringkasan Status
                </div>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                <div style="background:#FEF2F2; border-radius:8px; padding:14px 16px;">
                    <div style="font-size:10px; font-weight:600; color:#EF4444; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:6px;">Terbuka</div>
                    <div style="font-size:22px; font-weight:700; color:#B91C1C;">58</div>
                    <div style="font-size:10px; color:#F87171; margin-top:3px;">40.8% dari total</div>
                </div>
                <div style="background:#FFF7ED; border-radius:8px; padding:14px 16px;">
                    <div style="font-size:10px; font-weight:600; color:#F97316; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:6px;">Dalam Proses</div>
                    <div style="font-size:22px; font-weight:700; color:#C2410C;">5</div>
                    <div style="font-size:10px; color:#FB923C; margin-top:3px;">3.5% dari total</div>
                </div>
                <div style="background:#F0FDF4; border-radius:8px; padding:14px 16px;">
                    <div style="font-size:10px; font-weight:600; color:#10B981; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:6px;">Selesai</div>
                    <div style="font-size:22px; font-weight:700; color:#065F46;">79</div>
                    <div style="font-size:10px; color:#34D399; margin-top:3px;">55.6% dari total</div>
                </div>
                <div style="background:#EFF6FF; border-radius:8px; padding:14px 16px;">
                    <div style="font-size:10px; font-weight:600; color:#3B82F6; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:6px;">Ditolak</div>
                    <div style="font-size:22px; font-weight:700; color:#1D4ED8;">0</div>
                    <div style="font-size:10px; color:#60A5FA; margin-top:3px;">0% dari total</div>
                </div>
            </div>
        </div>

    </div>

</x-app-layout>