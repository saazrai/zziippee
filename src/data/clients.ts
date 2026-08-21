// Clients for the Experience strip.
//
// Production rendering MUST require the approval flags - delivering a training
// engagement does not imply permission to display an organization's logo or
// reference it as a client. See SPEC.md §8 / §3.5.
//
// Provisional placeholder entries. Confirm and replace with approved clients.

export interface Client {
  name: string
  logo?: string
  logoApproved: boolean
  publicReferenceApproved: boolean
}

export const clients: Client[] = [
  // Example placeholder - set logoApproved and publicReferenceApproved to true
  // only after explicit permission. Until then, production renders nothing.
  // { name: 'Example Org', logo: '/clients/example.svg', logoApproved: true, publicReferenceApproved: true },
]

// Publicly displayed only when both flags are true.
export const displayableClients = clients.filter((c) => c.logoApproved && c.publicReferenceApproved)
