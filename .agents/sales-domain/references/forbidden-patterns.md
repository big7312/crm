# Forbidden Patterns

Do not:

- use Contact or Account status as a substitute for Opportunity;
- reuse a won/lost Opportunity for a genuinely new commercial initiative;
- assume one Opportunity per customer;
- auto-create Opportunity from every Appointment unless explicitly configured;
- mix Pipeline, Stage, Blueprint and Workflow into one concept;
- hard-code stage labels into analytics;
- update stage directly while bypassing transition rules;
- enforce stage-required fields only in frontend;
- overwrite expected value with quoted or closed value;
- store products as comma-separated text or boolean fields;
- store multiple product types as custom fields instead of lines;
- overwrite an issued Quote to create a revision;
- store Quote Lines only against mutable Quote when version fidelity is required;
- infer accepted Quote from whichever version is newest;
- silently mutate historical PDF content;
- store discount approval as only a boolean;
- permit unapproved discounts to bypass approval service;
- use only free-text loss reason;
- calculate historical stage duration from Opportunity `updated_at`;
- calculate historical forecast accuracy from current Opportunity state;
- model commission as one percentage field on Opportunity;
- overwrite paid commission entries during recalculation;
- flatten contract products into text;
- mutate original Contract to simulate a renewal;
- couple sales domain directly to FattureInCloud, ERP or signature provider;
- implement accounting/SDI logic inside this skill;
- leak cost, margin or commission fields outside permissions;
- calculate KPIs only from current record status.
