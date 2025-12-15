<template>
    <Head title="Kelola Pesanan" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-white">
                Kelola Pesanan
            </h2>
        </template>

        <div class="min-h-screen bg-primary py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-[#414141] shadow-lg sm:rounded-2xl">
                    <div class="p-6 text-white">
                        <!-- Stats Summary -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                            <div class="bg-[#313131] border border-yellow-500/30 rounded-xl p-4 hover:border-yellow-500/50 transition">
                                <p class="text-sm text-yellow-400 font-medium">Menunggu</p>
                                <p class="text-2xl font-bold text-yellow-300">
                                    {{ orders.data.filter(o => o.status === 'pending').length }}
                                </p>
                            </div>
                            <div class="bg-[#313131] border border-green-500/30 rounded-xl p-4 hover:border-green-500/50 transition">
                                <p class="text-sm text-green-400 font-medium">Selesai</p>
                                <p class="text-2xl font-bold text-green-300">
                                    {{ orders.data.filter(o => o.status === 'completed').length }}
                                </p>
                            </div>
                            <div class="bg-[#313131] border border-red-500/30 rounded-xl p-4 hover:border-red-500/50 transition">
                                <p class="text-sm text-red-400 font-medium">Dibatalkan</p>
                                <p class="text-2xl font-bold text-red-300">
                                    {{ orders.data.filter(o => o.status === 'cancelled').length }}
                                </p>
                            </div>
                        </div>

                        <!-- Orders Table -->
                        <div class="bg-[#1a1b1e] rounded-lg overflow-hidden border border-secondary shadow-lg">
                            <div class="overflow-x-auto">
                                <table class="w-full border-collapse min-w-[1000px]">
                                    <thead>
                                        <tr>
                                            <th class="px-6 py-3 bg-gray-800 text-secondary text-left font-semibold border-x border-gray-700 w-16">
                                                NO
                                            </th>
                                            <th class="px-6 py-3 bg-gray-800 text-secondary text-left font-semibold border-x border-gray-700">
                                                CUSTOMER
                                            </th>
                                            <th class="px-6 py-3 bg-gray-800 text-secondary text-left font-semibold border-x border-gray-700">
                                                PRODUK
                                            </th>
                                            <th class="px-6 py-3 bg-gray-800 text-secondary text-left font-semibold border-x border-gray-700">
                                                JUMLAH
                                            </th>
                                            <th class="px-6 py-3 bg-gray-800 text-secondary text-left font-semibold border-x border-gray-700">
                                                TOTAL
                                            </th>
                                            <th class="px-6 py-3 bg-gray-800 text-secondary text-left font-semibold border-x border-gray-700">
                                                STATUS
                                            </th>
                                            <th class="px-6 py-3 bg-gray-800 text-secondary text-left font-semibold border-x border-gray-700">
                                                TANGGAL
                                            </th>
                                            <th class="px-6 py-3 bg-gray-800 text-secondary text-center font-semibold border-x border-secondary w-32">
                                                AKSI
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(order, index) in orders.data" :key="order.id" 
                                            class="border-b border-gray-700 hover:bg-[#2c2e33] transition-colors group">
                                            <td class="px-6 py-3 text-gray-300 border-x border-gray-700 group-hover:border-gray-700">
                                                {{ index + 1 }}
                                            </td>
                                            <td class="px-6 py-3 border-x border-gray-700 group-hover:border-gray-700">
                                                <div class="text-gray-300 font-medium whitespace-nowrap">{{ order.customer_name }}</div>
                                                <div class="text-gray-500 text-sm whitespace-nowrap">{{ order.customer_email }}</div>
                                            </td>
                                            <td class="px-6 py-3 text-gray-300 border-x border-gray-700 group-hover:border-gray-700">
                                                {{ order.produk.title }}
                                            </td>
                                            <td class="px-6 py-3 text-gray-300 border-x border-gray-700 group-hover:border-gray-700 whitespace-nowrap">
                                                {{ order.quantity }} pcs
                                            </td>
                                            <td class="px-6 py-3 text-gray-300 border-x border-gray-700 group-hover:border-gray-700 whitespace-nowrap">
                                                Rp {{ formatPrice(order.total_price) }}
                                            </td>
                                            <td class="px-6 py-3 border-x border-gray-700 group-hover:border-gray-700">
                                                <select
                                                    :value="order.status"
                                                    @change="updateStatus(order.id, $event.target.value)"
                                                    :class="{
                                                        'bg-yellow-900/50 text-yellow-300 border-yellow-500': order.status === 'pending',
                                                        'bg-green-900/50 text-green-300 border-green-500': order.status === 'completed',
                                                        'bg-red-900/50 text-red-300 border-red-500': order.status === 'cancelled'
                                                    }"
                                                    class="text-xs font-medium px-3 py-1.5 rounded border focus:ring-2 focus:ring-secondary whitespace-nowrap">
                                                    <option value="pending">Menunggu</option>
                                                    <option value="completed">Selesai</option>
                                                    <option value="cancelled">Dibatalkan</option>
                                                </select>
                                            </td>
                                            <td class="px-6 py-3 text-gray-400 text-sm border-x border-gray-700 group-hover:border-gray-700 whitespace-nowrap">
                                                {{ formatDate(order.created_at) }}
                                            </td>
                                            <td class="px-6 py-3 text-center border-x border-gray-700 group-hover:border-gray-700">
                                                <Link :href="route('dashboard.orders.show', order.id)"
                                                    class="text-[#b1a374] hover:text-[#d4c69f] transition-colors inline-flex items-center gap-1">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                                    </svg>
                                                </Link>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Pagination -->
                        <div v-if="orders.links.length > 3" class="mt-6 flex justify-center gap-2">
                            <Link v-for="link in orders.links" :key="link.label"
                                :href="link.url"
                                :class="{
                                    'bg-secondary text-primary': link.active,
                                    'bg-[#313131] text-white hover:bg-[#515151]': !link.active,
                                    'opacity-50 cursor-not-allowed': !link.url
                                }"
                                class="px-4 py-2 border border-gray-700 rounded-md text-sm font-medium transition"
                                v-html="link.label">
                            </Link>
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

defineProps({
    orders: Object,
});

const formatPrice = (price) => {
    return new Intl.NumberFormat('id-ID').format(price);
};

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('id-ID', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};

const updateStatus = (orderId, newStatus) => {
    if (confirm('Update status pesanan ini?')) {
        router.patch(route('dashboard.orders.updateStatus', orderId), {
            status: newStatus
        }, {
            preserveScroll: true
        });
    }
};
</script>
