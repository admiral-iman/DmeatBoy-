<template>
    <Head title="Detail Pesanan" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-white">
                    Detail Pesanan #{{ order.id }}
                </h2>
                <Link :href="route('dashboard.orders.index')"
                    class="text-sm text-secondary hover:text-secondary/80 font-medium">
                    ← Kembali ke Daftar Pesanan
                </Link>
            </div>
        </template>

        <div class="min-h-screen bg-primary py-12">
            <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-[#414141] shadow-lg sm:rounded-2xl">
                    <div class="p-6 text-white">
                        <!-- Order Status -->
                        <div class="mb-6 p-4 rounded-xl" :class="{
                            'bg-[#313131] border border-yellow-500/50': order.status === 'pending',
                            'bg-[#313131] border border-green-500/50': order.status === 'completed',
                            'bg-[#313131] border border-red-500/50': order.status === 'cancelled'
                        }">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium" :class="{
                                        'text-yellow-400': order.status === 'pending',
                                        'text-green-400': order.status === 'completed',
                                        'text-red-400': order.status === 'cancelled'
                                    }">
                                        Status Pesanan
                                    </p>
                                    <p class="text-2xl font-bold" :class="{
                                        'text-yellow-300': order.status === 'pending',
                                        'text-green-300': order.status === 'completed',
                                        'text-red-300': order.status === 'cancelled'
                                    }">
                                        {{ getStatusText(order.status) }}
                                    </p>
                                </div>
                                <div>
                                    <select
                                        :value="order.status"
                                        @change="updateStatus($event.target.value)"
                                        class="px-4 py-2 bg-[#515151] border border-gray-600 text-white rounded-md focus:ring-2 focus:ring-secondary">
                                        <option value="pending">Menunggu</option>
                                        <option value="completed">Selesai</option>
                                        <option value="cancelled">Dibatalkan</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Product Info -->
                        <div class="mb-6 p-4 bg-[#313131] rounded-xl border border-gray-700">
                            <h3 class="text-lg font-semibold text-secondary mb-4">Informasi Produk</h3>
                            <div class="flex gap-4">
                                <img :src="order.produk.image" :alt="order.produk.title"
                                    class="w-32 h-32 object-cover rounded-lg">
                                <div class="flex-1">
                                    <h4 class="text-xl font-semibold text-white mb-2">{{ order.produk.title }}</h4>
                                    <div class="space-y-1 text-sm">
                                        <p class="text-gray-400">Harga Satuan: <span class="font-semibold text-white">Rp {{ formatPrice(order.produk.price) }}</span></p>
                                        <p class="text-gray-400">Jumlah: <span class="font-semibold text-white">{{ order.quantity }} pcs</span></p>
                                        <p class="text-gray-400">Total Harga: <span class="font-bold text-lg text-secondary">Rp {{ formatPrice(order.total_price) }}</span></p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Customer Info -->
                        <div class="mb-6 p-4 bg-[#313131] rounded-xl border border-gray-700">
                            <h3 class="text-lg font-semibold text-secondary mb-4">Informasi Pelanggan</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm text-gray-400">Nama</p>
                                    <p class="font-semibold text-white">{{ order.customer_name }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-400">Email</p>
                                    <p class="font-semibold text-white">{{ order.customer_email }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-400">Telepon</p>
                                    <p class="font-semibold text-white">{{ order.customer_phone }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-400">Tanggal Pesanan</p>
                                    <p class="font-semibold text-white">{{ formatDate(order.created_at) }}</p>
                                </div>
                                <div class="md:col-span-2">
                                    <p class="text-sm text-gray-400">Alamat Pengiriman</p>
                                    <p class="font-semibold text-white">{{ order.customer_address }}</p>
                                </div>
                                <div v-if="order.customer_notes" class="md:col-span-2">
                                    <p class="text-sm text-gray-400">Catatan</p>
                                    <p class="font-semibold text-white">{{ order.customer_notes }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- User Account Info -->
                        <div v-if="order.user" class="p-4 bg-[#313131] rounded-xl border border-gray-700">
                            <h3 class="text-lg font-semibold text-secondary mb-4">Akun User</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm text-gray-400">Nama User</p>
                                    <p class="font-semibold text-white">{{ order.user.name }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-400">Email User</p>
                                    <p class="font-semibold text-white">{{ order.user.email }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    order: Object,
});

const formatPrice = (price) => {
    return new Intl.NumberFormat('id-ID').format(price);
};

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('id-ID', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};

const getStatusText = (status) => {
    const statusMap = {
        'pending': 'Menunggu Konfirmasi',
        'completed': 'Selesai',
        'cancelled': 'Dibatalkan'
    };
    return statusMap[status] || status;
};

const updateStatus = (newStatus) => {
    if (confirm('Update status pesanan ini?')) {
        router.patch(route('dashboard.orders.updateStatus', props.order.id), {
            status: newStatus
        }, {
            preserveScroll: true,
            preserveState: true
        });
    }
};
</script>
