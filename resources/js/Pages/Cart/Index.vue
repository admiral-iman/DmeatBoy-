<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    cartItems: {
        type: Array,
        default: () => []
    },
    total: Number
});

const updateQuantity = (cartId, action) => {
    router.patch(route('cart.update', cartId), {
        action: action
    }, {
        preserveScroll: true
    });
};

const removeItem = (cartId) => {
    if (confirm('Hapus produk ini dari keranjang?')) {
        router.delete(route('cart.remove', cartId), {
            preserveScroll: true
        });
    }
};

const formatPrice = (price) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    }).format(price);
};
</script>

<template>
    <GuestLayout>
        <Head title="Keranjang Belanja" />

        <div class="w-full min-h-screen bg-primary py-12 px-5 lg:px-20">
            <div class="max-w-7xl mx-auto">
                <h1 class="text-3xl font-bold text-white mb-8">Keranjang Belanja</h1>

                <div v-if="cartItems.length === 0" class="bg-[#414141] rounded-lg p-8 text-center">
                    <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <p class="text-gray-400 text-lg mb-4">Keranjang belanja Anda kosong</p>
                    <Link :href="route('produk')" class="inline-block bg-secondary text-white px-6 py-3 rounded-lg hover:bg-opacity-80 transition">
                        Mulai Belanja
                    </Link>
                </div>

                <div v-else class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Cart Items -->
                    <div class="lg:col-span-2 space-y-4">
                        <div v-for="item in cartItems" :key="item.id" class="bg-[#414141] rounded-lg p-6 flex gap-4">
                            <!-- Product Image -->
                            <div class="w-24 h-24 flex-shrink-0">
                                <img 
                                    :src="item.produk.image || '/assets/default-product.png'" 
                                    :alt="item.produk.title"
                                    class="w-full h-full object-cover rounded-lg"
                                />
                            </div>

                            <!-- Product Details -->
                            <div class="flex-1">
                                <h3 class="text-white font-semibold text-lg mb-2">{{ item.produk.title }}</h3>
                                <p class="text-secondary font-bold text-xl mb-3">{{ formatPrice(item.produk.price) }}</p>
                                
                                <!-- Quantity Controls -->
                                <div class="flex items-center gap-3">
                                    <button 
                                        @click="updateQuantity(item.id, 'decrease')"
                                        :disabled="item.quantity <= 1"
                                        class="w-8 h-8 rounded bg-[#313131] text-white hover:bg-[#212121] disabled:opacity-50 disabled:cursor-not-allowed transition"
                                    >
                                        -
                                    </button>
                                    <span class="text-white font-semibold w-12 text-center">{{ item.quantity }}</span>
                                    <button 
                                        @click="updateQuantity(item.id, 'increase')"
                                        class="w-8 h-8 rounded bg-[#313131] text-white hover:bg-[#212121] transition"
                                    >
                                        +
                                    </button>
                                </div>

                                <!-- Subtotal -->
                                <p class="text-gray-400 mt-3">
                                    Subtotal: <span class="text-white font-semibold">{{ formatPrice(item.subtotal) }}</span>
                                </p>
                            </div>

                            <!-- Remove Button -->
                            <button 
                                @click="removeItem(item.id)"
                                class="text-red-400 hover:text-red-300 transition"
                            >
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="lg:col-span-1">
                        <div class="bg-[#414141] rounded-lg p-6 sticky top-4">
                            <h2 class="text-white font-bold text-xl mb-6">Ringkasan Pesanan</h2>
                            
                            <div class="space-y-3 mb-6">
                                <div class="flex justify-between text-gray-400">
                                    <span>Subtotal ({{ cartItems.length }} item)</span>
                                    <span>{{ formatPrice(total) }}</span>
                                </div>
                                <div class="flex justify-between text-gray-400">
                                    <span>Ongkos Kirim</span>
                                    <span class="text-green-400">GRATIS</span>
                                </div>
                                <div class="border-t border-gray-600 pt-3 flex justify-between text-white font-bold text-lg">
                                    <span>Total</span>
                                    <span class="text-secondary">{{ formatPrice(total) }}</span>
                                </div>
                            </div>

                            <Link 
                                :href="route('cart.checkout')" 
                                class="block w-full bg-secondary text-white text-center py-3 rounded-lg font-semibold hover:bg-opacity-80 transition"
                            >
                                Lanjut ke Checkout
                            </Link>

                            <Link 
                                :href="route('produk')" 
                                class="block w-full mt-3 border-2 border-secondary text-secondary text-center py-3 rounded-lg font-semibold hover:bg-secondary hover:text-white transition"
                            >
                                Lanjut Belanja
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </GuestLayout>
</template>
