<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    student: Object,
});

// pre-fill the form with the existing student data for editing
const form = useForm({
    student_no: props.student.student_no,
    first_name: props.student.first_name,
    last_name: props.student.last_name,
    email: props.student.email,
})

const submit = () => {
    form.put(route('students.update', props.student.id), {
        preserveScroll: true,
    })
}
</script>

<template>
  <AuthenticatedLayout>
    <div class="min-h-screen bg-gradient-to-b from-slate-50 to-white">
      <div class="mx-auto max-w-2xl px-4 py-10 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="flex items-start justify-between gap-4">
          <div>
            <h2 class="text-2xl font-semibold text-slate-900">Edit Student</h2>
            <p class="mt-1 text-sm text-slate-600">Update the details for this student record.</p>
          </div>
          <Link
            :href="route('students.index')"
            class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50"
          >
            ← Back
          </Link>
        </div>

        <!-- Card -->
        <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

          <!-- Card top bar with avatar -->
          <div class="flex items-center gap-4 border-b border-slate-200 bg-slate-50 px-6 py-4">
            <div class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-600 text-sm font-semibold text-white shadow-sm">
              {{ (form.first_name?.[0] ?? '?').toUpperCase() }}{{ (form.last_name?.[0] ?? '').toUpperCase() }}
            </div>
            <div>
              <div class="text-sm font-semibold text-slate-900">{{ form.first_name }} {{ form.last_name }}</div>
              <div class="text-xs text-slate-500">Student No: {{ form.student_no }}</div>
            </div>
          </div>

          <!-- Form -->
          <form @submit.prevent="submit" class="p-6 space-y-5">

            <!-- Student Number -->
            <div>
              <label for="student_no" class="block text-sm font-medium text-slate-700">Student Number</label>
              <input
                id="student_no"
                v-model="form.student_no"
                type="text"
                placeholder="e.g. 2024-0001"
                class="mt-2 w-full rounded-lg border bg-white px-3 py-2 text-sm text-slate-900 shadow-sm outline-none transition"
                :class="form.errors.student_no
                  ? 'border-red-400 focus:border-red-500 focus:ring-2 focus:ring-red-200'
                  : 'border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200'"
              />
              <p v-if="form.errors.student_no" class="mt-1.5 text-sm text-red-600">{{ form.errors.student_no }}</p>
            </div>

            <!-- First + Last Name -->
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
              <div>
                <label for="first_name" class="block text-sm font-medium text-slate-700">First Name</label>
                <input
                  id="first_name"
                  v-model="form.first_name"
                  type="text"
                  placeholder="First name"
                  class="mt-2 w-full rounded-lg border bg-white px-3 py-2 text-sm text-slate-900 shadow-sm outline-none transition"
                  :class="form.errors.first_name
                    ? 'border-red-400 focus:border-red-500 focus:ring-2 focus:ring-red-200'
                    : 'border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200'"
                />
                <p v-if="form.errors.first_name" class="mt-1.5 text-sm text-red-600">{{ form.errors.first_name }}</p>
              </div>

              <div>
                <label for="last_name" class="block text-sm font-medium text-slate-700">Last Name</label>
                <input
                  id="last_name"
                  v-model="form.last_name"
                  type="text"
                  placeholder="Last name"
                  class="mt-2 w-full rounded-lg border bg-white px-3 py-2 text-sm text-slate-900 shadow-sm outline-none transition"
                  :class="form.errors.last_name
                    ? 'border-red-400 focus:border-red-500 focus:ring-2 focus:ring-red-200'
                    : 'border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200'"
                />
                <p v-if="form.errors.last_name" class="mt-1.5 text-sm text-red-600">{{ form.errors.last_name }}</p>
              </div>
            </div>

            <!-- Email -->
            <div>
              <label for="email" class="block text-sm font-medium text-slate-700">Email Address</label>
              <input
                id="email"
                v-model="form.email"
                type="email"
                placeholder="student@example.com"
                class="mt-2 w-full rounded-lg border bg-white px-3 py-2 text-sm text-slate-900 shadow-sm outline-none transition"
                :class="form.errors.email
                  ? 'border-red-400 focus:border-red-500 focus:ring-2 focus:ring-red-200'
                  : 'border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200'"
              />
              <p v-if="form.errors.email" class="mt-1.5 text-sm text-red-600">{{ form.errors.email }}</p>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
              <button
                type="submit"
                :disabled="form.processing"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-emerald-700 disabled:cursor-not-allowed disabled:opacity-60"
              >
                <svg v-if="form.processing" class="h-4 w-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
                </svg>
                {{ form.processing ? 'Updating…' : 'Update Student' }}
              </button>

              <Link
                :href="route('students.index')"
                class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50"
              >
                Cancel
              </Link>
            </div>

          </form>
        </div>

      </div>
    </div>
  </AuthenticatedLayout>
</template>
