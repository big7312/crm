# UI/UX Contract

Integration administration should expose:

- connection status;
- authentication state;
- last successful sync;
- last error;
- mapping status;
- failed jobs;
- reconciliation issues;
- retry/reprocess actions.

Use guided setup:

Choose provider
-> Authenticate
-> Select capabilities
-> Map objects/fields
-> Validate
-> Test
-> Activate

Never expose raw secrets after storage.
