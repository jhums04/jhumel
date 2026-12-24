begin;
select plan(7);

-- Uses the seeded demo organization and demo user. As in n8n_workflows_role.test.sql, checks that need the n8n role
-- switch to it only inside their own block.

set local role authenticated;
set local request.jwt.claims to '{"sub": "dddddddd-dddd-dddd-dddd-dddddddddddd", "role": "authenticated"}';

select results_eq(
  'select distinct organization_id from public.leads',
  array['22222222-2222-2222-2222-222222222222'::uuid],
  'the demo user sees only demo leads'
);

select throws_ok(
  $$ insert into public.lead_activities (lead_id, organization_id, type, details, created_by)
     values ('30000000-0000-0000-0000-000000000001', '22222222-2222-2222-2222-222222222222', 'note',
             '{"text": "canary"}', 'dddddddd-dddd-dddd-dddd-dddddddddddd') $$,
  '42501',
  null,
  'a demo visitor cannot leave a note for other visitors'
);

select lives_ok(
  $$ update public.leads set stage = 'contacted' where id = '30000000-0000-0000-0000-000000000001' $$,
  'a demo visitor can still move a card'
);

select isnt_empty(
  $$ select 1 from public.lead_activities
     where lead_id = '30000000-0000-0000-0000-000000000001' and type = 'stage_changed' $$,
  'moving a demo card is still logged'
);

reset role;

select throws_ok(
  $test$do $role$ begin set role n8n_workflows; insert into public.leads (organization_id, external_id, full_name, email) select id, 'canary', 'Canary', 'canary@example.com' from public.organizations where is_demo; reset role; end $role$$test$,
  '42501',
  null,
  'lead intake cannot add a lead to the demo'
);

select throws_ok(
  $test$do $role$ begin set role n8n_workflows; insert into public.lead_activities (lead_id, organization_id, type, details) values ('30000000-0000-0000-0000-000000000001', '22222222-2222-2222-2222-222222222222', 'email_sent', '{"subject": "canary"}'); reset role; end $role$$test$,
  '42501',
  null,
  'send follow-up cannot store a visitor''s subject in the demo'
);

select lives_ok(
  'select public.reset_demo_data()',
  'the nightly reset still works'
);

select * from finish();
rollback;
