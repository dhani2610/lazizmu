<div class="hidden text-gray-200 bg-gray-900 border-r border-gray-800 md:w-64 md:flex-col lg:flex" id="mobileMenu">
    <div class="flex flex-col h-full pt-5 overflow-y-auto">
        <div class="flex flex-col h-full">
            @if (auth()->user()->role == 'admin')
                <div class="px-4 space-y-4">
                    <nav class="space-y-1 bg-top bg-cover">
                        <a href="{{ url('admin/dashboard') }}"
                            class="items-center rounded-lg px-4 py-2.5 text-sm font-medium text-gray-200 group
                flex cursor-pointer transition-all duration-200 hover:bg-gray-800">
                            <span class="flex items-center justify-center">
                                <span class="flex items-center justify-center">
                                    <span class="flex items-center justify-center flex-shrink-0 w-5 h-5 mr-4">
                                        <span class="flex items-center justify-center w-full h-full">
                                            <i class="bi bi-house-door"></i>
                                        </span>
                                    </span>
                                </span>
                            </span>
                            <span>Dashboard</span>
                        </a>

                    </nav>
                    <div>
                        <p class="px-4 text-xs font-semibold tracking-widest text-gray-400 uppercase">Master</p>
                        <nav class="mt-4 space-y-1 bg-top bg-cover">
                            <a href="{{ url('admin/banks') }}"
                                class="items-center rounded-lg px-4 py-2.5 text-sm font-medium text-gray-200 group
                flex cursor-pointer transition-all duration-200 hover:bg-gray-800">
                                <span class="flex items-center justify-center">
                                    <span class="flex items-center justify-center">
                                        <span class="flex items-center justify-center flex-shrink-0 w-5 h-5 mr-4">
                                            <span class="flex items-center justify-center w-full h-full">
                                                <i class="bi bi-cash-stack"></i>
                                            </span>
                                        </span>
                                    </span>
                                </span>
                                <span>Banks</span>
                            </a>
                            <a href="{{ url('admin/users') }}"
                                class="items-center rounded-lg px-4 py-2.5 text-sm font-medium text-gray-200 group
                flex cursor-pointer transition-all duration-200 hover:bg-gray-800">
                                <span class="flex items-center justify-center">
                                    <span class="flex items-center justify-center">
                                        <span class="flex items-center justify-center flex-shrink-0 w-5 h-5 mr-4">
                                            <span class="flex items-center justify-center w-full h-full">
                                                <i class="bi bi-people-fill"></i>
                                            </span>
                                        </span>
                                    </span>
                                </span>
                                <span>User</span>
                            </a>
                            <a href="{{ url('admin/affiliator') }}"
                                class="items-center rounded-lg px-4 py-2.5 text-sm font-medium text-gray-200 group
                flex cursor-pointer transition-all duration-200 hover:bg-gray-800">
                                <span class="flex items-center justify-center">
                                    <span class="flex items-center justify-center">
                                        <span class="flex items-center justify-center flex-shrink-0 w-5 h-5 mr-4">
                                            <span class="flex items-center justify-center w-full h-full">
                                                <i class="bi bi-people-fill"></i>
                                            </span>
                                        </span>
                                    </span>
                                </span>
                                <span>Affiliator</span>
                            </a>
                            <a href="{{ url('admin/kategori-donasi') }}"
                                class="items-center rounded-lg px-4 py-2.5 text-sm font-medium text-gray-200 group
                  flex cursor-pointer transition-all duration-200 hover:bg-gray-800">
                                <span class="flex items-center justify-center">
                                    <span class="flex items-center justify-center">
                                        <span class="flex items-center justify-center flex-shrink-0 w-5 h-5 mr-4">
                                            <span class="flex items-center justify-center w-full h-full">
                                                <i class="bi bi-bar-chart-steps"></i>
                                            </span>
                                        </span>
                                    </span>
                                </span>
                                <span>Kategori Donasi</span>
                            </a>

                            <a href="{{ url('admin/kategori-berita') }}"
                                class="items-center rounded-lg px-4 py-2.5 text-sm font-medium text-gray-200 group
              flex cursor-pointer transition-all duration-200 hover:bg-gray-800">
                                <span class="flex items-center justify-center">
                                    <span class="flex items-center justify-center">
                                        <span class="flex items-center justify-center flex-shrink-0 w-5 h-5 mr-4">
                                            <span class="flex items-center justify-center w-full h-full">
                                                <i class="bi bi-journal-text"></i>
                                            </span>
                                        </span>
                                    </span>
                                </span>
                                <span>Kategori Berita</span>
                            </a>
                        </nav>
                    </div>
                    <div>


                        @if (auth()->user()->role == 'admin')
                            <p class="px-4 text-xs font-semibold tracking-widest text-gray-400 uppercase">Laporan</p>

                            <a href="{{ url('admin/penerimaan') }}"
                                class="items-center rounded-lg px-4 py-2.5 text-sm font-medium text-gray-200 group
                  flex cursor-pointer transition-all duration-200 hover:bg-gray-800">
                                <span class="flex items-center justify-center">
                                    <span class="flex items-center justify-center">
                                        <span class="flex items-center justify-center flex-shrink-0 w-5 h-5 mr-4">
                                            <span class="flex items-center justify-center w-full h-full">
                                                <i class="bi bi-send-check"></i>
                                            </span>
                                        </span>
                                    </span>
                                </span>
                                <span>Penerimaan Dana</span>
                            </a>
                            <a href="{{ url('admin/pengeluaran') }}"
                                class="items-center rounded-lg px-4 py-2.5 text-sm font-medium text-gray-200 group
                  flex cursor-pointer transition-all duration-200 hover:bg-gray-800">
                                <span class="flex items-center justify-center">
                                    <span class="flex items-center justify-center">
                                        <span class="flex items-center justify-center flex-shrink-0 w-5 h-5 mr-4">
                                            <span class="flex items-center justify-center w-full h-full">
                                                <i class="bi bi-send-check"></i>
                                            </span>
                                        </span>
                                    </span>
                                </span>
                                <span>Pengeluaran Dana</span>
                            </a>
                        @endif
                    </div>
                    <div>
                        <p class="px-4 text-xs font-semibold tracking-widest text-gray-400 uppercase">Content</p>
                        <nav class="mt-4 space-y-1 bg-top bg-cover">

                            <a href="{{ url('admin/donasi') }}"
                                class="items-center rounded-lg px-4 py-2.5 text-sm font-medium text-gray-200 group
                  flex cursor-pointer transition-all duration-200 hover:bg-gray-800">
                                <span class="flex items-center justify-center">
                                    <span class="flex items-center justify-center">
                                        <span class="flex items-center justify-center flex-shrink-0 w-5 h-5 mr-4">
                                            <span class="flex items-center justify-center w-full h-full">
                                                <i class="bi bi-activity"></i>
                                            </span>
                                        </span>
                                    </span>
                                </span>
                                <span>Donasi</span>
                            </a>
                            <a href="{{ url('admin/berita') }}"
                                class="items-center rounded-lg px-4 py-2.5 text-sm font-medium text-gray-200 group
                  flex cursor-pointer transition-all duration-200 hover:bg-gray-800">
                                <span class="flex items-center justify-center">
                                    <span class="flex items-center justify-center">
                                        <span class="flex items-center justify-center flex-shrink-0 w-5 h-5 mr-4">
                                            <span class="flex items-center justify-center w-full h-full">
                                                <i class="bi bi-journal-text"></i>
                                            </span>
                                        </span>
                                    </span>
                                </span>
                                <span>Berita</span>
                            </a>
                            <a href="{{ url('admin/transaksi') }}"
                                class="items-center rounded-lg px-4 py-2.5 text-sm font-medium text-gray-200 group
                  flex cursor-pointer transition-all duration-200 hover:bg-gray-800">
                                <span class="flex items-center justify-center">
                                    <span class="flex items-center justify-center">
                                        <span class="flex items-center justify-center flex-shrink-0 w-5 h-5 mr-4">
                                            <span class="flex items-center justify-center w-full h-full">
                                                <i class="bi bi-send-check"></i>
                                            </span>
                                        </span>
                                    </span>
                                </span>
                                <span>Transaksi</span>
                            </a>
                            <a href="{{ url('admin/pencairan-komisi') }}"
                                class="items-center rounded-lg px-4 py-2.5 text-sm font-medium text-gray-200 group
                  flex cursor-pointer transition-all duration-200 hover:bg-gray-800">
                                <span class="flex items-center justify-center">
                                    <span class="flex items-center justify-center">
                                        <span class="flex items-center justify-center flex-shrink-0 w-5 h-5 mr-4">
                                            <span class="flex items-center justify-center w-full h-full">
                                                <i class="bi bi-send-check"></i>
                                            </span>
                                        </span>
                                    </span>
                                </span>
                                <span>Pencairan Komisi</span>
                            </a>
                            <a href="{{ url('admin/donatur') }}"
                                class="items-center rounded-lg px-4 py-2.5 text-sm font-medium text-gray-200 group
                  flex cursor-pointer transition-all duration-200 hover:bg-gray-800">
                                <span class="flex items-center justify-center">
                                    <span class="flex items-center justify-center">
                                        <span class="flex items-center justify-center flex-shrink-0 w-5 h-5 mr-4">
                                            <span class="flex items-center justify-center w-full h-full">
                                                <i class="bi bi-person-vcard"></i>
                                            </span>
                                        </span>
                                    </span>
                                </span>
                                <span>Donatur</span>
                            </a>
                            <a href="{{ url('admin/visi-misi') }}"
                                class="items-center rounded-lg px-4 py-2.5 text-sm font-medium text-gray-200 group
                  flex cursor-pointer transition-all duration-200 hover:bg-gray-800">
                                <span class="flex items-center justify-center">
                                    <span class="flex items-center justify-center">
                                        <span class="flex items-center justify-center flex-shrink-0 w-5 h-5 mr-4">
                                            <span class="flex items-center justify-center w-full h-full">
                                                <i class="bi bi-bookmark-check"></i>
                                            </span>
                                        </span>
                                    </span>
                                </span>
                                <span>Visi Misi</span>
                            </a>
                            <a href="{{ url('admin/struktur-organisasi') }}"
                                class="items-center rounded-lg px-4 py-2.5 text-sm font-medium text-gray-200 group
                  flex cursor-pointer transition-all duration-200 hover:bg-gray-800">
                                <span class="flex items-center justify-center">
                                    <span class="flex items-center justify-center">
                                        <span class="flex items-center justify-center flex-shrink-0 w-5 h-5 mr-4">
                                            <span class="flex items-center justify-center w-full h-full">
                                                <i class="bi bi-house-up"></i>
                                            </span>
                                        </span>
                                    </span>
                                </span>
                                <span>Struktur Organisasi</span>
                            </a>
                            <a href="{{ url('admin/profil-lembaga') }}"
                                class="items-center rounded-lg px-4 py-2.5 text-sm font-medium text-gray-200 group
                  flex cursor-pointer transition-all duration-200 hover:bg-gray-800">
                                <span class="flex items-center justify-center">
                                    <span class="flex items-center justify-center">
                                        <span class="flex items-center justify-center flex-shrink-0 w-5 h-5 mr-4">
                                            <span class="flex items-center justify-center w-full h-full">
                                                <i class="bi bi-person-badge"></i>
                                            </span>
                                        </span>
                                    </span>
                                </span>
                                <span>Profil Lembaga</span>
                            </a>
                            <a href="{{ url('admin/latar-belakang') }}"
                                class="items-center rounded-lg px-4 py-2.5 text-sm font-medium text-gray-200 group
            flex cursor-pointer transition-all duration-200 hover:bg-gray-800">
                                <span class="flex items-center justify-center">
                                    <span class="flex items-center justify-center">
                                        <span class="flex items-center justify-center flex-shrink-0 w-5 h-5 mr-4">
                                            <span class="flex items-center justify-center w-full h-full">
                                                <i class="bi bi-cash-stack"></i>
                                            </span>
                                        </span>
                                    </span>
                                </span>
                                <span>latar Belakang</span>
                            </a>
                            <a href="{{ url('admin/sosial-akun') }}"
                                class="items-center rounded-lg px-4 py-2.5 text-sm font-medium text-gray-200 group
                  flex cursor-pointer transition-all duration-200 hover:bg-gray-800">
                                <span class="flex items-center justify-center">
                                    <span class="flex items-center justify-center">
                                        <span class="flex items-center justify-center flex-shrink-0 w-5 h-5 mr-4">
                                            <span class="flex items-center justify-center w-full h-full">
                                                <i class="bi bi-collection"></i>
                                            </span>
                                        </span>
                                    </span>
                                </span>
                                <span>Akun Sosmed</span>
                            </a>
                        </nav>
                    </div>


                </div>
            @elseif (auth()->user()->role == 'donatur')
                <div class="px-4 space-y-4">
                    <nav class="space-y-1 bg-top bg-cover">
                        <a href="{{ url('donatur/dashboard') }}"
                            class="items-center rounded-lg px-4 py-2.5 text-sm font-medium text-gray-200 group
            flex cursor-pointer transition-all duration-200 hover:bg-gray-800">
                            <span class="flex items-center justify-center">
                                <span class="flex items-center justify-center">
                                    <span class="flex items-center justify-center flex-shrink-0 w-5 h-5 mr-4">
                                        <span class="flex items-center justify-center w-full h-full">
                                            <i class="bi bi-house-door"></i>
                                        </span>
                                    </span>
                                </span>
                            </span>
                            <span>Dashboard</span>
                        </a>

                    </nav>
                    <div>
                        <p class="px-4 text-xs font-semibold tracking-widest text-gray-400 uppercase">Master</p>
                        <nav class="mt-4 space-y-1 bg-top bg-cover">
                            <a href="{{ url('donatur/user') }}"
                                class="items-center rounded-lg px-4 py-2.5 text-sm font-medium text-gray-200 group
            flex cursor-pointer transition-all duration-200 hover:bg-gray-800">
                                <span class="flex items-center justify-center">
                                    <span class="flex items-center justify-center">
                                        <span class="flex items-center justify-center flex-shrink-0 w-5 h-5 mr-4">
                                            <span class="flex items-center justify-center w-full h-full">
                                                <i class="bi bi-cash-stack"></i>
                                            </span>
                                        </span>
                                    </span>
                                </span>
                                <span>User</span>
                            </a>
                            <a href="{{ url('donatur/history') }}"
                                class="items-center rounded-lg px-4 py-2.5 text-sm font-medium text-gray-200 group
            flex cursor-pointer transition-all duration-200 hover:bg-gray-800">
                                <span class="flex items-center justify-center">
                                    <span class="flex items-center justify-center">
                                        <span class="flex items-center justify-center flex-shrink-0 w-5 h-5 mr-4">
                                            <span class="flex items-center justify-center w-full h-full">
                                                <i class="bi bi-cash-stack"></i>
                                            </span>
                                        </span>
                                    </span>
                                </span>
                                <span>History</span>
                            </a>

                        </nav>
                    </div>
                </div>
            @elseif (auth()->user()->role == 'affiliator')
                <nav class="space-y-1 bg-top bg-cover">
                    <a href="{{ url('donatur/dashboard') }}"
                        class="items-center rounded-lg px-4 py-2.5 text-sm font-medium text-gray-200 group
            flex cursor-pointer transition-all duration-200 hover:bg-gray-800">
                        <span class="flex items-center justify-center">
                            <span class="flex items-center justify-center">
                                <span class="flex items-center justify-center flex-shrink-0 w-5 h-5 mr-4">
                                    <span class="flex items-center justify-center w-full h-full">
                                        <i class="bi bi-house-door"></i>
                                    </span>
                                </span>
                            </span>
                        </span>
                        <span>Dashboard</span>
                    </a>

                </nav>
                <a href="{{ url('admin/berita') }}"
                    class="items-center rounded-lg px-4 py-2.5 text-sm font-medium text-gray-200 group
                  flex cursor-pointer transition-all duration-200 hover:bg-gray-800">
                    <span class="flex items-center justify-center">
                        <span class="flex items-center justify-center">
                            <span class="flex items-center justify-center flex-shrink-0 w-5 h-5 mr-4">
                                <span class="flex items-center justify-center w-full h-full">
                                    <i class="bi bi-journal-text"></i>
                                </span>
                            </span>
                        </span>
                    </span>
                    <span>Berita</span>
                </a>
                <a href="{{ url('admin/pencairan-komisi') }}"
                    class="items-center rounded-lg px-4 py-2.5 text-sm font-medium text-gray-200 group
                  flex cursor-pointer transition-all duration-200 hover:bg-gray-800">
                    <span class="flex items-center justify-center">
                        <span class="flex items-center justify-center">
                            <span class="flex items-center justify-center flex-shrink-0 w-5 h-5 mr-4">
                                <span class="flex items-center justify-center w-full h-full">
                                    <i class="bi bi-send-check"></i>
                                </span>
                            </span>
                        </span>
                    </span>
                    <span>Pencairan Komisi</span>
                </a>
            @endif


            <div class="px-4 space-y-4">

                @if (auth()->user()->role == 'admin' ||
                        auth()->user()->role == 'operator ambulance' ||
                        auth()->user()->role == 'masyarakat')
                    <p class="px-4 text-xs font-semibold tracking-widest text-gray-400 uppercase">Layanan</p>

                    <a href="{{ url('admin/ambulance') }}"
                        class="items-center rounded-lg px-4 py-2.5 text-sm font-medium text-gray-200 group
                  flex cursor-pointer transition-all duration-200 hover:bg-gray-800">
                        <span class="flex items-center justify-center">
                            <span class="flex items-center justify-center">
                                <span class="flex items-center justify-center flex-shrink-0 w-5 h-5 mr-4">
                                    <span class="flex items-center justify-center w-full h-full">
                                        <i class="bi bi-send-check"></i>
                                    </span>
                                </span>
                            </span>
                        </span>
                        <span>Ambulance</span>
                    </a>
                @endif
            </div>

            <div class="pb-4 mt-auto">
                <nav class="bg-top bg-cover">

                    <a href="{{ url('admin/logout') }}"
                        class="mx-4 mt-1 items-center rounded-lg px-4 py-2.5 text-sm font-medium text-gray-200
                group flex cursor-pointer transition-all duration-200 hover:bg-gray-800">
                        <span class="flex items-center justify-center">
                            <span class="flex items-center justify-center">
                                <span class="flex items-center justify-center mr-4">
                                    <span class="flex items-center justify-center w-full h-full">
                                        <i class="bi bi-box-arrow-left"></i>
                                    </span>
                                </span>
                            </span>
                        </span>
                        <span>Logout</span>
                    </a>
                </nav>
            </div>
        </div>
    </div>
</div>
