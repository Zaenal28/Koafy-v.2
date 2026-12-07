<template>
  <div class="all-products-page">
    <div class="all-products-container">

      <!-- Breadcrumbs & Back Bar -->
      <nav class="products-breadcrumb" aria-label="Breadcrumb">
        <button type="button" class="breadcrumb-back-btn" @click="goHome">
          <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
          </svg>
          <span>{{ t('navHome') }}</span>
        </button>
        <span class="breadcrumb-separator">/</span>
        <span class="breadcrumb-item" :class="{ active: selectedCategory === 'all' && !selectedSubcategory }">
          {{ t('catalogBannerTitle') }}
        </span>
        <template v-if="selectedCategory !== 'all'">
          <span class="breadcrumb-separator">/</span>
          <span class="breadcrumb-item" :class="{ active: !selectedSubcategory }">
            {{ getCategoryName(selectedCategory) }}
          </span>
        </template>
        <template v-if="selectedSubcategory">
          <span class="breadcrumb-separator">/</span>
          <span class="breadcrumb-item active">
            {{ selectedSubcategory }}
          </span>
        </template>
      </nav>

      <!-- Page Banner / Header -->
      <div class="products-header-banner">
        <div class="banner-text-col">
          <span class="banner-badge">{{ t('catalogBannerBadge') }}</span>
          <h1 class="banner-title">
            {{ currentHeaderTitle }}
          </h1>
          <p class="banner-subtitle">
            {{ t('catalogBannerSubtitle') }}
          </p>
        </div>
        <div class="banner-stats-col">
          <div class="banner-stat-chip">
            <span class="stat-number">{{ filteredProducts.length }}</span>
            <span class="stat-label">{{ t('productsText') }}</span>
          </div>
        </div>
      </div>

      <!-- Mobile Filter Toggle Button (< 992px) -->
      <div class="mobile-filter-bar">
        <button
          type="button"
          class="mobile-filter-btn"
          @click="isMobileFilterOpen = true"
        >
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="4" y1="21" x2="4" y2="14"></line>
            <line x1="4" y1="10" x2="4" y2="3"></line>
            <line x1="12" y1="21" x2="12" y2="12"></line>
            <line x1="12" y1="8" x2="12" y2="3"></line>
            <line x1="20" y1="21" x2="20" y2="16"></line>
            <line x1="20" y1="12" x2="20" y2="3"></line>
            <line x1="1" y1="14" x2="7" y2="14"></line>
            <line x1="9" y1="8" x2="15" y2="8"></line>
            <line x1="17" y1="16" x2="23" y2="16"></line>
          </svg>
          <span>{{ t('filterChoices') }}</span>
          <span v-if="activeFilterCount > 0" class="filter-badge-count">{{ activeFilterCount }}</span>
        </button>

        <div class="mobile-sort-wrap">
          <select v-model="sortBy" class="sort-select-input" aria-label="Urutkan produk">
            <option value="populer">{{ t('sortPopular') }}</option>
            <option value="terbaru">{{ t('sortNewest') }}</option>
            <option value="harga-rendah">{{ t('sortPriceLowHigh') }}</option>
            <option value="harga-tinggi">{{ t('sortPriceHighLow') }}</option>
            <option value="rating">{{ t('sortRating') }}</option>
          </select>
        </div>
      </div>

      <!-- Main Layout: Left Sidebar Filter (Image 1) | Right Catalog Grid -->
      <div class="products-layout-grid">

        <!-- =================================================================
             LEFT COLUMN: FILTER PILIHAN (REFERENSI GAMBAR 1 & GAMBAR 2)
             ================================================================= -->
        <aside
          class="filter-sidebar-wrapper"
          :class="{ 'mobile-drawer-open': isMobileFilterOpen }"
        >
          <div class="filter-backdrop" @click="isMobileFilterOpen = false"></div>

          <div class="filter-card">
            <!-- Header Filter Pilihan (with sliders icon) -->
            <div class="filter-header-row">
              <div class="filter-title-group">
                <svg
                  class="filter-header-icon"
                  width="20"
                  height="20"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                >
                  <line x1="4" y1="21" x2="4" y2="14"></line>
                  <line x1="4" y1="10" x2="4" y2="3"></line>
                  <line x1="12" y1="21" x2="12" y2="12"></line>
                  <line x1="12" y1="8" x2="12" y2="3"></line>
                  <line x1="20" y1="21" x2="20" y2="16"></line>
                  <line x1="20" y1="12" x2="20" y2="3"></line>
                  <line x1="1" y1="14" x2="7" y2="14"></line>
                  <line x1="9" y1="8" x2="15" y2="8"></line>
                  <line x1="17" y1="16" x2="23" y2="16"></line>
                </svg>
                <h2 class="filter-title">{{ t('filterChoices') }}</h2>
              </div>
              <button
                type="button"
                class="mobile-filter-close-btn"
                aria-label="Tutup Filter"
                @click="isMobileFilterOpen = false"
              >
                ✕
              </button>
            </div>

            <!-- SECTION 1: Pencarian -->
            <div class="filter-section">
              <label for="filter-search-input" class="filter-section-title">{{ t('searchSection') }}</label>
              <div class="filter-input-wrap">
                <input
                  id="filter-search-input"
                  v-model="searchKeyword"
                  type="text"
                  :placeholder="t('searchKeywordsPlaceholder')"
                  class="filter-search-input"
                />
                <button
                  v-if="searchKeyword"
                  type="button"
                  class="clear-input-btn"
                  @click="searchKeyword = ''"
                >
                  ✕
                </button>
              </div>
            </div>

            <!-- SECTION 2: Kategori (Gambar 1 + Makeup Subkategori Gambar 2) -->
            <div class="filter-section">
              <h3 class="filter-section-title">{{ t('categorySection') }}</h3>

              <!-- Button Semua Kategori (Ref Gambar 1: soft pink background) -->
              <button
                type="button"
                class="all-category-pill"
                :class="{ active: selectedCategory === 'all' && !selectedSubcategory }"
                @click="selectCategory('all')"
              >
                <span>{{ t('allCategories') }}</span>
                <span v-if="selectedCategory === 'all' && !selectedSubcategory" class="active-dot">●</span>
              </button>

              <!-- Category Accordion Items -->
              <div class="category-accordion-list">

                <!-- 1. MAKEUP (Ref Gambar 1 & Rincian Gambar 2: EYE, FACE, LIP) -->
                <div class="accordion-item" :class="{ open: openCategories.includes('makeup') }">
                  <div
                    class="accordion-header"
                    :class="{ active: selectedCategory === 'makeup' }"
                    @click="toggleCategoryAccordion('makeup')"
                  >
                    <span class="category-name-text">Makeup</span>
                    <svg
                      class="accordion-chevron"
                      width="16"
                      height="16"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="2"
                      viewBox="0 0 24 24"
                    >
                      <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                    </svg>
                  </div>

                  <!-- Expanded Subcategories for MAKEUP (Ref Gambar 2) -->
                  <div v-show="openCategories.includes('makeup')" class="accordion-body">
                    <!-- Quick Select All Makeup -->
                    <button
                      type="button"
                      class="subcategory-item all-sub-item"
                      :class="{ active: selectedCategory === 'makeup' && !selectedSubcategory }"
                      @click="selectCategory('makeup')"
                    >
                      <span>{{ t('allMakeup') }}</span>
                    </button>

                    <!-- Group 1: EYE (Gambar 2: Eyebrow, Eyeliner, Mascara, Eyeshadow) -->
                    <div class="subcategory-group">
                      <div class="group-header">EYE</div>
                      <div class="group-items">
                        <button
                          type="button"
                          class="subcategory-item"
                          :class="{ active: selectedSubcategory === 'Eyebrow' }"
                          @click="selectSubcategory('makeup', 'Eyebrow')"
                        >
                          Eyebrow
                        </button>
                        <button
                          type="button"
                          class="subcategory-item"
                          :class="{ active: selectedSubcategory === 'Eyeliner' }"
                          @click="selectSubcategory('makeup', 'Eyeliner')"
                        >
                          Eyeliner
                        </button>
                        <button
                          type="button"
                          class="subcategory-item"
                          :class="{ active: selectedSubcategory === 'Mascara' }"
                          @click="selectSubcategory('makeup', 'Mascara')"
                        >
                          Mascara
                        </button>
                        <button
                          type="button"
                          class="subcategory-item"
                          :class="{ active: selectedSubcategory === 'Eyeshadow' }"
                          @click="selectSubcategory('makeup', 'Eyeshadow')"
                        >
                          Eyeshadow
                        </button>
                      </div>
                    </div>

                    <!-- Group 2: FACE (Gambar 2: Cushion, Face Palette, Skin Tint, Concealer, Foundation, Two Way Cake, Loose Powder, Blush On) -->
                    <div class="subcategory-group">
                      <div class="group-header">FACE</div>
                      <div class="group-items">
                        <button
                          type="button"
                          class="subcategory-item"
                          :class="{ active: selectedSubcategory === 'Cushion' }"
                          @click="selectSubcategory('makeup', 'Cushion')"
                        >
                          Cushion
                        </button>
                        <button
                          type="button"
                          class="subcategory-item"
                          :class="{ active: selectedSubcategory === 'Face Palette' }"
                          @click="selectSubcategory('makeup', 'Face Palette')"
                        >
                          Face Palette
                        </button>
                        <button
                          type="button"
                          class="subcategory-item"
                          :class="{ active: selectedSubcategory === 'Skin Tint' }"
                          @click="selectSubcategory('makeup', 'Skin Tint')"
                        >
                          Skin Tint
                        </button>
                        <button
                          type="button"
                          class="subcategory-item"
                          :class="{ active: selectedSubcategory === 'Concealer' }"
                          @click="selectSubcategory('makeup', 'Concealer')"
                        >
                          Concealer
                        </button>
                        <button
                          type="button"
                          class="subcategory-item"
                          :class="{ active: selectedSubcategory === 'Foundation' }"
                          @click="selectSubcategory('makeup', 'Foundation')"
                        >
                          Foundation
                        </button>
                        <button
                          type="button"
                          class="subcategory-item"
                          :class="{ active: selectedSubcategory === 'Two Way Cake' }"
                          @click="selectSubcategory('makeup', 'Two Way Cake')"
                        >
                          Two Way Cake
                        </button>
                        <button
                          type="button"
                          class="subcategory-item"
                          :class="{ active: selectedSubcategory === 'Loose Powder' }"
                          @click="selectSubcategory('makeup', 'Loose Powder')"
                        >
                          Loose Powder
                        </button>
                        <button
                          type="button"
                          class="subcategory-item"
                          :class="{ active: selectedSubcategory === 'Blush On' }"
                          @click="selectSubcategory('makeup', 'Blush On')"
                        >
                          Blush On
                        </button>
                      </div>
                    </div>

                    <!-- Group 3: LIP (Gambar 2: Lipstick, Lip Cream, Lip Tint, Lip Balm) -->
                    <div class="subcategory-group">
                      <div class="group-header">LIP</div>
                      <div class="group-items">
                        <button
                          type="button"
                          class="subcategory-item"
                          :class="{ active: selectedSubcategory === 'Lipstick' }"
                          @click="selectSubcategory('makeup', 'Lipstick')"
                        >
                          Lipstick
                        </button>
                        <button
                          type="button"
                          class="subcategory-item"
                          :class="{ active: selectedSubcategory === 'Lip Cream' }"
                          @click="selectSubcategory('makeup', 'Lip Cream')"
                        >
                          Lip Cream
                        </button>
                        <button
                          type="button"
                          class="subcategory-item"
                          :class="{ active: selectedSubcategory === 'Lip Tint' }"
                          @click="selectSubcategory('makeup', 'Lip Tint')"
                        >
                          Lip Tint
                        </button>
                        <button
                          type="button"
                          class="subcategory-item"
                          :class="{ active: selectedSubcategory === 'Lip Balm' }"
                          @click="selectSubcategory('makeup', 'Lip Balm')"
                        >
                          Lip Balm
                        </button>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- 2. SKINCARE -->
                <div class="accordion-item" :class="{ open: openCategories.includes('skincare') }">
                  <div
                    class="accordion-header"
                    :class="{ active: selectedCategory === 'skincare' }"
                    @click="toggleCategoryAccordion('skincare')"
                  >
                    <span class="category-name-text">Skincare</span>
                    <svg
                      class="accordion-chevron"
                      width="16"
                      height="16"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="2"
                      viewBox="0 0 24 24"
                    >
                      <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                    </svg>
                  </div>
                  <div v-show="openCategories.includes('skincare')" class="accordion-body">
                    <button
                      type="button"
                      class="subcategory-item all-sub-item"
                      :class="{ active: selectedCategory === 'skincare' && !selectedSubcategory }"
                      @click="selectCategory('skincare')"
                    >
                      <span>{{ t('allSkincare') }}</span>
                    </button>
                    <div class="group-items">
                      <button
                        type="button"
                        class="subcategory-item"
                        :class="{ active: selectedSubcategory === 'Cleanser' }"
                        @click="selectSubcategory('skincare', 'Cleanser')"
                      >
                        Cleanser
                      </button>
                      <button
                        type="button"
                        class="subcategory-item"
                        :class="{ active: selectedSubcategory === 'Toner & Essence' }"
                        @click="selectSubcategory('skincare', 'Toner & Essence')"
                      >
                        Toner &amp; Essence
                      </button>
                      <button
                        type="button"
                        class="subcategory-item"
                        :class="{ active: selectedSubcategory === 'Serum & Ampoule' }"
                        @click="selectSubcategory('skincare', 'Serum & Ampoule')"
                      >
                        Serum &amp; Ampoule
                      </button>
                      <button
                        type="button"
                        class="subcategory-item"
                        :class="{ active: selectedSubcategory === 'Moisturizer' }"
                        @click="selectSubcategory('skincare', 'Moisturizer')"
                      >
                        Moisturizer
                      </button>
                      <button
                        type="button"
                        class="subcategory-item"
                        :class="{ active: selectedSubcategory === 'Sunscreen' }"
                        @click="selectSubcategory('skincare', 'Sunscreen')"
                      >
                        Sunscreen
                      </button>
                      <button
                        type="button"
                        class="subcategory-item"
                        :class="{ active: selectedSubcategory === 'Face Mask' }"
                        @click="selectSubcategory('skincare', 'Face Mask')"
                      >
                        Face Mask
                      </button>
                    </div>
                  </div>
                </div>

                <!-- 3. PERAWATAN TUBUH -->
                <div class="accordion-item" :class="{ open: openCategories.includes('body-care') }">
                  <div
                    class="accordion-header"
                    :class="{ active: selectedCategory === 'body-care' }"
                    @click="toggleCategoryAccordion('body-care')"
                  >
                    <span class="category-name-text">{{ t('allBodyCare') }}</span>
                    <svg
                      class="accordion-chevron"
                      width="16"
                      height="16"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="2"
                      viewBox="0 0 24 24"
                    >
                      <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                    </svg>
                  </div>
                  <div v-show="openCategories.includes('body-care')" class="accordion-body">
                    <button
                      type="button"
                      class="subcategory-item all-sub-item"
                      :class="{ active: selectedCategory === 'body-care' && !selectedSubcategory }"
                      @click="selectCategory('body-care')"
                    >
                      <span>{{ t('allBodyCare') }}</span>
                    </button>
                    <div class="group-items">
                      <button
                        type="button"
                        class="subcategory-item"
                        :class="{ active: selectedSubcategory === 'Body Wash' }"
                        @click="selectSubcategory('body-care', 'Body Wash')"
                      >
                        Body Wash
                      </button>
                      <button
                        type="button"
                        class="subcategory-item"
                        :class="{ active: selectedSubcategory === 'Body Lotion' }"
                        @click="selectSubcategory('body-care', 'Body Lotion')"
                      >
                        Body Lotion &amp; Serum
                      </button>
                      <button
                        type="button"
                        class="subcategory-item"
                        :class="{ active: selectedSubcategory === 'Body Scrub' }"
                        @click="selectSubcategory('body-care', 'Body Scrub')"
                      >
                        Body Scrub
                      </button>
                      <button
                        type="button"
                        class="subcategory-item"
                        :class="{ active: selectedSubcategory === 'Deodorant' }"
                        @click="selectSubcategory('body-care', 'Deodorant')"
                      >
                        Deodorant
                      </button>
                    </div>
                  </div>
                </div>

                <!-- 4. PERAWATAN RAMBUT -->
                <div class="accordion-item" :class="{ open: openCategories.includes('hair-care') }">
                  <div
                    class="accordion-header"
                    :class="{ active: selectedCategory === 'hair-care' }"
                    @click="toggleCategoryAccordion('hair-care')"
                  >
                    <span class="category-name-text">{{ t('allHairCare') }}</span>
                    <svg
                      class="accordion-chevron"
                      width="16"
                      height="16"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="2"
                      viewBox="0 0 24 24"
                    >
                      <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                    </svg>
                  </div>
                  <div v-show="openCategories.includes('hair-care')" class="accordion-body">
                    <button
                      type="button"
                      class="subcategory-item all-sub-item"
                      :class="{ active: selectedCategory === 'hair-care' && !selectedSubcategory }"
                      @click="selectCategory('hair-care')"
                    >
                      <span>{{ t('allHairCare') }}</span>
                    </button>
                    <div class="group-items">
                      <button
                        type="button"
                        class="subcategory-item"
                        :class="{ active: selectedSubcategory === 'Shampoo' }"
                        @click="selectSubcategory('hair-care', 'Shampoo')"
                      >
                        Shampoo
                      </button>
                      <button
                        type="button"
                        class="subcategory-item"
                        :class="{ active: selectedSubcategory === 'Conditioner' }"
                        @click="selectSubcategory('hair-care', 'Conditioner')"
                      >
                        Conditioner
                      </button>
                      <button
                        type="button"
                        class="subcategory-item"
                        :class="{ active: selectedSubcategory === 'Hair Mask' }"
                        @click="selectSubcategory('hair-care', 'Hair Mask')"
                      >
                        Hair Mask &amp; Treatment
                      </button>
                      <button
                        type="button"
                        class="subcategory-item"
                        :class="{ active: selectedSubcategory === 'Hair Serum' }"
                        @click="selectSubcategory('hair-care', 'Hair Serum')"
                      >
                        Hair Serum &amp; Oil
                      </button>
                    </div>
                  </div>
                </div>

              </div>
            </div>

            <!-- SECTION 3: Tipe Kulit (Ref Gambar 1) -->
            <div class="filter-section">
              <h3 class="filter-section-title">{{ t('skinTypeSection') }}</h3>
              <div class="skin-types-grid">
                <button
                  v-for="st in skinTypesList"
                  :key="st"
                  type="button"
                  class="skin-type-pill"
                  :class="{ active: selectedSkinTypes.includes(st) }"
                  @click="toggleSkinType(st)"
                >
                  {{ st }}
                </button>
              </div>
            </div>

            <!-- SECTION 4: Reset Filter Button (Ref Gambar 1: border pill with reload icon) -->
            <div class="filter-footer-action">
              <button
                type="button"
                class="btn-reset-filter"
                @click="resetAllFilters"
              >
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                </svg>
                <span>{{ t('resetFilterBtn') }}</span>
              </button>
            </div>

          </div>
        </aside>

        <!-- =================================================================
             RIGHT COLUMN: PRODUCTS CATALOG GRID
             ================================================================= -->
        <main class="products-catalog-content">

          <!-- Desktop Top Bar: Results Count, Active Filter Chips & Sort -->
          <div class="catalog-top-bar">
            <div class="top-bar-left">
              <span class="results-count-text">
                {{ t('showingText') }} <strong>{{ filteredProducts.length }}</strong> {{ t('productsText') }}
              </span>

              <!-- Active Filter Chips -->
              <div v-if="activeFilterChips.length > 0" class="active-chips-wrap">
                <div
                  v-for="chip in activeFilterChips"
                  :key="chip.key"
                  class="filter-chip"
                >
                  <span>{{ chip.label }}</span>
                  <button type="button" class="chip-remove-btn" @click="chip.clear">✕</button>
                </div>
                <button
                  type="button"
                  class="clear-all-chips-btn"
                  @click="resetAllFilters"
                >
                  {{ t('resetFilterBtn') }}
                </button>
              </div>
            </div>

            <div class="top-bar-right desktop-sort-wrap">
              <span class="sort-label">{{ t('sortByLabel') }}</span>
              <select v-model="sortBy" class="sort-select-input" aria-label="Urutkan produk">
                <option value="populer">{{ t('sortPopular') }}</option>
                <option value="terbaru">{{ t('sortNewest') }}</option>
                <option value="harga-rendah">{{ t('sortPriceLowHigh') }}</option>
                <option value="harga-tinggi">{{ t('sortPriceHighLow') }}</option>
                <option value="rating">{{ t('sortRating') }}</option>
              </select>
            </div>
          </div>

          <!-- Loading State -->
          <div v-if="isLoadingProducts" class="catalog-empty-state">
            <h3 class="empty-state-title">Memuat katalog produk...</h3>
          </div>

          <!-- Product Grid -->
          <div v-else-if="filteredProducts.length > 0" class="catalog-products-grid">
            <article
              v-for="product in filteredProducts"
              :key="product.id"
              class="catalog-product-card"
            >
              <!-- Media Box: Image + Discount Badge + Love/Favorite Heart -->
              <div class="card-media-box" @click="$emit('view-detail', product)">
                <span v-if="product.badge" class="card-badge-discount">{{ product.badge }}</span>

                <button
                  type="button"
                  class="card-love-btn"
                  :class="{ active: isFavorite(product.id) }"
                  :aria-label="isFavorite(product.id) ? 'Hapus favorit' : 'Tambah favorit'"
                  @click.stop="$emit('toggle-favorite', product)"
                >
                  <svg
                    width="18"
                    height="18"
                    :fill="isFavorite(product.id) ? '#F51487' : 'none'"
                    :stroke="isFavorite(product.id) ? '#F51487' : '#4B5563'"
                    stroke-width="2"
                    viewBox="0 0 24 24"
                  >
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                  </svg>
                </button>

                <img
                  :src="product.image"
                  :alt="product.name"
                  class="card-img"
                  loading="lazy"
                  @error="onImgError"
                />

                <span v-if="product.tagSub" class="card-category-subtag">
                  {{ product.tagSub }}
                </span>
              </div>

              <!-- Product Info Body -->
              <div class="card-info-box">
                <h3 class="card-product-title" @click="$emit('view-detail', product)">
                  {{ product.name }}
                </h3>

                <!-- Star Rating & Review Count -->
                <div class="card-rating-row">
                  <div class="stars-icon-group">
                    <span v-for="i in 5" :key="i" class="star-gold">★</span>
                  </div>
                  <span class="rating-num">{{ product.rating }}</span>
                  <span class="reviews-count">({{ product.reviews }})</span>
                </div>

                <!-- Price Row: Strikethrough Old Price + Pink Current Price -->
                <div class="card-price-row">
                  <span class="card-current-price">{{ product.priceFormatted }}</span>
                  <del v-if="product.oldPriceFormatted" class="card-old-price">{{ product.oldPriceFormatted }}</del>
                </div>

                <!-- Actions: Tambah ke Bag & Detail -->
                <div class="card-action-row">
                  <button
                    type="button"
                    class="btn-card-add-cart"
                    @click="$emit('add-to-cart', product)"
                  >
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z" />
                    </svg>
                    <span>{{ t('addToCart') }}</span>
                  </button>
                  <button
                    type="button"
                    class="btn-card-quick-view"
                    aria-label="Lihat detail produk"
                    @click="$emit('view-detail', product)"
                  >
                    Detail
                  </button>
                </div>
              </div>
            </article>
          </div>

          <!-- Empty State: No Products Match Filter -->
          <div v-else class="catalog-empty-state">
            <div class="empty-icon-circle">🔍</div>
            <h3 class="empty-state-title">{{ t('noProductFoundTitle') }}</h3>
            <p class="empty-state-desc">
              {{ t('noProductFoundDesc') }}
            </p>
            <button
              type="button"
              class="btn-primary"
              style="padding: 10px 24px; border-radius: 10px; font-size: 14px;"
              @click="resetAllFilters"
            >
              {{ t('resetAllFilterBtn') }}
            </button>
          </div>

        </main>
      </div>

    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue';
import { t } from '../i18n.js';

const props = defineProps({
  wishlistIds: {
    type: Array,
    default: () => [],
  },
  initialCategory: {
    type: String,
    default: 'all',
  },
  initialSubcategory: {
    type: String,
    default: null,
  },
});

const emit = defineEmits([
  'add-to-cart',
  'view-detail',
  'toggle-favorite',
  'back-to-home',
  'toast',
]);

// Filter reactive states
const searchKeyword = ref('');
const selectedCategory = ref(props.initialCategory || 'all');
const selectedSubcategory = ref(props.initialSubcategory || null);
const selectedSkinTypes = ref([]);
const sortBy = ref('populer');
const isMobileFilterOpen = ref(false);

// Accordion open states
const openCategories = ref(['makeup', 'skincare']);

const skinTypesList = [
  'Sensitif',
  'Kering',
  'Berminyak',
  'Normal',
  'Acne-Prone',
  'Kombinasi',
];

// Master Products List — Sinkron langsung dengan Database Admin (Produk & Katalog)
const allProducts = ref([]);
const isLoadingProducts = ref(true);

function normalizeCategorySlug(rawCat) {
  const c = (rawCat || '').toLowerCase().trim();
  if (c.includes('skin')) return 'skincare';
  if (c.includes('body')) return 'body-care';
  if (c.includes('hair')) return 'hair-care';
  return 'makeup';
}

function inferSubcategoryAndGroup(name, categorySlug, rawCat) {
  const n = (name || '').toLowerCase();
  if (n.includes('butterbalm') || n.includes('lip balm') || n.includes('multi balm') || n.includes('balm')) {
    return { subcategory: 'Lip Balm', group: 'LIP', tagSub: 'Lip Balm' };
  }
  if (n.includes('lip tint')) return { subcategory: 'Lip Tint', group: 'LIP', tagSub: 'Lip Tint' };
  if (n.includes('lip') || n.includes('velvet')) return { subcategory: 'Lip Cream', group: 'LIP', tagSub: 'Lip Cream' };
  if (n.includes('cushion')) return { subcategory: 'Cushion', group: 'FACE', tagSub: 'Cushion' };
  if (n.includes('foundation')) return { subcategory: 'Foundation', group: 'FACE', tagSub: 'Foundation' };
  if (n.includes('concealer')) return { subcategory: 'Concealer', group: 'FACE', tagSub: 'Concealer' };
  if (n.includes('blush')) return { subcategory: 'Blush On', group: 'FACE', tagSub: 'Blush On' };
  if (n.includes('powder')) return { subcategory: 'Loose Powder', group: 'FACE', tagSub: 'Loose Powder' };
  if (n.includes('cleanser') || n.includes('wash')) return { subcategory: 'Cleanser', group: 'DAILY CARE', tagSub: 'Cleanser' };
  if (n.includes('toner')) return { subcategory: 'Toner & Essence', group: 'DAILY CARE', tagSub: 'Toner' };
  if (n.includes('serum')) return { subcategory: 'Serum & Ampoule', group: 'DAILY CARE', tagSub: 'Serum' };
  if (n.includes('sunscreen') || n.includes('spf')) return { subcategory: 'Sunscreen', group: 'DAILY CARE', tagSub: 'Sunscreen' };
  if (n.includes('mask')) return { subcategory: 'Face Mask', group: 'DAILY CARE', tagSub: 'Face Mask' };
  if (n.includes('cream') || n.includes('barrier') || n.includes('moisturizer') || n.includes('gel')) {
    return { subcategory: 'Moisturizer', group: 'DAILY CARE', tagSub: 'Moisturizer' };
  }
  const fallbackLabel = rawCat || (categorySlug === 'skincare' ? 'Skincare' : 'Makeup');
  return { subcategory: fallbackLabel, group: categorySlug.toUpperCase(), tagSub: fallbackLabel };
}

function parseSkinTypes(rawSkinType) {
  const s = (rawSkinType || '').toLowerCase();
  if (!s || s.includes('semua') || s.includes('all')) {
    return [...skinTypesList];
  }
  const matched = skinTypesList.filter((st) => s.includes(st.toLowerCase()));
  return matched.length > 0 ? matched : [...skinTypesList];
}

function mapDbProduct(p) {
  const categorySlug = normalizeCategorySlug(p.category || p.kategori_produk);
  const { subcategory, group, tagSub } = inferSubcategoryAndGroup(
    p.name || p.nama_barang,
    categorySlug,
    p.category || p.kategori_produk
  );
  const normalPrice = Number(p.normalPrice || p.harga_normal || 0);
  const discountPrice = Number(p.discountPrice || p.harga_promo || normalPrice);
  const hasDiscount = normalPrice > discountPrice && discountPrice > 0;
  const discountPct = hasDiscount ? Math.round(((normalPrice - discountPrice) / normalPrice) * 100) : 0;
  const mainImg = p.image || p.gambar_produk_1 || '/images/product-butterbalm-duo.jpg';

  return {
    id: p.id,
    id_barang: p.id_barang || p.id,
    sku: p.sku || '',
    category: categorySlug,
    categoryLabel: p.category || p.kategori_produk || 'Makeup',
    group,
    subcategory,
    tagSub,
    brand: 'KOAFY',
    volume: p.stock ? `Stok ${p.stock}` : '',
    name: p.name || p.nama_barang || 'Produk Koafy',
    rating: '4.9',
    reviews: 95 + ((Number(p.id) || 1) * 37) % 180,
    badge: discountPct > 0 ? `-${discountPct}%` : '',
    price: discountPrice,
    priceFormatted: p.discountPriceFormatted || `Rp ${discountPrice.toLocaleString('id-ID')}`,
    oldPriceFormatted: hasDiscount ? (p.normalPriceFormatted || `Rp ${normalPrice.toLocaleString('id-ID')}`) : '',
    stock: Number(p.stock ?? 0),
    image: mainImg,
    images: Array.isArray(p.images) && p.images.length > 0 ? p.images : [mainImg],
    shades: Array.isArray(p.shades) ? p.shades : [],
    description: p.description || p.deskripsi_barang || '',
    ingredients: p.ingredients || p.kandungan_ingredients || '',
    benefits: p.benefits || p.manfaat_utama || '',
    howToUse: p.howToUse || p.cara_pakai || '',
    skinType: p.skinType || p.rekomendasi_tipe_kulit || 'Semua Jenis Kulit',
    skinTypes: parseSkinTypes(p.skinType || p.rekomendasi_tipe_kulit),
    isPopular: true,
    isNew: true,
  };
}

function onImgError(e) {
  if (e?.target && !e.target.dataset.fallbackApplied) {
    e.target.dataset.fallbackApplied = '1';
    e.target.src = '/images/product-butterbalm-duo.jpg';
  }
}

async function fetchCatalogProducts() {
  isLoadingProducts.value = true;
  try {
    const res = await fetch('/api/products?status=active', {
      headers: { Accept: 'application/json' },
    });
    const data = await res.json();
    if (res.ok && data.success && Array.isArray(data.products)) {
      allProducts.value = data.products.map(mapDbProduct);
    }
  } catch (e) {
    console.warn('Gagal memuat daftar produk dari database:', e);
  } finally {
    isLoadingProducts.value = false;
  }
}

onMounted(() => {
  fetchCatalogProducts();
});

// Header Title dynamic computation
const currentHeaderTitle = computed(() => {
  if (selectedSubcategory.value) {
    return `${selectedSubcategory.value} Koafy`;
  }
  if (selectedCategory.value === 'makeup') return t('allMakeup');
  if (selectedCategory.value === 'skincare') return t('allSkincare');
  if (selectedCategory.value === 'body-care') return t('allBodyCare');
  if (selectedCategory.value === 'hair-care') return t('allHairCare');
  return t('catalogBannerTitle');
});

// Category Names lookup
function getCategoryName(catId) {
  const map = {
    makeup: 'Makeup',
    skincare: 'Skincare',
    'body-care': t('allBodyCare'),
    'hair-care': t('allHairCare'),
  };
  return map[catId] || catId;
}

// Check favorite status
function isFavorite(productId) {
  return props.wishlistIds.includes(productId);
}

// Navigation helpers
function goHome() {
  emit('back-to-home');
}

// Accordion toggle
function toggleCategoryAccordion(catId) {
  const idx = openCategories.value.indexOf(catId);
  if (idx > -1) {
    openCategories.value.splice(idx, 1);
  } else {
    openCategories.value.push(catId);
  }
}

// Select main category
function selectCategory(catId) {
  selectedCategory.value = catId;
  selectedSubcategory.value = null;
  if (catId !== 'all' && !openCategories.value.includes(catId)) {
    openCategories.value.push(catId);
  }
  emit('toast', `Kategori dipilih: ${catId === 'all' ? 'Semua Kategori' : getCategoryName(catId)}`);
}

// Select subcategory
function selectSubcategory(catId, subName) {
  selectedCategory.value = catId;
  selectedSubcategory.value = subName;
  if (!openCategories.value.includes(catId)) {
    openCategories.value.push(catId);
  }
  isMobileFilterOpen.value = false;
  emit('toast', `Filter subkategori: ${subName}`);
}

// Skin type toggle
function toggleSkinType(st) {
  const idx = selectedSkinTypes.value.indexOf(st);
  if (idx > -1) {
    selectedSkinTypes.value.splice(idx, 1);
  } else {
    selectedSkinTypes.value.push(st);
  }
}

// Reset filters
function resetAllFilters() {
  searchKeyword.value = '';
  selectedCategory.value = 'all';
  selectedSubcategory.value = null;
  selectedSkinTypes.value = [];
  sortBy.value = 'populer';
  isMobileFilterOpen.value = false;
  emit('toast', 'Filter berhasil di-reset ke Semua Kategori');
}

// Active filters count
const activeFilterCount = computed(() => {
  let count = 0;
  if (searchKeyword.value.trim()) count++;
  if (selectedCategory.value !== 'all') count++;
  if (selectedSubcategory.value) count++;
  count += selectedSkinTypes.value.length;
  return count;
});

// Active Filter Chips
const activeFilterChips = computed(() => {
  const chips = [];
  if (searchKeyword.value.trim()) {
    chips.push({
      key: 'search',
      label: `"${searchKeyword.value.trim()}"`,
      clear: () => (searchKeyword.value = ''),
    });
  }
  if (selectedCategory.value !== 'all') {
    chips.push({
      key: 'cat',
      label: getCategoryName(selectedCategory.value),
      clear: () => {
        selectedCategory.value = 'all';
        selectedSubcategory.value = null;
      },
    });
  }
  if (selectedSubcategory.value) {
    chips.push({
      key: 'subcat',
      label: selectedSubcategory.value,
      clear: () => (selectedSubcategory.value = null),
    });
  }
  selectedSkinTypes.value.forEach((st) => {
    chips.push({
      key: `st-${st}`,
      label: `Kulit: ${st}`,
      clear: () => toggleSkinType(st),
    });
  });
  return chips;
});

// Filter & Sort Logic
const filteredProducts = computed(() => {
  let result = [...allProducts.value];

  // 1. Keyword search
  const q = searchKeyword.value.trim().toLowerCase();
  if (q) {
    result = result.filter(
      (p) =>
        p.name.toLowerCase().includes(q) ||
        p.brand.toLowerCase().includes(q) ||
        (p.subcategory && p.subcategory.toLowerCase().includes(q)) ||
        (p.group && p.group.toLowerCase().includes(q)) ||
        (p.tagSub && p.tagSub.toLowerCase().includes(q))
    );
  }

  // 2. Category filter
  if (selectedCategory.value !== 'all') {
    result = result.filter((p) => p.category === selectedCategory.value);
  }

  // 3. Subcategory filter
  if (selectedSubcategory.value) {
    const subLower = selectedSubcategory.value.toLowerCase();
    result = result.filter(
      (p) =>
        p.subcategory.toLowerCase() === subLower ||
        (p.tagSub && p.tagSub.toLowerCase().includes(subLower))
    );
  }

  // 4. Skin Type filter (any match)
  if (selectedSkinTypes.value.length > 0) {
    result = result.filter((p) => {
      if (!p.skinTypes || p.skinTypes.length === 0) return true;
      return selectedSkinTypes.value.some((st) => p.skinTypes.includes(st));
    });
  }

  // 5. Sorting
  if (sortBy.value === 'harga-rendah') {
    result.sort((a, b) => a.price - b.price);
  } else if (sortBy.value === 'harga-tinggi') {
    result.sort((a, b) => b.price - a.price);
  } else if (sortBy.value === 'rating') {
    result.sort((a, b) => parseFloat(b.rating) - parseFloat(a.rating));
  } else if (sortBy.value === 'terbaru') {
    result.sort((a, b) => (b.isNew ? 1 : 0) - (a.isNew ? 1 : 0));
  } else {
    // Populer
    result.sort((a, b) => b.reviews - a.reviews);
  }

  return result;
});

// Handle prop changes (e.g. if navigated with initialCategory)
watch(
  () => props.initialCategory,
  (val) => {
    if (val) {
      // Map category ID from category strip (e.g. cushion, cleanser, lipbam, liquid-pondation)
      if (val === 'cushion') {
        selectedCategory.value = 'makeup';
        selectedSubcategory.value = 'Cushion';
      } else if (val === 'liquid-pondation') {
        selectedCategory.value = 'makeup';
        selectedSubcategory.value = 'Foundation';
      } else if (val === 'serum-conseler') {
        selectedCategory.value = 'makeup';
        selectedSubcategory.value = 'Concealer';
      } else if (val === 'lipbam') {
        selectedCategory.value = 'makeup';
        selectedSubcategory.value = 'Lip Balm';
      } else if (val === 'cleanser') {
        selectedCategory.value = 'skincare';
        selectedSubcategory.value = 'Cleanser';
      } else if (val === 'masker') {
        selectedCategory.value = 'skincare';
        selectedSubcategory.value = 'Face Mask';
      } else {
        selectedCategory.value = val;
      }
    }
  },
  { immediate: true }
);

watch(
  () => props.initialSubcategory,
  (val) => {
    if (val) {
      selectedSubcategory.value = val;
    }
  },
  { immediate: true }
);
</script>
