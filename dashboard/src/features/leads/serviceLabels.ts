// Mirrors the quote form plugin: the project brief's choices (ProjectBrief.php), the offers in catalog.json, and
// the keys of services no longer offered, so older leads stay readable.
const serviceLabels: Partial<Record<string, string>> = {
  systems_crm: 'Systems and CRMs',
  automation_ai: 'Automations and AI',
  integrations: 'Integrations',
  websites: 'Websites and web apps',
  dashboards: 'Dashboards and reporting',
  solution_design: 'Solution design',
  other: 'Something else',
  starter: 'Starter website',
  main: 'Main website',
  lead: 'Lead system',
  automation: 'One automation',
  care: 'Monthly care',
  custom: 'Custom project',
  lead_system: 'Full lead-to-CRM system',
  supabase_app: 'React + Supabase web app',
  wordpress_plugin: 'Custom WordPress plugin',
  rescue: 'App rescue or security audit',
}

const timelineLabels: Partial<Record<string, string>> = {
  standard: 'No rush',
  rush: 'As soon as possible',
}

// Mirrors the leads.budget check constraint. Only briefs sent before the brief dropped its budget question have one.
const budgetLabels: Partial<Record<string, string>> = {
  under_1k: 'Under $1k',
  '1k_to_3k': '$1k to $3k',
  '3k_to_10k': '$3k to $10k',
  over_10k: '$10k+',
  not_sure: 'Not sure yet',
}

// Unknown keys are shown as they are, so a service added in WordPress still appears.
export function getServiceLabel(serviceKey: string): string {
  return serviceLabels[serviceKey] ?? serviceKey
}

export function getTimelineLabel(timeline: string): string {
  return timelineLabels[timeline] ?? timeline
}

export function getBudgetLabel(budget: string): string {
  return budgetLabels[budget] ?? budget
}
