<x-app-layout>

    <div class="max-w-5xl mx-auto py-6">

        {{-- Header --}}
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Create New Project</h1>
                <p class="text-sm text-gray-500 mt-1">Tambahkan project baru ke dalam sistem.</p>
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
                    <i class="ti ti-alert-circle text-red-500 text-lg"></i>
                    <span class="text-sm font-semibold text-red-700">Terdapat kesalahan pada form:</span>
                </div>
                <ul class="list-disc ml-6 text-red-600 text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('projects.store') }}" method="POST" id="projectForm">
            @csrf

            <div class="space-y-5">

                {{-- ── Section 1: Informasi Project ── --}}
                <div class="bg-white shadow-sm rounded-xl p-6">
                    <h2 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-5 flex items-center gap-2">
                        <i class="ti ti-folder text-red-500"></i>
                        Informasi Project
                    </h2>

                    <div class="space-y-5">

                        {{-- Nama Project --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Nama Project <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                name="project_name"
                                value="{{ old('name') }}"
                                class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 focus:border-transparent"
                                placeholder="Masukkan nama project"
                                required>
                        </div>

                        {{-- Deskripsi --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Deskripsi
                            </label>
                            <textarea
                                name="description"
                                rows="4"
                                class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 focus:border-transparent resize-none"
                                placeholder="Deskripsi singkat tentang project ini...">{{ old('description') }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            {{-- Status --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Status</label>
                                <select name="status"
                                        class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 focus:border-transparent bg-white">
                                    <option value="planning"    {{ old('status') === 'planning'    ? 'selected' : '' }}>Planning</option>
                                    <option value="in_progress" {{ old('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="completed"   {{ old('status') === 'completed'   ? 'selected' : '' }}>Completed</option>
                                    <option value="cancelled"   {{ old('status') === 'cancelled'   ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </div>

                            {{-- Priority --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Priority</label>
                                <select name="priority"
                                        class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 focus:border-transparent bg-white">
                                    <option value="low"      {{ old('priority') === 'low'      ? 'selected' : '' }}>Low</option>
                                    <option value="medium"   {{ old('priority', 'medium') === 'medium' ? 'selected' : '' }}>Medium</option>
                                    <option value="high"     {{ old('priority') === 'high'     ? 'selected' : '' }}>High</option>
                                    <option value="critical" {{ old('priority') === 'critical' ? 'selected' : '' }}>Critical</option>
                                </select>
                            </div>

                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            {{-- Start Date --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Start Date</label>
                                <input type="date" name="start_date" value="{{ old('start_date') }}"
                                       class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 focus:border-transparent">
                            </div>

                            {{-- Deadline --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Deadline</label>
                                <input type="date" name="deadline" value="{{ old('deadline') }}"
                                       class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 focus:border-transparent">
                            </div>

                        </div>

                    </div>
                </div>

                {{-- ── Section 2: Tim Developer ── --}}
                <div class="bg-white shadow-sm rounded-xl p-6">

                    <div class="flex items-center justify-between mb-5">
                        <h2 class="text-sm font-semibold text-gray-500 uppercase tracking-wider flex items-center gap-2">
                            <i class="ti ti-code text-blue-500"></i>
                            Tim Developer
                        </h2>
                        <button type="button" onclick="addMember('dev')"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-lg text-xs font-semibold transition">
                            <i class="ti ti-plus"></i> Tambah Developer
                        </button>
                    </div>

                    {{-- Dev list --}}
                    <div id="dev-list" class="space-y-3">

                        {{-- Row pertama (tidak bisa dihapus) --}}
                        <div class="dev-row grid grid-cols-1 md:grid-cols-2 gap-3 p-4 bg-gray-50 rounded-lg border border-gray-100" data-index="0">
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1.5">
                                    <i class="ti ti-user"></i> Nama Developer <span class="text-red-400">*</span>
                                </label>
                                <input type="text"
                                       name="developers[0][name]"
                                       value="{{ old('developers.0.name') }}"
                                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300"
                                       placeholder="Nama lengkap developer">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1.5">
                                    <i class="ti ti-mail"></i> Email Developer <span class="text-red-400">*</span>
                                </label>
                                <input type="email"
                                       name="developers[0][email]"
                                       value="{{ old('developers.0.email') }}"
                                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300"
                                       placeholder="email@perusahaan.com">
                            </div>
                        </div>

                    </div>

                    {{-- Old values repopulation for dev --}}
                    @if(old('developers') && count(old('developers')) > 1)
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                @foreach(old('developers') as $i => $dev)
                                    @if($i > 0)
                                        addMemberWithValues('dev', {{ $i }}, '{{ addslashes($dev['name'] ?? '') }}', '{{ addslashes($dev['email'] ?? '') }}');
                                    @endif
                                @endforeach
                            });
                        </script>
                    @endif

                    <p class="mt-3 text-xs text-gray-400 flex items-center gap-1">
                        <i class="ti ti-info-circle"></i>
                        Tambahkan semua developer yang akan terlibat dalam project ini.
                    </p>

                </div>

                {{-- ── Section 3: Tim QA ── --}}
                <div class="bg-white shadow-sm rounded-xl p-6">

                    <div class="flex items-center justify-between mb-5">
                        <h2 class="text-sm font-semibold text-gray-500 uppercase tracking-wider flex items-center gap-2">
                            <i class="ti ti-test-pipe text-green-500"></i>
                            Tim QA / Tester
                        </h2>
                        <button type="button" onclick="addMember('qa')"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-green-50 hover:bg-green-100 text-green-700 rounded-lg text-xs font-semibold transition">
                            <i class="ti ti-plus"></i> Tambah QA
                        </button>
                    </div>

                    {{-- QA list --}}
                    <div id="qa-list" class="space-y-3">

                        {{-- Row pertama (tidak bisa dihapus) --}}
                        <div class="qa-row grid grid-cols-1 md:grid-cols-2 gap-3 p-4 bg-gray-50 rounded-lg border border-gray-100" data-index="0">
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1.5">
                                    <i class="ti ti-user"></i> Nama QA <span class="text-red-400">*</span>
                                </label>
                                <input type="text"
                                       name="qa_members[0][name]"
                                       value="{{ old('qa_members.0.name') }}"
                                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-300"
                                       placeholder="Nama lengkap QA tester">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1.5">
                                    <i class="ti ti-mail"></i> Email QA <span class="text-red-400">*</span>
                                </label>
                                <input type="email"
                                       name="qa_members[0][email]"
                                       value="{{ old('qa_members.0.email') }}"
                                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-300"
                                       placeholder="email@perusahaan.com">
                            </div>
                        </div>

                    </div>

                    {{-- Old values repopulation for qa --}}
                    @if(old('qa_members') && count(old('qa_members')) > 1)
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                @foreach(old('qa_members') as $i => $qa)
                                    @if($i > 0)
                                        addMemberWithValues('qa', {{ $i }}, '{{ addslashes($qa['name'] ?? '') }}', '{{ addslashes($qa['email'] ?? '') }}');
                                    @endif
                                @endforeach
                            });
                        </script>
                    @endif

                    <p class="mt-3 text-xs text-gray-400 flex items-center gap-1">
                        <i class="ti ti-info-circle"></i>
                        Tambahkan semua QA tester yang akan menguji project ini.
                    </p>

                </div>

                {{-- ── Submit ── --}}
                <div class="bg-white shadow-sm rounded-xl p-5 flex items-center justify-between">
                    <p class="text-xs text-gray-400">
                        <i class="ti ti-asterisk text-red-400"></i>
                        Field bertanda bintang wajib diisi
                    </p>
                    <div class="flex gap-3">
                        <a href="{{ route('projects.index') }}"
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium transition">
                            <i class="ti ti-x"></i> Batal
                        </a>
                        <button type="submit"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-red-500 hover:bg-red-600 text-white text-sm font-semibold transition">
                            <i class="ti ti-device-floppy"></i> Simpan Project
                        </button>
                    </div>
                </div>

            </div>{{-- /.space-y-5 --}}

        </form>

    </div>

    <script>
        /* ── Counter per tipe member ── */
        const counters = { dev: 1, qa: 1 };

        /* ── Konfigurasi tampilan per tipe ── */
        const config = {
            dev: {
                listId:      'dev-list',
                rowClass:    'dev-row',
                fieldPrefix: 'developers',
                ringColor:   'focus:ring-blue-300',
                bgHover:     'bg-blue-50',
                labelColor:  'text-blue-600',
                iconColor:   'text-blue-400',
                label:       'Developer',
            },
            qa: {
                listId:      'qa-list',
                rowClass:    'qa-row',
                fieldPrefix: 'qa_members',
                ringColor:   'focus:ring-green-300',
                bgHover:     'bg-green-50',
                labelColor:  'text-green-600',
                iconColor:   'text-green-400',
                label:       'QA',
            },
        };

        /* ── Tambah baris baru ── */
        function addMember(type, forceIndex = null, prefillName = '', prefillEmail = '') {
            const cfg   = config[type];
            const index = forceIndex !== null ? forceIndex : counters[type]++;
            if (forceIndex === null) counters[type] = Math.max(counters[type], index + 1);

            const list = document.getElementById(cfg.listId);

            const row = document.createElement('div');
            row.className = `${cfg.rowClass} grid grid-cols-1 md:grid-cols-2 gap-3 p-4 bg-gray-50 rounded-lg border border-gray-100 member-row`;
            row.dataset.index = index;

            row.innerHTML = `
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1.5">
                        <i class="ti ti-user"></i> Nama ${cfg.label}
                    </label>
                    <input type="text"
                           name="${cfg.fieldPrefix}[${index}][name]"
                           value="${escHtml(prefillName)}"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 ${cfg.ringColor}"
                           placeholder="Nama lengkap ${cfg.label.toLowerCase()}">
                </div>
                <div class="relative">
                    <label class="block text-xs font-medium text-gray-500 mb-1.5">
                        <i class="ti ti-mail"></i> Email ${cfg.label}
                    </label>
                    <div class="flex gap-2">
                        <input type="email"
                               name="${cfg.fieldPrefix}[${index}][email]"
                               value="${escHtml(prefillEmail)}"
                               class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 ${cfg.ringColor}"
                               placeholder="email@perusahaan.com">
                        <button type="button"
                                onclick="removeMember(this)"
                                class="flex-shrink-0 w-9 h-9 flex items-center justify-center rounded-lg bg-red-50 hover:bg-red-100 text-red-500 transition"
                                title="Hapus baris ini">
                            <i class="ti ti-trash text-sm"></i>
                        </button>
                    </div>
                </div>
            `;

            list.appendChild(row);

            /* Animasi masuk */
            row.style.opacity = '0';
            row.style.transform = 'translateY(-6px)';
            requestAnimationFrame(() => {
                row.style.transition = 'opacity 0.2s, transform 0.2s';
                row.style.opacity = '1';
                row.style.transform = 'translateY(0)';
            });
        }

        /* Alias untuk repopulate setelah validation error */
        function addMemberWithValues(type, index, name, email) {
            addMember(type, index, name, email);
        }

        /* ── Hapus baris ── */
        function removeMember(btn) {
            const row = btn.closest('.member-row');
            row.style.transition = 'opacity 0.18s, transform 0.18s';
            row.style.opacity = '0';
            row.style.transform = 'translateY(-4px)';
            setTimeout(() => row.remove(), 180);
        }

        /* ── Escape HTML untuk nilai dari PHP ── */
        function escHtml(str) {
            return str.replace(/&/g,'&amp;').replace(/"/g,'&quot;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
        }

        /* ── Submit validation: pastikan baris tidak kosong semua ── */
        document.getElementById('projectForm').addEventListener('submit', function(e) {
            const devInputs = document.querySelectorAll('[name^="developers"][name$="[name]"]');
            const qaInputs  = document.querySelectorAll('[name^="qa_members"][name$="[name]"]');

            const devFilled = [...devInputs].some(i => i.value.trim() !== '');
            const qaFilled  = [...qaInputs].some(i => i.value.trim() !== '');

            if (!devFilled) {
                e.preventDefault();
                alert('Harap isi minimal satu nama Developer.');
                return;
            }
            if (!qaFilled) {
                e.preventDefault();
                alert('Harap isi minimal satu nama QA Tester.');
            }
        });
    </script>

</x-app-layout>