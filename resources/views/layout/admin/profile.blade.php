<div class="w-full text-gray-200 bg-gray-900 border-b border-gray-800">
  <div class="container flex items-center justify-between h-16 px-4 mx-auto">
      <!-- Logo and Hamburger Section -->
      <div class="flex items-center space-x-4">
          <!-- Logo -->
          <img 
              src="https://res.cloudinary.com/speedwares/image/upload/v1659284687/windframe-logo-main_daes7r.png" 
              alt="Logo" 
              class="w-auto h-8 invert"
          />
          <!-- Hamburger Menu -->
          <button id="toggleSidebar" class="text-gray-200 hover:text-gray-400 focus:outline-none md:hidden">
            <i class="text-2xl bi bi-list"></i>
        </button>
      </div>

      <!-- User Info Section -->
      <div class="flex items-center ml-auto space-x-3 md:space-x-6">
          <div class="relative flex items-center">
              <h4 class="text-sm font-semibold">{{ session('user_role') }}</h4>
              <span class="mx-1">-</span>
              <p class="text-sm font-semibold">{{ session('user_name') }}</p>
          </div>
      </div>
  </div>
</div>
