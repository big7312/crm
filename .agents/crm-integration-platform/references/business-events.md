# Integration Business Events

Suggested events:

- IntegrationConnectionCreated
- IntegrationConnected
- IntegrationDisconnected
- IntegrationAuthenticationExpired
- IntegrationSyncStarted
- IntegrationSyncCompleted
- IntegrationSyncFailed
- ExternalRecordLinked
- ExternalRecordUnlinked
- WebhookReceived
- WebhookProcessingFailed
- IntegrationMappingChanged
- ReconciliationIssueDetected
- ReconciliationIssueResolved

Provider-specific technical logs may be more granular.

Use the CRM Business Event Ledger only for meaningful business/platform events,
not every debug log line.
