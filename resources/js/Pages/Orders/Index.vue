<template>
    <Head title="Pesanan Saya" />
    <GuestLayout />

    <div class="bg-primary min-h-screen py-10 px-5 md:px-20">
        <div class="max-w-6xl mx-auto">
            <h1 class="text-3xl font-bold text-white mb-8">Pesanan Saya</h1>

            <!-- Empty State -->
            <div v-if="orders.data.length === 0" class="text-center py-20">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-24 h-24 mx-auto text-gray-500 mb-4">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                </svg>
                <p class="text-gray-400 text-lg mb-6">Anda belum memiliki pesanan</p>
                <a :href="route('produk')"
                    class="inline-block bg-secondary text-primary py-3 px-6 rounded-full font-medium hover:bg-secondary/90 transition">
                    Mulai Belanja
                </a>
            </div>

            <!-- Orders List -->
            <div v-else class="space-y-6">
                <div v-for="order in orders.data" :key="order.id"
                    class="bg-gray-800 rounded-lg p-6 hover:bg-gray-750 transition">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-4">
                        <div>
                            <p class="text-gray-400 text-sm">Order #{{ order.id }}</p>
                            <p class="text-white font-semibold text-lg">{{ order.produk.title }}</p>
                        </div>
                        <div class="mt-2 md:mt-0">
                            <span :class="{
                                'bg-yellow-500/20 text-yellow-500': order.status === 'pending',
                                'bg-green-500/20 text-green-500': order.status === 'completed',
                                'bg-red-500/20 text-red-500': order.status === 'cancelled'
                            }" class="px-3 py-1 rounded-full text-sm font-medium">
                                {{ getStatusText(order.status) }}
                            </span>
                        </div>
                    </div>

                    <div class="flex flex-col md:flex-row gap-4">
                        <img :src="order.produk.image" :alt="order.produk.title"
                            class="w-24 h-24 object-cover rounded-lg flex-shrink-0">
                        
                        <div class="flex-1">
                            <div class="grid grid-cols-2 gap-4 text-sm">
                                <div>
                                    <p class="text-gray-400">Jumlah</p>
                                    <p class="text-white font-medium">{{ order.quantity }} pcs</p>
                                </div>
                                <div>
                                    <p class="text-gray-400">Total Harga</p>
                                    <p class="text-secondary font-semibold">Rp {{ formatPrice(order.total_price) }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-400">Tanggal</p>
                                    <p class="text-white">{{ formatDate(order.created_at) }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-400">Penerima</p>
                                    <p class="text-white">{{ order.customer_name }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center">
                            <a :href="route('orders.show', order.id)"
                                class="text-secondary hover:text-secondary/80 font-medium text-sm">
                                Lihat Detail →
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                <div v-if="orders.links.length > 3" class="flex justify-center gap-2 mt-8">
                    <a v-for="link in orders.links" :key="link.label"
                        :href="link.url"
                        :class="{
                            'bg-secondary text-primary': link.active,
                            'bg-gray-700 text-white hover:bg-gray-600': !link.active,
                            'opacity-50 cursor-not-allowed': !link.url
                        }"
                        class="px-4 py-2 rounded-md text-sm font-medium transition"
                        v-html="link.label">
                    </a>
                </div>
            </div>
        </div>
    </div>

    <Footer />
</template>

<script setup>
import { Head } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import Footer from '@/Components/Footer.vue';

defineProps({
    orders: Object,
});

const formatPrice = (price) => {
    return new Intl.NumberFormat('id-ID').format(price);
};

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('id-ID', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
};

const getStatusText = (status) => {
    const statusMap = {
        'pending': 'Menunggu',
        'completed': 'Selesai',
        'cancelled': 'Dibatalkan'
    };
    return statusMap[status] || status;
};
</script>
