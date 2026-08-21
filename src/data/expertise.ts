// Expertise - the domains in which ZZIIPPEE has capability.
// Distinct from /services: this is "where we are deep", not "what you buy".
// Provisional copy - confirm and rewrite before publishing. See SPEC.md §3.3 / §8.

export type Delivery = 'online' | 'onsite'

export interface Expertise {
  id: string
  title: string
  summary: string
  delivery: Delivery[]
}

export const expertise: Expertise[] = [
  {
    id: 'grc',
    title: 'Governance, Risk & Compliance',
    summary:
      'NIST, ISO 27001, PCI-DSS, Privacy Act, Cyber Security Act, Essential 8, and High Security Protection - governance, risk, and compliance across regulated environments.',
    delivery: ['online', 'onsite'],
  },
  {
    id: 'architecture',
    title: 'Security Architecture',
    summary: 'Enterprise security architecture, SaaS/on-prem/cloud transformation, and multi-cloud design.',
    delivery: ['online', 'onsite'],
  },
  {
    id: 'cloud',
    title: 'Cloud Security',
    summary: 'AWS, Azure, and GCP - hybrid multi-cloud security posture and controls.',
    delivery: ['online', 'onsite'],
  },
  {
    id: 'appsec',
    title: 'Application Security / Secure SDLC',
    summary: 'DevSecOps, CI/CD security, threat modeling, and secure-by-design development.',
    delivery: ['online', 'onsite'],
  },
  {
    id: 'ai-security',
    title: 'AI Security & Governance',
    summary:
      'AI governance frameworks, AI risk assessments, secure AI architecture, AI threat modelling, responsible AI controls, and AI security training.',
    delivery: ['online', 'onsite'],
  },
  {
    id: 'leadership',
    title: 'Cybersecurity Leadership',
    summary: 'Security program delivery and roadmaps, board-level advisory, and security as a business enabler.',
    delivery: ['online', 'onsite'],
  },
]
