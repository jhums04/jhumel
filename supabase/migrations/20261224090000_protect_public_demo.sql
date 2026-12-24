-- The demo board is shared by everyone who opens it, so nothing a visitor types may be stored there. Moving a card
-- still works. These policies are restrictive: they narrow the existing ones and leave other organizations alone.
-- The nightly reset is not affected, because it runs as its owner.

create policy "Demo leads take no notes or emails"
on public.lead_activities
as restrictive
for insert
to authenticated, n8n_workflows
with check (
  not exists (
    select 1 from public.organizations
    where organizations.id = lead_activities.organization_id
      and organizations.is_demo
  )
);

create policy "Demo takes no submitted leads"
on public.leads
as restrictive
for insert
to n8n_workflows
with check (
  not exists (
    select 1 from public.organizations
    where organizations.id = leads.organization_id
      and organizations.is_demo
  )
);
