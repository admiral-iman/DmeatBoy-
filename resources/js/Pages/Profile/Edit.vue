<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import DeleteUserForm from './Partials/DeleteUserForm.vue';
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});
</script>

<template>
    <Head title="Profile" />

    <GuestLayout>
        <div class="w-full min-h-screen bg-primary py-12 px-5 lg:px-20">
            <div class="mx-auto max-w-4xl space-y-6">
                <h1 class="text-3xl font-bold text-white mb-8">Edit Profile</h1>

                <div class="bg-[#414141] p-6 rounded-lg shadow-lg">
                    <UpdateProfileInformationForm
                        :must-verify-email="mustVerifyEmail"
                        :status="status"
                        class="max-w-xl"
                    />
                </div>

                <div class="bg-[#414141] p-6 rounded-lg shadow-lg">
                    <UpdatePasswordForm class="max-w-xl" />
                </div>

                <div class="bg-[#414141] p-6 rounded-lg shadow-lg">
                    <DeleteUserForm class="max-w-xl" />
                </div>
            </div>
        </div>
    </GuestLayout>
</template>
