<form class="grid grid-cols-1 gap-6 sm:grid-cols-2">
    <div class="relative">
        <label for="name" class="block mb-1 text-sm font-medium text-gray-700">Name</label>
        <input type="text" id="name" placeholder="Enter your name"
            class="w-full p-3 transition border rounded-full shadow-sm group focus:ring focus:ring-indigo-300 focus:outline-none focus:border-indigo-500">
        <span class="absolute text-gray-400 top-3 right-4"><i class="fas fa-user"></i></span>
        <p class="hidden m-2 text-red-500">* Inputan tidak sesuai</p>
    </div>
    <div class="flex justify-end sm:col-span-2">
        <button type="button"
            class="relative w-1/5 p-3 overflow-hidden font-semibold text-white bg-red-500 rounded-full group">
            <span
                class="absolute inset-0 w-0 transition-all duration-300 ease-out bg-gradient-to-l from-red-400 via-red-600 to-red-900 group-hover:w-full"></span>
            <span class="relative flex items-center justify-center gap-2">
                Cancel
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m7-7l-7 7 7 7" />
                </svg>
            </span>
        </button>
        <button type="submit"
            class="relative w-1/5 p-3 overflow-hidden font-semibold text-white bg-indigo-500 rounded-full group">
            <span
                class="absolute inset-0 w-0 transition-all duration-300 ease-out bg-gradient-to-r from-indigo-400 via-indigo-600 to-indigo-900 group-hover:w-full"></span>
            <span class="relative flex items-center justify-center gap-2">
                Submit
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M12 5l7 7-7 7" />
                </svg>
            </span>
        </button>


    </div>
</form>