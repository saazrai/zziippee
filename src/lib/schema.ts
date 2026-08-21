// Structured data (JSON-LD) helpers. See SPEC.md §9.

export interface OrganizationSchema {
  name: string
  url: string
  logo?: string
  sameAs?: string[]
}

export function organizationSchema(org: OrganizationSchema): string {
  return JSON.stringify({
    '@context': 'https://schema.org',
    '@type': 'Organization',
    name: org.name,
    url: org.url,
    ...(org.logo ? { logo: org.logo } : {}),
    ...(org.sameAs ? { sameAs: org.sameAs } : {}),
  })
}

export function websiteSchema(url: string): string {
  return JSON.stringify({
    '@context': 'https://schema.org',
    '@type': 'WebSite',
    url,
    potentialAction: {
      '@type': 'SearchAction',
      'query-input': 'required name=query',
      target: `${url.replace(/\/$/, '')}/?q={query}`,
    },
  })
}

export function serviceSchema(url: string, name: string, description: string): string {
  return JSON.stringify({
    '@context': 'https://schema.org',
    '@type': 'Service',
    name,
    description,
    provider: {
      '@type': 'Organization',
      name,
      url,
    },
    areaServed: {
      '@type': 'Place',
      address: {
        '@type': 'PostalAddress',
        addressCountry: 'AU',
      },
    },
  })
}

export function breadcrumbSchema(items: { name: string; url: string }[]): string {
  const itemListElement = items.map((item, index) => ({
    '@id': `${item.url.replace(/\/$/, '')}/#item${index + 1}`,
    order: index + 1,
    item: item.url,
  }))
  return JSON.stringify({
    '@context': 'https://schema.org',
    '@type': 'BreadcrumbList',
    itemListElement,
  })
}
