# F1 Invitation Flow Foundation

F1.7 adds the backend invitation lifecycle foundation.

This step is provider-independent: it uses Laravel Mail and the configured local/log/array mailer. No production email provider is introduced in F1.

## Scope

F1.7 implements:

- tenant admin invitation creation;
- optional role assignment at invitation time;
- invitation email delivery through Laravel Mail;
- opaque invitation tokens;
- token hash persistence;
- public invitation acceptance endpoint;
- invitation cancellation;
- expiry handling;
- tenant membership activation on accept;
- role assignment on accept.

## Endpoints

```text
POST /api/v1/admin/invitations
DELETE /api/v1/admin/invitations/{invitationId}
POST /api/v1/invitations/accept
```

Admin routes require:

- authentication;
- tenant context;
- active tenant membership;
- server-side permission checks.

Required abilities:

| Endpoint | Ability |
|---|---|
| `POST /api/v1/admin/invitations` | `admin.users.invite` |
| `DELETE /api/v1/admin/invitations/{invitationId}` | `admin.invitations.manage` |

The accept endpoint is public because the invitation token is the bearer secret.

## Token Policy

Invitation tokens are opaque random strings.

Only `token_hash` is stored in the database:

```text
sha256(token)
```

The API never returns `token_hash`.

In non-production environments, the create endpoint returns `meta.accept_token` to support local development and automated tests. Production responses return `null` there; delivery happens through email.

## Role Assignment

Invitations may include role IDs.

F1.7 validates that every role:

- exists in the current tenant;
- is active.

`invitation_role` includes `tenant_id` and database constraints so role assignments cannot cross tenants.

On accept, invitation roles are copied into `tenant_user_roles`.

## Accept Behavior

Accepting an invitation:

- rejects invalid tokens;
- rejects cancelled invitations;
- marks expired invitations as `expired`;
- creates a user if the email does not exist;
- links an existing user with the same email when present;
- creates or reactivates tenant membership as `active`;
- assigns invitation roles;
- marks the invitation as `accepted`.

New users must provide:

- `name`;
- `password`;
- `password_confirmation`.

## Out of Scope

F1.7 does not implement:

- invitation UI;
- resend invitation;
- invitation audit/event emission;
- production mail provider setup;
- MFA/SSO;
- custom invitation templates;
- administrator-facing role picker UI.

Audit and Business Event Ledger integration for organization changes belongs to F1.12.

## Tests

`InvitationFlowFoundationTest` verifies:

- tenant admins can create invitations with tenant roles;
- cross-tenant roles cannot be assigned;
- accept creates membership and role assignments;
- cancelled invitations cannot be accepted;
- expired invitations cannot be accepted;
- invitation emails are sent through Laravel Mail.
