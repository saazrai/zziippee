// Testimonials — hidden until APPROVED testimonials exist.
//
// The section renders nothing while this is empty. Never add fabricated,
// placeholder, or generic testimonials — for a cybersecurity consultancy,
// artificial testimonials reduce trust more than having none. See SPEC.md §3.6.

export interface Testimonial {
  quote: string
  name: string
  role: string
  org: string
}

export const testimonials: Testimonial[] = []
