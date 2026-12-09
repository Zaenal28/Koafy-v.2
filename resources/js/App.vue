<template>
  <div>
    <!-- Header & Top Announcement Bar (Hidden on Auth & Admin view) -->
    <NavbarHeader
      v-if="currentView !== 'auth' && currentView !== 'admin' && currentView !== 'admin-login'"
      v-model:activeNav="activeNav"
      :user="currentUser"
      :wishlist-count="wishlistItems.length"
      :cart-count="cartTotalQty"
      :orders-count="ordersCount"
      :claimed-vouchers-count="claimedVouchersCount"
      @open-drawer="openDrawer"
      @open-auth="openAuthPage('login')"
      @open-register="openAuthPage('register')"
      @open-admin="openAdminPage"
      @open-profile="openUserProfile"
      @logout="handleLogout"
      @toast="showToast"
    />

    <!-- Main Content Area: Home | Detail | Auth | AdminLogin | Admin -->
    <main>
      <!-- 1. HOME VIEW (http://127.0.0.1:8000/) -->
      <template v-if="currentView === 'home'">
        <HeroSlider
          @claim-voucher="handleClaimVoucher"
          @toast="showToast"
        />

        <ProductCategories
          @select-category="handleSelectCategory"
        />

        <!-- SECTION FLASH SALE (SEBELUM NEW ARRIVAL SESUAI REQUEST) -->
        <FlashSaleSection
          v-if="isFlashSaleActive"
          :wishlist-ids="wishlistIds"
          @add-to-cart="handleAddNewArrivalToCart"
          @view-detail="openProductDetail"
          @toggle-favorite="toggleFavorite"
          @view-all="openProductsPage('all')"
        />

        <NewArrivalSection
          :wishlist-ids="wishlistIds"
          @add-to-cart="handleAddNewArrivalToCart"
          @view-detail="openProductDetail"
          @toggle-favorite="toggleFavorite"
          @view-all="openProductsPage('all')"
        />

        <!-- SECTION CONTENT KOAFY MAKEUP (DIBAWAH NEW ARRIVAL SESUAI REQUEST) -->
        <KoafyMakeupStorySection
          @explore-makeup="openProductsPage('makeup')"
        />
      </template>

      <!-- 2. ALL PRODUCTS / SHOP ALL CATALOG VIEW (Ref Gambar 1 & Gambar 2) -->
      <template v-else-if="currentView === 'products'">
        <AllProductsPage
          :initial-category="initialCategory"
          :initial-subcategory="initialSubcategory"
          :wishlist-ids="wishlistIds"
          @add-to-cart="handleAddNewArrivalToCart"
          @view-detail="openProductDetail"
          @toggle-favorite="toggleFavorite"
          @back-to-home="backToHome"
          @toast="showToast"
        />
      </template>

      <!-- 3. PRODUCT DETAIL VIEW -->
      <template v-else-if="currentView === 'detail'">
        <ProductDetail
          :product="selectedProduct"
          :is-favorite="wishlistIds.includes(selectedProduct?.id)"
          @back-to-home="backToHome"
          @add-to-cart="handleAddNewArrivalToCart"
          @buy-now="handleBuyNow"
          @toggle-favorite="toggleFavorite"
          @toast="showToast"
        />
      </template>

      <!-- 3B. AUTH VIEW (http://127.0.0.1:8000/login & http://127.0.0.1:8000/register) -->
      <template v-else-if="currentView === 'auth'">
        <AuthPage
          :initial-mode="authMode"
          @switch-mode="handleAuthSwitchMode"
          @back-to-home="backToHome"
          @toast="showToast"
          @login-success="handleLoginSuccess"
          @open-admin-login="openAdminLoginPage"
        />
      </template>

      <!-- 4A. ADMIN LOGIN VIEW (http://127.0.0.1:8000/login/admin) -->
      <template v-else-if="currentView === 'admin-login'">
        <AdminLoginPage
          @back-to-home="backToHome"
          @admin-login-success="handleAdminLoginSuccess"
          @toast="showToast"
        />
      </template>

      <!-- 4B. ADMIN DASHBOARD VIEW (http://127.0.0.1:8000/admin) -->
      <template v-else-if="currentView === 'admin'">
        <AdminDashboard
          v-model:is-flash-sale-active="isFlashSaleActive"
          @go-to-store="backToHome"
          @admin-logout="handleAdminLogout"
          @toast="showToast"
        />
      </template>

      <!-- 5. USER PROFILE & ACCOUNT DASHBOARD VIEW (Ref Gambar 1 & Gambar 2) -->
      <template v-else-if="currentView === 'profile'">
        <UserProfilePage
          v-model:user="currentUser"
          :wishlist-items="wishlistItems"
          :cart-items="cartItems"
          :active-discount-value="activeDiscountValue"
          :initial-tab="userProfileTab"
          @back-to-home="backToHome"
          @toast="showToast"
          @move-to-cart="moveToCart"
          @move-all-to-cart="moveAllToCart"
          @toggle-favorite="toggleFavorite"
          @change-qty="changeCartQty"
          @checkout="handleCheckout"
          @logout="handleLogout"
        />
      </template>

      <!-- 6. ABOUT US / TENTANG KAMI VIEW (Ref Gambar 1, 2, 3 + Gambar 4, 5, 6, 7, 8) -->
      <template v-else-if="currentView === 'about'">
        <AboutPage
          @back-to-home="backToHome"
          @explore-products="openProductsPage('all')"
          @toast="showToast"
        />
      </template>

      <!-- 7. CHECKOUT VIEW (http://127.0.0.1:8000/checkout) -->
      <template v-else-if="currentView === 'checkout'">
        <CheckoutPage
          :user="currentUser"
          :cart-items="cartItems"
          :direct-buy-item="checkoutDirectItem"
          :initial-source="checkoutSource"
          :initial-discount-value="activeDiscountValue"
          @back-to-home="backToHome"
          @back-to-cart="openDrawer('cart')"
          @order-created="handleOrderCreated"
          @view-orders="openOrdersPage"
          @toast="showToast"
        />
      </template>
    </main>

    <!-- Site Footer (Hidden on Auth & Admin view) -->
    <SiteFooter
      v-if="currentView !== 'auth' && currentView !== 'admin' && currentView !== 'admin-login'"
      @navigate="handleFooterNavigate"
      @toast="showToast"
    />

    <!-- Slide-over Drawers (Hidden on Admin view) -->
    <SideDrawers
      v-if="currentView !== 'admin' && currentView !== 'admin-login'"
      v-model:activeNav="activeNav"
      :active-drawer="activeDrawer"
      :wishlist-items="wishlistItems"
      :cart-items="cartItems"
      :active-discount-value="activeDiscountValue"
      @close-drawers="closeAllDrawers"
      @open-auth="openAuthPage('login')"
      @open-admin="openAdminPage"
      @move-to-cart="moveToCart"
      @move-all-to-cart="moveAllToCart"
      @change-qty="changeCartQty"
      @checkout="handleCheckout"
    />

    <!-- Floating WhatsApp Chat CS Admin (Only on E-Commerce Storefront, hidden on admin & when wishlist/cart drawer is open) -->
    <transition name="wa-widget-fade">
      <FloatingWhatsAppChat
        v-if="currentView !== 'admin' && currentView !== 'admin-login' && !activeDrawer"
        @toast="showToast"
      />
    </transition>

    <!-- Toast Feedback (Posisi di atas tepat sesudah navbar) -->
    <div
      id="koafy-toast"
      class="koafy-toast"
      :class="{ show: toastVisible }"
      :style="{ top: `${toastTopPx}px` }"
    >
      {{ toastMessage }}
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import NavbarHeader from './components/NavbarHeader.vue';
import HeroSlider from './components/HeroSlider.vue';
import ProductCategories from './components/ProductCategories.vue';
import FlashSaleSection from './components/FlashSaleSection.vue';
import NewArrivalSection from './components/NewArrivalSection.vue';
import ProductDetail from './components/ProductDetail.vue';
import SiteFooter from './components/SiteFooter.vue';
import SideDrawers from './components/SideDrawers.vue';
import AuthPage from './components/AuthPage.vue';
import AdminLoginPage from './components/AdminLoginPage.vue';
import AdminDashboard from './components/AdminDashboard.vue';
import AllProductsPage from './components/AllProductsPage.vue';
import FloatingWhatsAppChat from './components/FloatingWhatsAppChat.vue';
import KoafyMakeupStorySection from './components/KoafyMakeupStorySection.vue';
import UserProfilePage from './components/UserProfilePage.vue';
import AboutPage from './components/AboutPage.vue';
import CheckoutPage from './components/CheckoutPage.vue';

const defaultUser = {
  id: null,
  id_customer: null,
  name: '',
  email: '',
  phone: '',
  tier: 'MEMBER KOAFY',
  avatar: '',
  gender: 'Wanita',
  birthDate: '',
  isLoggedIn: false,
};

// Bersihkan data dummy lama (Siti Rahma / koafy_user) agar pengujian mulai dari kosong
if (!localStorage.getItem('koafy_clean_test_v1')) {
  localStorage.removeItem('koafy_user');
  localStorage.removeItem('koafy_orders');
  localStorage.removeItem('koafy_customer_jwt');
  localStorage.removeItem('koafy_customer_session');
  localStorage.setItem('koafy_clean_test_v1', 'true');
}

const currentUser = ref(JSON.parse(localStorage.getItem('koafy_customer_session') || 'null') || { ...defaultUser });
const userProfileTab = ref('addresses');
const ordersCount = ref(0);

watch(currentUser, (val) => {
  if (val && val.email) {
    localStorage.setItem('koafy_customer_session', JSON.stringify(val));
  } else {
    localStorage.removeItem('koafy_customer_session');
  }
}, { deep: true });

const activeNav = ref('home');
const currentView = ref('home'); // 'home' | 'products' | 'detail' | 'auth' | 'admin-login' | 'admin' | 'profile' | 'about' | 'checkout'
const previousView = ref('home');
const authMode = ref('login'); // 'login' | 'register'
const checkoutSource = ref('cart'); // 'cart' | 'direct'
const checkoutDirectItem = ref(null);
const selectedProduct = ref(null);
const initialCategory = ref('all');
const initialSubcategory = ref(null);
const isFlashSaleActive = ref(localStorage.getItem('koafy_fs_active') !== 'false');

watch(isFlashSaleActive, (val) => {
  localStorage.setItem('koafy_fs_active', String(val));
});

// Synchronize SPA view with window.location.pathname
function syncRouteFromPath() {
  const path = window.location.pathname.toLowerCase();
  if (path === '/login/admin' || path === '/admin/login') {
    currentView.value = 'admin-login';
  } else if (path === '/admin' || path.startsWith('/admin/')) {
    currentView.value = 'admin';
  } else if (
    path === '/about' ||
    path === '/tentang-kami' ||
    path === '/our-story' ||
    path === '/tentang'
  ) {
    currentView.value = 'about';
    activeNav.value = 'our-story';
  } else if (
    path === '/checkout' ||
    path === '/cekout' ||
    path === '/pembayaran' ||
    path === '/bayar'
  ) {
    currentView.value = 'checkout';
    activeNav.value = '';
  } else if (path === '/profile' || path === '/akun' || path === '/alamat') {
    currentView.value = 'profile';
    userProfileTab.value = 'addresses';
  } else if (path === '/orders' || path === '/pesanan' || path === '/barang-dibeli') {
    currentView.value = 'profile';
    userProfileTab.value = 'orders';
  } else if (path === '/wishlist') {
    currentView.value = 'profile';
    userProfileTab.value = 'wishlist';
  } else if (path === '/cart' || path === '/keranjang') {
    currentView.value = 'profile';
    userProfileTab.value = 'cart';
  } else if (path === '/register' || path.startsWith('/register/')) {
    currentView.value = 'auth';
    authMode.value = 'register';
  } else if (path === '/login' || path.startsWith('/login/')) {
    currentView.value = 'auth';
    authMode.value = 'login';
  } else if (
    path === '/products' ||
    path === '/shop-all' ||
    path === '/shop' ||
    path === '/kategori' ||
    path.startsWith('/products/')
  ) {
    currentView.value = 'products';
    activeNav.value = 'shop-all';
  } else {
    currentView.value = 'home';
    activeNav.value = 'home';
  }
}

onMounted(async () => {
  syncRouteFromPath();
  window.addEventListener('popstate', syncRouteFromPath);

  // Sync user & orders count if JWT token is present
  const token = localStorage.getItem('koafy_customer_jwt');
  if (token) {
    try {
      const resMe = await fetch('/api/auth/me', {
        headers: { Accept: 'application/json', Authorization: `Bearer ${token}` },
      });
      const dataMe = await resMe.json();
      if (resMe.ok && dataMe.success && dataMe.user) {
        currentUser.value = { ...dataMe.user, isLoggedIn: true };
      } else {
        localStorage.removeItem('koafy_customer_jwt');
        currentUser.value = { ...defaultUser };
      }

      const resOrders = await fetch('/api/transactions?mine=1', {
        headers: { Accept: 'application/json', Authorization: `Bearer ${token}` },
      });
      const dataOrders = await resOrders.json();
      if (resOrders.ok && dataOrders.success && Array.isArray(dataOrders.transactions)) {
        ordersCount.value = dataOrders.transactions.length;
      }
    } catch (e) {
      // ignore
    }
  }
});

onUnmounted(() => {
  window.removeEventListener('popstate', syncRouteFromPath);
});

const activeDrawer = ref(null);
const activeDiscountValue = ref(0);
const claimedVouchersCount = ref(0);

// Dikosongkan untuk pengujian user (0 item wishlist & 0 item keranjang)
const wishlistItems = ref([]);
const wishlistIds = computed(() => wishlistItems.value.map((item) => item.id));

const cartItems = ref([]);
const cartTotalQty = computed(() =>
  cartItems.value.reduce((sum, item) => sum + item.qty, 0)
);

const toastMessage = ref('');
const toastVisible = ref(false);
const toastTopPx = ref(100);
let toastTimer = null;

function updateToastTopOffset() {
  if (typeof document === 'undefined') return;
  const headerEl =
    document.querySelector('.site-header') ||
    document.querySelector('.admin-topbar');
  if (headerEl) {
    const rect = headerEl.getBoundingClientRect();
    if (rect.height > 0 && rect.bottom > 0) {
      toastTopPx.value = Math.round(rect.bottom) + 12;
      return;
    }
  }
  toastTopPx.value = 16;
}

function showToast(message) {
  updateToastTopOffset();
  toastMessage.value = message;
  toastVisible.value = true;
  if (toastTimer) {
    clearTimeout(toastTimer);
  }
  toastTimer = setTimeout(() => {
    toastVisible.value = false;
  }, 2800);
}

function openDrawer(drawerName) {
  activeDrawer.value = drawerName;
}

function closeAllDrawers() {
  activeDrawer.value = null;
}

function handleClaimVoucher(slide) {
  activeDiscountValue.value = 50000;
  claimedVouchersCount.value = 5;
  showToast(`${slide.campaignTitle} berhasil diklaim & diterapkan potongan Rp 50.000 ke Shopping Bag!`);
}

function handleSelectCategory(cat) {
  openProductsPage(cat.id);
}

function openProductsPage(cat = 'all', sub = null) {
  initialCategory.value = cat;
  initialSubcategory.value = sub;
  previousView.value = 'home';
  currentView.value = 'products';
  activeNav.value = 'shop-all';
  if (window.location.pathname !== '/products') {
    window.history.pushState(null, '', '/products');
  }
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function openProductDetail(product) {
  previousView.value = currentView.value;
  selectedProduct.value = product;
  currentView.value = 'detail';
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function openAuthPage(mode = 'login') {
  authMode.value = mode;
  currentView.value = 'auth';
  const targetUrl = mode === 'register' ? '/register' : '/login';
  if (window.location.pathname !== targetUrl) {
    window.history.pushState(null, '', targetUrl);
  }
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function handleAuthSwitchMode(mode) {
  authMode.value = mode;
  const targetUrl = mode === 'register' ? '/register' : '/login';
  if (window.location.pathname !== targetUrl) {
    window.history.pushState(null, '', targetUrl);
  }
}

function openAdminLoginPage() {
  currentView.value = 'admin-login';
  if (window.location.pathname !== '/login/admin') {
    window.history.pushState(null, '', '/login/admin');
  }
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function handleAdminLoginSuccess() {
  currentView.value = 'admin';
  if (window.location.pathname !== '/admin') {
    window.history.pushState(null, '', '/admin');
  }
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function handleAdminLogout() {
  localStorage.removeItem('koafy_admin_jwt');
  localStorage.removeItem('koafy_admin_user');
  showToast('Anda telah keluar dari sesi JWT Admin');
  openAdminLoginPage();
}

function openAdminPage() {
  const hasAdminJwt = !!localStorage.getItem('koafy_admin_jwt');
  if (!hasAdminJwt && window.location.pathname === '/login/admin') {
    openAdminLoginPage();
    return;
  }
  currentView.value = 'admin';
  if (window.location.pathname !== '/admin') {
    window.history.pushState(null, '', '/admin');
  }
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function openUserProfile(tab = 'addresses') {
  userProfileTab.value = tab;
  previousView.value = currentView.value;
  currentView.value = 'profile';
  const targetPath = tab === 'orders' ? '/orders' : tab === 'wishlist' ? '/wishlist' : tab === 'cart' ? '/cart' : '/profile';
  if (window.location.pathname !== targetPath) {
    window.history.pushState(null, '', targetPath);
  }
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function handleLogout() {
  localStorage.removeItem('koafy_customer_jwt');
  localStorage.removeItem('koafy_customer_session');
  localStorage.removeItem('koafy_orders');
  currentUser.value = { ...defaultUser };
  ordersCount.value = 0;
  wishlistItems.value = [];
  cartItems.value = [];
  showToast('Anda telah keluar dari akun');
  backToHome();
}

function handleLoginSuccess(user) {
  currentUser.value = {
    ...defaultUser,
    id: user.id || user.id_customer || null,
    id_customer: user.id_customer || user.id || null,
    name: user.name || user.nama_lengkap || '',
    email: user.email || '',
    phone: user.phone || user.no_telpon || '',
    birthDate: user.birthDate || user.tanggal_lahir || '',
    tier: user.tier || 'MEMBER KOAFY',
    avatar: user.avatar || '',
    isLoggedIn: true,
  };
  showToast(`Selamat datang, ${user.name || 'Member Koafy'}! Silakan isi alamat pengiriman atau pilih produk.`);
  openUserProfile('addresses');
}

function openAboutPage() {
  previousView.value = currentView.value;
  currentView.value = 'about';
  activeNav.value = 'our-story';
  if (window.location.pathname !== '/about') {
    window.history.pushState(null, '', '/about');
  }
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function backToHome() {
  if (previousView.value === 'products' && currentView.value === 'detail') {
    previousView.value = 'home';
    openProductsPage(initialCategory.value, initialSubcategory.value);
    return;
  }
  previousView.value = 'home';
  currentView.value = 'home';
  activeNav.value = 'home';
  if (window.location.pathname !== '/') {
    window.history.pushState(null, '', '/');
  }
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

watch(activeNav, (newNav) => {
  if (newNav === 'home' && currentView.value !== 'home') {
    backToHome();
  } else if (newNav === 'shop-all' && currentView.value !== 'products') {
    openProductsPage();
  } else if (newNav === 'our-story' && currentView.value !== 'about') {
    openAboutPage();
  }
});

function handleFooterNavigate(nav) {
  activeNav.value = nav;
  if (nav === 'home') {
    backToHome();
  } else if (nav === 'shop-all') {
    openProductsPage();
  } else if (nav === 'our-story') {
    openAboutPage();
  }
}

function toggleFavorite(product) {
  const idx = wishlistItems.value.findIndex((item) => item.id === product.id);
  if (idx > -1) {
    wishlistItems.value.splice(idx, 1);
    showToast(`${product.name} dihapus dari Favorit`);
  } else {
    wishlistItems.value.push({
      id: product.id,
      name: product.name,
      meta: `${product.brand || 'KOAFY'} • ${product.volume || '4.5g'}`,
      price: product.price || 156510,
    });
    showToast(`${product.name} ditambahkan ke Favorit ❤️`);
  }
}

function handleAddNewArrivalToCart(product) {
  const addQty = product.qty || 1;
  const existing = cartItems.value.find((item) => item.id === product.id);
  if (existing) {
    existing.qty += addQty;
  } else {
    cartItems.value.push({
      id: product.id,
      name: product.name,
      meta: product.selectedShade
        ? `${product.brand || 'KOAFY'} • ${product.selectedShade}`
        : `${product.brand || 'KOAFY'} • ${product.volume || 'Standar'}`,
      price: product.price || 156510,
      qty: addQty,
    });
  }
  showToast(`${product.name} (${addQty} item) ditambahkan ke Shopping Bag!`);
}

function openCheckoutPage(source = 'cart', directItem = null) {
  checkoutSource.value = source;
  checkoutDirectItem.value = directItem;
  previousView.value = currentView.value;
  currentView.value = 'checkout';
  closeAllDrawers();
  if (window.location.pathname !== '/checkout') {
    window.history.pushState(null, '', '/checkout');
  }
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function handleBuyNow(product) {
  const directItem = {
    id: product.id || 'direct-' + Date.now(),
    name: product.name,
    meta: product.selectedShade
      ? `${product.brand || 'KOAFY'} • ${product.selectedShade}`
      : `${product.brand || 'KOAFY'} • ${product.volume || 'Standar'}`,
    price: product.price || 156510,
    qty: product.qty || 1,
    image: product.image || (product.images && product.images[0]) || '/images/product-butterbalm-duo.jpg',
  };
  openCheckoutPage('direct', directItem);
}

function moveToCart(itemId) {
  const idx = wishlistItems.value.findIndex((x) => x.id === itemId);
  if (idx > -1) {
    const moved = wishlistItems.value.splice(idx, 1)[0];
    cartItems.value.push({ ...moved, qty: 1 });
    showToast(`${moved.name} dipindahkan ke keranjang!`);
  }
}

function moveAllToCart() {
  if (!wishlistItems.value.length) return;
  wishlistItems.value.forEach((item) => {
    cartItems.value.push({ ...item, qty: 1 });
  });
  wishlistItems.value = [];
  showToast('Semua item favorit berhasil dipindahkan ke keranjang!');
}

function changeCartQty({ id, delta }) {
  const item = cartItems.value.find((x) => x.id === id);
  if (!item) return;
  item.qty += delta;
  if (item.qty <= 0) {
    cartItems.value = cartItems.value.filter((x) => x.id !== id);
  }
}

function handleCheckout() {
  openCheckoutPage('cart');
}

function handleOrderCreated({ order, source, clearedItemIds }) {
  ordersCount.value += 1;
  try {
    const existingOrders = JSON.parse(localStorage.getItem('koafy_orders') || '[]');
    const exists = existingOrders.some((o) => o.id === order.id);
    if (!exists) {
      existingOrders.unshift(order);
      localStorage.setItem('koafy_orders', JSON.stringify(existingOrders));
    }
  } catch (e) {
    console.error('Error saving order', e);
  }

  if (source === 'cart' && clearedItemIds && clearedItemIds.length) {
    cartItems.value = cartItems.value.filter((item) => !clearedItemIds.includes(item.id));
  }
}

function openOrdersPage() {
  openUserProfile('orders');
}
</script>
