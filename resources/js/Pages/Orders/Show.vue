<script setup>
import { Head } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import Footer from '@/Components/Footer.vue';
import { ref } from 'vue';

defineProps({
    order: Object,
});

const paymentCode = ref(null);

const generatePaymentCode = () => {
    const timestamp = Date.now().toString().slice(-6);
    const random = Math.random().toString(36).substring(2, 8).toUpperCase();
    paymentCode.value = `DMBAY-${timestamp}-${random}`;
};

const copyToClipboard = () => {
    if (paymentCode.value) {
        navigator.clipboard.writeText(paymentCode.value);
        alert('Kode pembayaran berhasil disalin!');
    }
};

const formatPrice = (price) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    }).format(price);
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

const getStatusBadge = (status) => {
    const badges = {
        pending: 'bg-yellow-500',
        completed: 'bg-green-500',
        cancelled: 'bg-red-500'
    };
    return badges[status] || 'bg-gray-500';
};

const getStatusText = (status) => {
    const texts = {
        pending: 'Menunggu Pembayaran',
        completed: 'Selesai',
        cancelled: 'Dibatalkan'
    };
    return texts[status] || status;
};
</script>

<template>
    <Head title="Detail Pesanan" />
    <GuestLayout>
        <div class="bg-primary min-h-screen py-10 px-5 md:px-20">
            <div class="max-w-4xl mx-auto">
                <!-- Back Button -->
                <a href="/orders" class="text-secondary hover:underline mb-6 inline-block">← Kembali ke Pesanan</a>

                <h1 class="text-3xl font-bold text-white mb-8">Detail Pesanan #{{ order.id }}</h1>

                <!-- Status Card -->
                <div class="bg-[#414141] rounded-lg p-6 mb-8">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-secondary/80 text-sm mb-2">Status Pesanan</p>
                            <p class="text-white text-lg font-semibold">{{ getStatusText(order.status) }}</p>
                        </div>
                        <span :class="getStatusBadge(order.status)" class="text-white px-4 py-2 rounded-full text-sm font-medium">
                            {{ getStatusText(order.status) }}
                        </span>
                    </div>
                </div>

                <!-- Payment Code Section -->
                <div class="bg-[#414141] rounded-lg p-6 mb-8">
                    <h2 class="text-xl font-bold text-secondary mb-4">Kode Pembayaran</h2>
                    
                    <button 
                        v-if="!paymentCode"
                        @click="generatePaymentCode"
                        class="w-full bg-secondary text-primary py-3 px-4 rounded-lg font-semibold hover:bg-secondary/90 transition"
                    >
                        Tampilkan Kode Pembayaran
                    </button>

                    <div v-else class="bg-[#313131] rounded-lg p-4 border-2 border-secondary">
                        <p class="text-secondary/80 text-sm mb-2">Gunakan kode ini untuk pembayaran:</p>
                        <div class="flex items-center justify-between gap-4">
                            <code class="text-secondary text-xl font-mono font-bold tracking-widest">
                                {{ paymentCode }}
                            </code>
                            <button
                                @click="copyToClipboard"
                                class="bg-secondary text-primary px-4 py-2 rounded-lg font-semibold hover:bg-secondary/90 transition"
                            >
                                Salin
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Product Details -->
                <div class="bg-[#414141] rounded-lg p-6 mb-8">
                    <h2 class="text-xl font-bold text-secondary mb-4">Detail Produk</h2>
                    
                    <div class="flex gap-6">
                        <img 
                            :src="order.produk.image" 
                            :alt="order.produk.title"
                            class="w-32 h-32 object-cover rounded-lg"
                        />
                        <div class="flex-1">
                            <h3 class="text-white text-lg font-semibold mb-2">{{ order.produk.title }}</h3>
                            <p class="text-gray-400 mb-4">{{ order.produk.description }}</p>
                            
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-secondary/80 text-sm">Harga Satuan</p>
                                    <p class="text-secondary font-bold">{{ formatPrice(order.produk.price) }}</p>
                                </div>
                                <div>
                                    <p class="text-secondary/80 text-sm">Jumlah Pesanan</p>
                                    <p class="text-white font-bold">{{ order.quantity }} pcs</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="bg-[#414141] rounded-lg p-6 mb-8">
                    <h2 class="text-xl font-bold text-secondary mb-4">Ringkasan Pesanan</h2>
                    
                    <div class="space-y-3">
                        <div class="flex justify-between text-gray-400">
                            <span>Subtotal ({{ order.quantity }} × {{ formatPrice(order.produk.price) }})</span>
                            <span>{{ formatPrice(order.total_price) }}</span>
                        </div>
                        <div class="flex justify-between text-gray-400">
                            <span>Ongkos Kirim</span>
                            <span class="text-green-400">GRATIS</span>
                        </div>
                        <div class="border-t border-gray-600 pt-3 flex justify-between">
                            <span class="text-white font-bold">Total Pembayaran</span>
                            <span class="text-secondary text-xl font-bold">{{ formatPrice(order.total_price) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Customer Information -->
                <div class="bg-[#414141] rounded-lg p-6 mb-8">
                    <h2 class="text-xl font-bold text-secondary mb-4">Informasi Penerima</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <p class="text-secondary/80 text-sm mb-1">Nama Penerima</p>
                            <p class="text-white">{{ order.customer_name }}</p>
                        </div>
                        <div>
                            <p class="text-secondary/80 text-sm mb-1">Email</p>
                            <p class="text-white">{{ order.customer_email }}</p>
                        </div>
                        <div>
                            <p class="text-secondary/80 text-sm mb-1">Nomor Telepon</p>
                            <p class="text-white">{{ order.customer_phone }}</p>
                        </div>
                        <div>
                            <p class="text-secondary/80 text-sm mb-1">Tanggal Pesanan</p>
                            <p class="text-white">{{ formatDate(order.created_at) }}</p>
                        </div>
                        <div class="md:col-span-2">
                            <p class="text-secondary/80 text-sm mb-1">Alamat Pengiriman</p>
                            <p class="text-white">{{ order.customer_address }}</p>
                        </div>
                        <div class="md:col-span-2" v-if="order.customer_notes">
                            <p class="text-secondary/80 text-sm mb-1">Catatan</p>
                            <p class="text-white">{{ order.customer_notes }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </GuestLayout>
    <Footer />
</template>
