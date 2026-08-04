# Telephony Integration

## Provider abstraction

The CRM must not hard-code the domain directly to 3CX.

Define a provider interface such as:

- initiateCall()
- receiveEvent()
- normalizeStatus()
- resolveExternalCall()
- validateWebhook()
- optional getRecording() future
- optional getTranscript() future

3CX is the first adapter.

## Click-to-call

Initial mode is click-to-call.

Flow:

1. operator clicks Call;
2. backend validates eligibility and permissions;
3. Call Attempt is created;
4. telephony adapter initiates call;
5. external provider ID is stored;
6. asynchronous events update technical state;
7. operator supplies business outcome.

## Events

Support canonical events such as:

- call.initiated
- call.ringing
- call.answered
- call.busy
- call.no_answer
- call.failed
- call.ended

Provider webhook processing must be:

- authenticated where possible;
- idempotent;
- tenant-resolved safely;
- auditable;
- retry-safe.

## Future features

Keep extension points for:

- recording URL/reference;
- transcription;
- AI summary;
- sentiment;
- AI suggested outcome.

Do not require these for the Phase 1 data model.
