<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DeleteUserForm from '@/Pages/Profile/Partials/DeleteUserForm.vue';
import UpdatePasswordForm from '@/Pages/Profile/Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from '@/Pages/Profile/Partials/UpdateProfileInformationForm.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
  mustVerifyEmail: Boolean,
  status: String,
});
</script>

<template>
  <Head title="Edit Profile" />
  <AuthenticatedLayout>
    <div class="w-full min-h-screen bg-primary py-12 px-5 lg:px-20">
      <div class="mx-auto max-w-4xl space-y-6">
        <h1 class="text-3xl font-bold text-white mb-8">Edit Profile</h1>

        <div class="bg-[#414141] p-6 rounded-lg shadow-lg">
          <UpdateProfileInformationForm :must-verify-email="mustVerifyEmail" :status="status" />
        </div>

        <div class="bg-[#414141] p-6 rounded-lg shadow-lg">
          <UpdatePasswordForm />
        </div>

        <div class="bg-[#414141] p-6 rounded-lg shadow-lg">
          <DeleteUserForm />
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
