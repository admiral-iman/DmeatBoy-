<script setup>
import { Link, usePage, router } from '@inertiajs/vue3'
import { ref, computed, onMounted, onBeforeUnmount } from 'vue'

// Burger menu open/close state
const isMenuOpen = ref(false)
const isProfileDropdownOpen = ref(false)
const isMobileProfileDropdownOpen = ref(false)
const profileDropdownRef = ref(null)

const toggleMenu = () => {
  isMenuOpen.value = !isMenuOpen.value
  // Close mobile profile dropdown when main menu is closed
  if (!isMenuOpen.value) {
    isMobileProfileDropdownOpen.value = false
  }
}

const toggleProfileDropdown = () => {
  isProfileDropdownOpen.value = !isProfileDropdownOpen.value
}

const toggleMobileProfileDropdown = () => {
  isMobileProfileDropdownOpen.value = !isMobileProfileDropdownOpen.value
}

const closeProfileDropdown = () => {
  isProfileDropdownOpen.value = false
}

const closeMobileProfileDropdown = () => {
  isMobileProfileDropdownOpen.value = false
}

const logout = () => {
  router.post(route('logout'))
}

const currentRoute = computed(() => usePage().url)

const isActiveMenu = computed(() => (path) => {
    const currentUrl = usePage().url;

    if (path === 'home') {
        return currentUrl === '/' ? "text-secondary" : "text-white hover:text-secondary";
    }

    return currentUrl.includes(path)
        ? "text-secondary"
        : "text-white hover:text-secondary";
});
</script>

<template>
    <header class="bg-primary font-body w-full top-0 h-full">
        <!-- Desktop View -->
        <div class="container mx-auto hidden lg:flex flex-wrap py-5 flex-col md:flex-row items-center">
            <a class="flex title-font font-medium items-center mb-4 md:mb-0 w-44 h-16 overflow-hidden">
                <img src="/assets/logo.png" alt="">
            </a>
            <nav class="md:ml-auto md:mr-auto space-x-8 flex flex-wrap items-center justify-center text-base font-medium">
                <Link :href="route('home')" :class="isActiveMenu('home')">
                    Beranda
                </Link>
                <Link :href="route('layanan')" :class="isActiveMenu('layanan')">
                    Layanan
                </Link>
                <Link :href="route('produk')" :class="isActiveMenu('produk')">
                    Produk
                </Link>
                <Link :href="route('artikel')" :class="isActiveMenu('artikel')">
                    Artikel
                </Link>
                <Link :href="route('tentang')" :class="isActiveMenu('tentang')">
                    Tentang Kami
                </Link>
            </nav>

            <div class="flex items-center gap-4">
                <!-- Cart Icon (show only if authenticated) -->
                <Link v-if="$page.props.auth?.user" :href="route('cart.index')" class="relative text-white hover:text-secondary transition">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                    </svg>
                    <span v-if="($page.props.cartCount || 0) > 0" class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                        {{ $page.props.cartCount }}
                    </span>
                </Link>

                <!-- Profile Dropdown -->
                <div v-if="$page.props.auth?.user" class="relative">
                    <button 
                        @click="toggleProfileDropdown"
                        type="button"
                        class="inline-flex items-center gap-2 text-white text-sm font-medium bg-secondary py-2 px-5 border-secondary rounded-xl border-2 hover:border-secondary hover:bg-primary ease-in-out transition duration-300"
                    >
                        Profile
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    <!-- Dropdown Menu -->
                    <div 
                        v-show="isProfileDropdownOpen"
                        class="absolute right-0 mt-2 w-48 bg-[#414141] rounded-lg shadow-2xl py-2 border border-gray-700"
                        style="z-index: 9999; position: absolute;"
                    >
                        <Link 
                            :href="route('orders.index')" 
                            class="block px-4 py-2 text-white hover:bg-[#313131] transition"
                            @click="closeProfileDropdown"
                        >
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                </svg>
                                Pesanan Saya
                            </div>
                        </Link>
                        <Link 
                            :href="route('profile.edit')" 
                            class="block px-4 py-2 text-white hover:bg-[#313131] transition"
                            @click="closeProfileDropdown"
                        >
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                Edit Profile
                            </div>
                        </Link>
                        <div class="border-t border-gray-600 my-2"></div>
                        <button 
                            @click="logout"
                            type="button"
                            class="block w-full text-left px-4 py-2 text-red-400 hover:bg-[#313131] transition"
                        >
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                </svg>
                                Logout
                            </div>
                        </button>
                    </div>
                </div>

                <Link v-else :href="route('login')" class="inline-flex text-white text-sm font-medium bg-secondary py-2 px-5 border-secondary rounded-xl border-2 hover:border-secondary hover:bg-primary ease-in-out transition duration-300">
                    Login
                </Link>
            </div>
        </div>

        <!-- Mobile View -->
        <div class="lg:hidden w-full">
            <div class="flex justify-between w-full py-4">
                <a class="flex title-font font-medium items-center text-gray-900 h-10">
                    <img class="w-24" src="/assets/logo.png" alt="Rakryan VET Logo">
                </a>

                <button @click="toggleMenu" class="flex items-center text-gray-900 focus:outline-none">
                    <svg v-if="!isMenuOpen" class="w-8 h-8 text-white" fill="none" stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"></path>
                    </svg>
                    <svg v-else class="w-8 h-8 text-white" data-slot="icon" fill="none" stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Mobile Menu Links -->
            <nav v-show="isMenuOpen" class="flex flex-col items-center space-y-4 pb-5 text-base font-medium">
                <Link class="w-full text-center py-2" :class="isActiveMenu('home')" :href="route('home')">Beranda</Link>
                <Link class="w-full text-center py-2" :class="isActiveMenu('layanan')" :href="route('layanan')">Layanan</Link>
                <Link class="w-full text-center py-2" :class="isActiveMenu('produk')" :href="route('produk')">Produk</Link>
                <Link class="w-full text-center py-2" :class="isActiveMenu('artikel')" :href="route('artikel')">Artikel</Link>
                <Link class="w-full text-center py-2" :class="isActiveMenu('tentang')" :href="route('tentang')">Tentang Kami</Link>
                
                <!-- Cart & Orders for authenticated users -->
                <Link v-if="$page.props.auth?.user" :href="route('cart.index')" class="w-full text-center py-2 text-white hover:text-secondary flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                    </svg>
                    Keranjang
                    <span v-if="($page.props.cartCount || 0) > 0" class="bg-red-500 text-white text-xs rounded-full px-2 py-0.5">
                        {{ $page.props.cartCount }}
                    </span>
                </Link>

                <!-- Mobile Profile Dropdown -->
                <div v-if="$page.props.auth?.user" class="w-full relative">
                    <button 
                        @click="toggleMobileProfileDropdown"
                        type="button"
                        class="w-full items-center text-center inline-flex text-white text-sm font-medium bg-secondary border-0 py-2 px-5 focus:outline-none rounded-xl mt-2 justify-center gap-2"
                    >
                        <p class="text-center text-base">Profile</p>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    <!-- Mobile Dropdown Menu -->
                    <div 
                        v-show="isMobileProfileDropdownOpen"
                        class="w-full mt-2 bg-[#414141] rounded-lg shadow-2xl py-2 border border-gray-700"
                    >
                        <Link 
                            :href="route('orders.index')" 
                            class="block px-4 py-3 text-white hover:bg-[#313131] transition"
                            @click="closeMobileProfileDropdown"
                        >
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                </svg>
                                Pesanan Saya
                            </div>
                        </Link>
                        <Link 
                            :href="route('profile.edit')" 
                            class="block px-4 py-3 text-white hover:bg-[#313131] transition"
                            @click="closeMobileProfileDropdown"
                        >
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                Edit Profile
                            </div>
                        </Link>
                        <div class="border-t border-gray-600 my-2"></div>
                        <button 
                            @click="logout"
                            type="button"
                            class="block w-full text-left px-4 py-3 text-red-400 hover:bg-[#313131] transition"
                        >
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                </svg>
                                Logout
                            </div>
                        </button>
                    </div>
                </div>

                <Link v-else :href="route('login')" class="w-full items-center text-center inline-flex text-white text-sm font-medium bg-secondary border-0 py-2 px-5 focus:outline-none  rounded-xl mt-2">
                    <p class="text-center w-full text-base">
                        Login
                    </p>
                </Link>
            </nav>
        </div>
    </header>
</template>

<style scoped>
nav[v-show="isMenuOpen"] {
    display: none;
}
</style>
