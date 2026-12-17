
<script setup lang="ts">
import { QrcodeSvg } from 'qrcode.vue'

const {
  loading, profile, socialLinks, showcase, badges, icon, formattedPhone,
  saveContact, shareProfile,
} = await useBusinessCard()

const pageUrl = 'https://my-nfc.page.gd/'
const showQrCode = ref(false)

useSeoMeta({
  title: () => `${profile.value.name} | Digital Business Card`,
  description: () => profile.value.description,
})
</script>

<template>
  <main class="page">
    <!-- Wait for the backend before showing the card -->
    <div v-if="loading" class="card-loader" role="status" aria-live="polite">
      <span class="card-loader-spinner" aria-hidden="true"></span>
      <span class="card-loader-text">Loading profile…</span>
    </div>

    <div v-else class="business-card">

      <!-- Scannable QR code for this profile URL -->
      <button
        type="button"
        class="qr-code-icon"
        title="Show QR code"
        aria-label="Show QR code for this profile"
        @click="showQrCode = true"
      >
        <QrcodeSvg :value="pageUrl" :size="34" level="M" :margin="1" />
      </button>

      <!-- Profile -->
      <section class="profile">
        <img :src="profile.photo" :alt="profile.name" class="profile-photo" />
        <h1>{{ profile.name }}</h1>
        <h2>{{ profile.title }}</h2>
        <p>{{ profile.description }}</p>
      </section>

      <!-- Actions -->
      <section class="actions" aria-label="Profile actions">
        <button type="button" class="save-button" @click="saveContact">
          <img :src="icon('user')" alt="" class="action-icon" />
          <span>Save Contact</span>
        </button>

        <button type="button" class="share-button" @click="shareProfile">
          <img :src="icon('share')" alt="" class="action-icon" />
          <span>Share Profile</span>
        </button>
      </section>

      <!-- Contact Information -->
      <section class="contact-card" aria-label="Contact information">
        <a v-if="profile.phone" :href="`tel:${profile.phone}`" class="contact-row">
          <img :src="icon('phone')" alt="" class="contact-icon" />
          <span class="contact-text">{{ formattedPhone }}</span>
          <img :src="icon('arrow')" alt="" class="arrow-icon" />
        </a>

        <a v-if="profile.email" :href="`mailto:${profile.email}`" class="contact-row">
          <img :src="icon('email')" alt="" class="contact-icon" />
          <span class="contact-text">{{ profile.email }}</span>
          <img :src="icon('arrow')" alt="" class="arrow-icon" />
        </a>

        <div v-if="profile.location" class="contact-row">
          <img :src="icon('location')" alt="" class="contact-icon" />
          <span class="contact-text">{{ profile.location }}</span>
          <span class="arrow-placeholder"></span>
        </div>
      </section>

      <!-- Social Media -->
      <section v-if="socialLinks.length" class="social-section">
        <h3>Connect with me</h3>

        <div class="social-links">
          <a
            v-for="social in socialLinks"
            :key="social.name"
            :href="social.url"
            target="_blank"
            rel="noopener noreferrer"
            class="social-item"
            :aria-label="social.name"
            :title="social.name"
          >
            <img :src="icon(social.icon)" :alt="social.name" class="social-icon" />
          </a>
        </div>
      </section>

      <!-- Portfolio -->
      <a
        v-if="profile.portfolio"
        :href="profile.portfolio"
        target="_blank"
        rel="noopener noreferrer"
        class="portfolio-button"
      >
        <img :src="icon('web')" alt="" class="portfolio-web-icon" />
        <span>Visit My Portfolio</span>
        <img :src="icon('arrow')" alt="" class="portfolio-arrow-icon" />
      </a>

      <!-- Showcase (e.g. TikTok) -->
      <a
        v-if="showcase"
        :href="showcase.url"
        target="_blank"
        rel="noopener noreferrer"
        class="portfolio-button showcase-button"
      >
        <img src="/images/icons/tiktok.svg" alt="" class="portfolio-web-icon" />
        <span>{{ showcase.label }}</span>
        <img :src="icon('arrow')" alt="" class="portfolio-arrow-icon" />
      </a>

      <!-- Badges -->
      <section v-if="badges.length" class="badge-section" aria-label="Badges">
        <h3>Badges</h3>
        <div class="badge-grid">
          <a
            v-for="(badge, i) in badges"
            :key="badge.url + i"
            :href="badge.url"
            target="_blank"
            rel="noopener noreferrer"
            class="badge-item"
            :title="badge.url"
          >
            <img :src="badge.image_url" :alt="`Badge ${i + 1}`" class="badge-image" loading="lazy" />
          </a>
        </div>
      </section>

    </div>

    <Teleport to="body">
      <div
        v-if="showQrCode"
        class="qr-modal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="qr-modal-title"
        @click.self="showQrCode = false"
        @keydown.esc="showQrCode = false"
      >
        <div class="qr-modal-card">
          <button
            type="button"
            class="qr-modal-close"
            aria-label="Close QR code"
            @click="showQrCode = false"
          >
            &times;
          </button>
          <h2 id="qr-modal-title">Scan to open my profile</h2>
          <div class="qr-modal-code">
            <QrcodeSvg :value="pageUrl" :size="230" level="M" :margin="2" />
          </div>
          <p>{{ pageUrl }}</p>
        </div>
      </div>
    </Teleport>
  </main>
</template>
