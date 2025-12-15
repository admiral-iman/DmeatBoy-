<template>
    <Head title="Checkout" />
    <GuestLayout />

    <div class="bg-primary min-h-screen py-10 px-5 md:px-20">
        <div class="max-w-6xl mx-auto">
            <h1 class="text-3xl font-bold text-white mb-8">Checkout</h1>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Order Summary -->
                <div class="bg-gray-800 rounded-lg p-6">
                    <h2 class="text-xl font-semibold text-white mb-4">Ringkasan Pesanan</h2>
                    
                    <div class="space-y-4 mb-6">
                        <div v-for="item in cartItems" :key="item.id" class="flex items-center gap-4">
                            <img :src="item.produk.image" :alt="item.produk.title"
                                class="w-16 h-16 object-cover rounded">
                            <div class="flex-1">
                                <p class="text-white font-medium">{{ item.produk.title }}</p>
                                <p class="text-gray-400 text-sm">{{ item.quantity }} x Rp {{ formatPrice(item.produk.price) }}</p>
                            </div>
                            <p class="text-secondary font-semibold">
                                Rp {{ formatPrice(item.produk.price * item.quantity) }}
                            </p>
                        </div>
                    </div>

                    <div class="border-t border-gray-700 pt-4">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-gray-400">Subtotal</span>
                            <span class="text-white">Rp {{ formatPrice(total) }}</span>
                        </div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-gray-400">Ongkir</span>
                            <span class="text-green-400">Gratis</span>
                        </div>
                        <div class="flex justify-between items-center text-xl font-bold mt-4">
                            <span class="text-white">Total</span>
                            <span class="text-secondary">Rp {{ formatPrice(total) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Customer Form -->
                <div class="bg-gray-800 rounded-lg p-6">
                    <h2 class="text-xl font-semibold text-white mb-4">Informasi Pengiriman</h2>
                    
                    <form @submit.prevent="submitOrder" class="space-y-4">
                        <div>
                            <label for="customer_name" class="block text-white font-medium mb-2">Nama Lengkap</label>
                            <input type="text" id="customer_name" v-model="form.customer_name" required
                                class="w-full py-2 px-4 bg-gray-700 text-white border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-secondary">
                            <p v-if="errors.customer_name" class="text-red-500 text-sm mt-1">{{ errors.customer_name }}</p>
                        </div>

                        <div>
                            <label for="customer_email" class="block text-white font-medium mb-2">Email</label>
                            <input type="email" id="customer_email" v-model="form.customer_email" required
                                class="w-full py-2 px-4 bg-gray-700 text-white border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-secondary">
                            <p v-if="errors.customer_email" class="text-red-500 text-sm mt-1">{{ errors.customer_email }}</p>
                        </div>

                        <div>
                            <label for="customer_phone" class="block text-white font-medium mb-2">Nomor Telepon</label>
                            <input type="tel" id="customer_phone" v-model="form.customer_phone" required
                                class="w-full py-2 px-4 bg-gray-700 text-white border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-secondary">
                            <p v-if="errors.customer_phone" class="text-red-500 text-sm mt-1">{{ errors.customer_phone }}</p>
                        </div>

                        <div>
                            <label for="customer_address" class="block text-white font-medium mb-2">Alamat Lengkap</label>
                            <textarea id="customer_address" v-model="form.customer_address" required rows="4"
                                class="w-full py-2 px-4 bg-gray-700 text-white border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-secondary"></textarea>
                            <p v-if="errors.customer_address" class="text-red-500 text-sm mt-1">{{ errors.customer_address }}</p>
                        </div>

                        <div>
                            <label for="customer_notes" class="block text-white font-medium mb-2">Catatan (Opsional)</label>
                            <textarea id="customer_notes" v-model="form.customer_notes" rows="3"
                                class="w-full py-2 px-4 bg-gray-700 text-white border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-secondary"></textarea>
                        </div>

                        <button type="submit" :disabled="processing"
                            class="w-full bg-secondary text-primary py-3 px-6 rounded-full font-medium text-lg hover:bg-secondary/90 transition disabled:opacity-50 disabled:cursor-not-allowed">
                            {{ processing ? 'Memproses...' : 'Buat Pesanan' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <Footer />
</template>

<script setup>
import { ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import Footer from '@/Components/Footer.vue';

const props = defineProps({
    cartItems: Array,
    total: Number,
    errors: Object,
});

const form = useForm({
    customer_name: '',
    customer_email: '',
    customer_phone: '',
    customer_address: '',
    customer_notes: '',
});

const processing = ref(false);

const formatPrice = (price) => {
    return new Intl.NumberFormat('id-ID').format(price);
};

const submitOrder = () => {
    processing.value = true;
    
    form.post(route('orders.store'), {
        onSuccess: () => {
            processing.value = false;
        },
        onError: () => {
            processing.value = false;
        }
    });
};
</script>
