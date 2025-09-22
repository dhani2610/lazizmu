<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>
        @yield('title', 'lazismu | admin')
    </title>
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/css/tailwind.css'])
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css"
        rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    @livewireStyles
    @yield('custom-css')
</head>



<body>
    </div>
    <div class="bg-white">
        <div class="w-full border-b-2 border-gray-200"></div>
    </div>
    <div>
        <div class="flex flex-col">

            @include('layout.admin.profile')

            <div class="flex overflow-x-hidde">

                @include('layout.admin.nav')

                <div class="container flex flex-col mx-auto">
                    <div class="w-full max-w-3xl px-6 mx-auto mt-6 mb-10 lg:mx-0 lg:max-w-none">

                        @yield('content-name')

                        <div class="mt-6 min-h-[400px] gap-6">

                            @include('layout.admin.pulse')


                            @yield('content')


                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- <script>
        const btn = document.querySelector(".mobile-menu-button");
        const menu = document.querySelector(".mobile-menu");
        btn.addEventListener("click", () => {
            menu.classList.toggle("hidden");
        });
    </script> --}}
        @include('layout.admin.modal')
        @livewireScripts
        @yield('custom-javascript')
        <script>
            $(document).ready(function() {
                $('#toggleSidebar').on('click', function() {
                    $('#mobileMenu').toggleClass('hidden'); // Menambah/menghapus class hidden
                });
            });
        </script>

</body>

</html>
