<template>
  <!-- =====================================================================
       HALAMAN LOGIN ADMIN KOAFY (http://127.0.0.1:8000/login/admin)
       Tampilan Simple & Rapi • Autentikasi Gmail & Password menggunakan JWT
       ===================================================================== -->
  <section class="admin-login-page" aria-label="Halaman Login Admin Koafy">
    <div class="admin-login-card">
      <!-- Top Bar: Brand Logo + Back to Store -->
      <div class="admin-login-topbar">
        <a href="/" class="admin-login-brand" @click.prevent="$emit('back-to-home')">
          <img src="/images/koafy-logo.png" alt="Koafy Logo" class="admin-login-logo" />
        </a>
        <button
          type="button"
          class="admin-back-store-btn"
          @click="$emit('back-to-home')"
        >
          ← Ke Toko
        </button>
      </div>

      <!-- Simple Header -->
      <div class="admin-login-header">
        <div class="admin-shield-icon" aria-hidden="true">
          <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
          </svg>
        </div>
        <h1 class="admin-login-title">Login Admin</h1>
      </div>

      <!-- Error Alert Banner -->
      <div v-if="errorMessage" class="admin-login-error-alert" role="alert">
        <span>{{ errorMessage }}</span>
      </div>

      <!-- Login Form -->
      <form class="admin-login-form" @submit.prevent="handleAdminLogin">
        <!-- Email / Gmail Input -->
        <div class="admin-form-group">
          <label for="admin-gmail" class="admin-form-label">Email</label>
          <div class="admin-input-wrap">
            <span class="admin-input-icon" aria-hidden="true">
              <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
              </svg>
            </span>
            <input
              id="admin-gmail"
              v-model="form.email"
              type="email"
              required
              autocomplete="email"
              placeholder="nama@gmail.com"
              class="admin-form-input"
            />
          </div>
        </div>

        <!-- Password Input -->
        <div class="admin-form-group">
          <label for="admin-password" class="admin-form-label">Password</label>
          <div class="admin-input-wrap">
            <span class="admin-input-icon" aria-hidden="true">
              <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z" />
              </svg>
            </span>
            <input
              id="admin-password"
              v-model="form.password"
              :type="showPassword ? 'text' : 'password'"
              required
              minlength="6"
              autocomplete="current-password"
              placeholder="Masukkan password"
              class="admin-form-input"
            />
            <button
              type="button"
              class="admin-pw-toggle"
              :aria-label="showPassword ? 'Sembunyikan password' : 'Lihat password'"
              @click="showPassword = !showPassword"
            >
              <svg v-if="showPassword" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
              </svg>
              <svg v-else width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
            </button>
          </div>
        </div>

        <!-- Submit CTA -->
        <button
          type="submit"
          class="btn-admin-login-submit"
          :disabled="isLoading"
        >
          <span v-if="isLoading">Memproses...</span>
          <span v-else>Masuk</span>
        </button>
      </form>

      <!-- Footer -->
      <div class="admin-login-footer">
        <span>&copy; 2026 Koafy by HSK Secret</span>
      </div>
    </div>
  </section>
</template>

<script setup>
import { ref } from 'vue';

const emit = defineEmits(['back-to-home', 'admin-login-success', 'toast']);

const form = ref({
  email: '',
  password: '',
});

const showPassword = ref(false);
const isLoading = ref(false);
const errorMessage = ref('');

async function handleAdminLogin() {
  errorMessage.value = '';
  if (!form.value.email || !form.value.password) {
    errorMessage.value = 'Mohon isi Email dan Password Admin.';
    return;
  }

  isLoading.value = true;
  try {
    const response = await fetch('/api/auth/admin/login', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      body: JSON.stringify({
        email: form.value.email,
        password: form.value.password,
      }),
    });

    const data = await response.json();

    if (!response.ok || !data.success) {
      errorMessage.value = data.message || 'Login Admin gagal. Periksa kembali Email dan Password Anda.';
      isLoading.value = false;
      return;
    }

    // Simpan JWT Token & Data Admin di localStorage
    localStorage.setItem('koafy_admin_jwt', data.token);
    localStorage.setItem('koafy_admin_user', JSON.stringify(data.admin));

    emit('toast', data.message || 'Login Admin berhasil!');
    emit('admin-login-success', {
      admin: data.admin,
      token: data.token,
    });
  } catch (err) {
    console.error('Admin login error:', err);
    errorMessage.value = 'Gagal terhubung ke server autentikasi.';
  } finally {
    isLoading.value = false;
  }
}
</script>
