import { computed } from 'vue'

interface CardProfile {
  name: string
  title: string | null
  description: string | null
  phone: string | null
  email: string | null
  location: string | null
  portfolio_url: string | null
  photo_url: string | null
}

interface CardLink {
  name: string
  icon: string
  url: string
}

interface CardShowcase {
  label: string
  url: string
}

interface CardBadge {
  image_url: string
  url: string
}

interface CardResponse {
  profile: CardProfile
  showcase: CardShowcase | null
  links: CardLink[]
  badges: CardBadge[]
}

// Shown only if the Laravel API can't be reached.
const fallback: CardResponse = {
  profile: {
    name: 'Roger C. Perez Jr.',
    title: 'Full Stack Developer',
    description: 'Building modern web experiences with clean design and powerful functionality.',
    phone: '+639662415379',
    email: 'rogerjrperez286@gmail.com',
    location: 'Philippines',
    portfolio_url: 'https://perez-portfolio.free.nf/',
    photo_url: null,
  },
  showcase: null,
  links: [],
  badges: [],
}

export async function useBusinessCard() {
  const { public: { apiBase } } = useRuntimeConfig()

  const { data, status } = await useFetch<CardResponse>(`${apiBase}/api/card`, {
    key: 'business-card',
    // Fetch in the browser so admin changes show live, even on the static (nuxt generate) build.
    server: false,
    // Don't leave visitors on the loader forever if the backend is slow/down.
    timeout: 10000,
  })

  // True until the backend answers (or fails). The page shows a loader meanwhile.
  const loading = computed(() => status.value === 'idle' || status.value === 'pending')

  // Fallback is only used if the backend request failed.
  const card = computed(() => data.value ?? fallback)

  const profile = computed(() => {
    const p = card.value.profile
    return {
      name: p.name,
      title: p.title ?? '',
      description: p.description ?? '',
      phone: p.phone ?? '',
      email: p.email ?? '',
      location: p.location ?? '',
      portfolio: p.portfolio_url ?? '',
      photo: p.photo_url || '/images/profile.png',
    }
  })

  const socialLinks = computed(() => card.value.links)

  const showcase = computed(() => card.value.showcase ?? null)

  const badges = computed(() => card.value.badges ?? [])

  const icon = (name: string) => `/images/icons/${name}.png`

  const formattedPhone = computed(() =>
    profile.value.phone.replace(/^(\+63)(\d{3})(\d{3})(\d{4})$/, '$1 $2 $3 $4')
  )

  function escapeVCard(value: string) {
    return value
      .replace(/\\/g, '\\\\')
      .replace(/\r?\n/g, '\\n')
      .replace(/,/g, '\\,')
      .replace(/;/g, '\\;')
  }

  // "Roger C. Perez Jr." -> family "Perez", given "Roger C.", suffix "Jr."
  function vCardName(fullName: string) {
    const parts = fullName.trim().split(/\s+/)
    const suffix = /^(jr|sr|ii|iii|iv)\.?$/i.test(parts.at(-1) ?? '') && parts.length > 2 ? parts.pop()! : ''
    const family = parts.length > 1 ? parts.pop()! : ''
    const given = parts.join(' ')
    return [family, given, '', '', suffix].map(escapeVCard).join(';')
  }

  function saveContact() {
    const p = profile.value
    const vcard = [
      'BEGIN:VCARD',
      'VERSION:3.0',
      `N:${vCardName(p.name)}`,
      `FN:${escapeVCard(p.name)}`,
      p.title && `TITLE:${escapeVCard(p.title)}`,
      p.phone && `TEL;TYPE=CELL:${p.phone}`,
      p.email && `EMAIL;TYPE=INTERNET:${p.email}`,
      p.portfolio && `URL:${p.portfolio}`,
      'END:VCARD',
    ].filter(Boolean).join('\r\n') + '\r\n'

    const blob = new Blob([vcard], { type: 'text/vcard;charset=utf-8' })
    const url = URL.createObjectURL(blob)
    const link = document.createElement('a')

    link.href = url
    link.download = `${p.name.replace(/[^\w]+/g, '-').replace(/^-|-$/g, '') || 'contact'}.vcf`
    document.body.appendChild(link)
    link.click()
    link.remove()

    setTimeout(() => URL.revokeObjectURL(url), 1000)
  }

  async function shareProfile() {
    const data = {
      url: window.location.href,
    }

    if (navigator.share) {
      try {
        await navigator.share(data)
        return
      } catch (error) {
        if (error instanceof Error && error.name === 'AbortError') return
      }
    }

    try {
      await navigator.clipboard.writeText(data.url)
      alert('Profile link copied!')
    } catch {
      window.prompt('Copy your profile link:', data.url)
    }
  }

  return {
    loading,
    profile,
    socialLinks,
    showcase,
    badges,
    icon,
    formattedPhone,
    saveContact,
    shareProfile,
  }
}
