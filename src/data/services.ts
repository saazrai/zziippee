// Services - what clients can engage ZZIIPPEE to do.
// Provisional copy derived from Saaz Rai's resume (for reference only).
// Confirm, trim, and rewrite before publishing. See SPEC.md §3.2 / §8.

export type Delivery = 'online' | 'onsite'

export interface Service {
  id: string
  title: string
  summary: string
  description: string
  delivery: Delivery[]
  cta: string
}

export const services: Service[] = [
  {
    id: 'advisory',
    title: 'Advisory & Consulting',
    summary: 'Security program strategy, board-level advisory, and regulatory guidance.',
    description:
      'Ongoing security advisory, program strategy, and roadmaps that align security investment with business risk. We work with leadership to translate frameworks into decisions.',
    delivery: ['online', 'onsite'],
    cta: 'Book a consultation',
  },
  {
    id: 'assessments',
    title: 'Assessments & Reviews',
    summary: 'Gap analysis, control assessments, and cyber resilience reviews.',
    description:
      'Structured assessments that surface gaps, prioritize remediation, and validate architecture and posture - including AI risk assessment.',
    delivery: ['online', 'onsite'],
    cta: 'Book a consultation',
  },
  {
    id: 'corporate-training',
    title: 'Corporate Training',
    summary: 'Enterprise upskilling, role-based training, and executive workshops.',
    description:
      'Scalable training that lifts security capability across an organization, delivered online or onsite and supported by SaazAcademy.',
    delivery: ['online', 'onsite'],
    cta: 'Book a consultation',
  },
  {
    id: 'workshops',
    title: 'Workshops',
    summary: 'Hands-on technical and governance workshops.',
    description:
      'Focused, practical sessions - from secure SDLC and cloud security to AI governance - built around your stack and your team.',
    delivery: ['online', 'onsite'],
    cta: 'Book a consultation',
  },
  {
    id: 'awareness',
    title: 'Security Awareness Programs',
    summary: 'Organization-wide awareness programs.',
    description:
      'Sustainable awareness programs that change behavior, not just tick a box - tailored to your risk profile and regulatory obligations.',
    delivery: ['online', 'onsite'],
    cta: 'Book a consultation',
  },
]
