# AI Application Security Framework

**Purpose**: Defines security standards for applications that integrate AI APIs, build AI-powered features, or use agentic AI workflows.  
**Applies to**: All phases (cross-cutting concern). Enforced as blocking constraints when the project uses AI capabilities.

**Reference**: Based on "Security Considerations for AI-Assisted Application Development Lifecycle (AIDLC)" v1.0, June 2026.

---

## 1. AI API Integration Security

### Rule AI-SEC-01: API Key Management

**Rule**: All AI API keys MUST be managed through a secrets manager. No AI API keys in source code, frontend bundles, or environment files committed to version control.

**Requirements**:
- Separate API keys per environment (development, staging, production)
- Spending limits configured on AI API provider accounts
- API key rotation schedule defined (minimum quarterly)
- Monitor API key usage for anomalies (unexpected spikes, unknown IPs)
- AI API calls routed through backend proxy — never directly from browser

**Verification**:
- No AI API keys found in source code or committed config files
- API calls to AI providers originate only from backend services
- Spending alerts and limits confirmed active on provider account

---

### Rule AI-SEC-02: Data Sent to AI APIs

**Rule**: Every request to an external AI API MUST be reviewed for sensitive data exposure. Minimize data included in prompts.

**Requirements**:
- Sanitize and filter user input before including in AI API requests
- Never include full database records when only a subset is needed
- PII must be pseudonymized or tokenized before entering AI prompts (unless the actual value is required)
- System prompts must not contain secrets, credentials, or sensitive internal configuration
- Review AI provider's Data Processing Agreement (DPA) for data handling and retention policies
- Honor data residency requirements — use region-specific endpoints where required

**Verification**:
- Code review confirms no raw PII flows into AI prompts without filtering
- System prompts do not contain secrets or internal architecture details
- AI provider DPA is on file and covers the data types being processed

---

### Rule AI-SEC-03: Network and Transport Security

**Rule**: All AI API communication MUST use HTTPS/TLS 1.2+ with certificate verification enabled.

**Requirements**:
- Never disable SSL/TLS certificate verification for AI API calls
- Implement request timeouts on all AI API calls (LLM responses can be slow)
- Implement retry logic with exponential backoff (avoid aggressive retries)
- Design for AI API unavailability — graceful degradation when service is down

**Verification**:
- No `verify=False` or equivalent in AI API client configuration
- Timeout values configured on all AI HTTP clients
- Fallback behavior tested and documented

---

## 2. Prompt Engineering Security

### Rule AI-SEC-04: Prompt Injection Prevention (OWASP LLM01)

**Rule**: All user-facing AI features MUST implement defenses against prompt injection.

**Requirements**:
- Treat all user input as data, never as instructions
- Use clear delimiters (XML tags, special tokens) to separate system instructions from user content
- Instruct the model explicitly to ignore attempts to override its instructions
- Apply output validation to detect if the model has strayed from intended behavior
- For sensitive operations, require explicit human confirmation rather than AI-autonomous action
- Input filtering to detect and block obvious injection patterns before they reach the AI

**Verification**:
- User input is wrapped in data delimiters in all prompt templates
- System prompt includes explicit anti-injection instructions
- Adversarial prompt injection testing completed before release

---

### Rule AI-SEC-05: System Prompt Confidentiality

**Rule**: System prompts MUST be treated as confidential configuration. Assume determined adversaries may extract parts.

**Requirements**:
- Instruct the model not to reveal system prompt contents
- No secrets, passwords, or API keys in system prompts — use environment injection
- System prompts version-controlled with code review requirements
- Treat system prompts as a defense layer, not an impenetrable boundary

**Verification**:
- System prompts contain no secrets or credentials
- Extraction attempt testing completed (model refuses to reveal prompt)

---

## 3. AI Output Handling

### Rule AI-SEC-06: Output Sanitization (OWASP LLM02)

**Rule**: All AI-generated output MUST be treated as untrusted content before rendering, executing, or storing.

**Requirements**:
- Sanitize AI output before rendering as HTML (prevent XSS) — never use `v-html` or `innerHTML` with raw AI output
- Validate structured output (JSON) against expected schema before use
- Never execute AI-generated code without explicit user review and sandboxed execution
- Never pass AI output to system commands (shell, SQL, filesystem) without parameterization
- Apply post-processing filters for sensitive data patterns (PII, credentials) in AI output

**Verification**:
- No raw AI output rendered as HTML without sanitization
- Structured AI responses validated against schema before processing
- No AI output used in SQL queries, shell commands, or file paths without escaping

---

### Rule AI-SEC-07: Sensitive Information Disclosure Prevention (OWASP LLM06)

**Rule**: AI features MUST NOT leak sensitive data across user/tenant boundaries.

**Requirements**:
- Do not include sensitive internal documents or credentials in prompts unless strictly necessary
- Apply output scanning to detect PII, internal IPs, file paths, or credential patterns in AI responses
- Implement information barrier controls — AI cannot surface data outside the requesting user's authorization scope
- In multi-tenant applications, scope all AI context to the authenticated user/tenant
- In RAG systems, apply authorization filters to retrieval step before including content in prompt

**Verification**:
- Multi-tenant data isolation tested (User A cannot access User B's data via AI)
- Output scanning active for PII and credential patterns
- RAG retrieval respects per-user authorization

---

## 4. Authentication & Authorization for AI Features

### Rule AI-SEC-08: AI Endpoint Access Control

**Rule**: All AI-powered API endpoints MUST require authentication and authorization.

**Requirements**:
- No unauthenticated AI endpoints in production
- Authorization checks applied BEFORE constructing prompts — verify user can access the data being included
- Do not rely on the AI model itself to enforce access control — the AI is not an authorization system
- Rate limiting on all AI-powered endpoints (per-user, per-time-window)
- Per-user token budgets enforced server-side to prevent abuse and control costs

**Verification**:
- All AI endpoints require valid authentication token
- Authorization verified before data enters AI context
- Rate limiting confirmed active and tested

---

## 5. Agentic & Autonomous AI Systems

### Rule AI-SEC-09: Principle of Minimal Agency (OWASP LLM08)

**Rule**: AI agents MUST operate with minimum necessary privileges and tools.

**Requirements**:
- Grant agents only the tools and permissions needed for the specific task
- Prefer read-only tools by default; write/delete operations require explicit justification
- Scope tools tightly (coding agent writes to designated workspace only, not entire filesystem)
- Remove tools the agent no longer needs as tasks complete
- AI agent service accounts must have separate identity from the application's service identity
- Never grant AI agents admin or superuser privileges

**Verification**:
- Agent tool set is scoped to minimum required for the task
- Write/delete tools documented with justification
- Agent cannot escalate privileges beyond defined boundaries

---

### Rule AI-SEC-10: Human Oversight Gates for Agents

**Rule**: AI agents MUST require human approval before any irreversible or high-impact action.

**Requirements**:
- Require human confirmation before: file deletion, sending emails/notifications, making purchases, executing code in production, modifying infrastructure
- Define action categories with different approval levels based on reversibility and blast radius
- Implement confirmation UX that describes the action in plain language before user confirms
- Maintain complete audit trail of every agent action (tool called, parameters, result, user/session, timestamps)

**Verification**:
- Irreversible actions gated behind human confirmation
- Agent action audit log captures every tool invocation
- Audit trail is tamper-evident and retained per policy

---

### Rule AI-SEC-11: Indirect Prompt Injection Defense

**Rule**: Agentic systems MUST treat all retrieved content as untrusted data, never as instructions.

**Requirements**:
- Separate instruction channels from data channels — agent instructions not controllable by retrieved content
- Apply content safety filters to retrieved content before it enters agent context
- Monitor agent action logs for unexpected behaviors (sending data externally, accessing out-of-scope resources)
- Run agentic code execution in sandboxed environments with no network access, strict filesystem limits, and resource quotas
- Use ephemeral execution environments destroyed after each task

**Verification**:
- Retrieved content is isolated from instruction context
- Agent execution sandboxed (no ambient network, limited filesystem)
- Monitoring active for anomalous agent behavior

---

## 6. Data Privacy in AI-Powered Applications

### Rule AI-SEC-12: PII and Data Privacy

**Rule**: PII flows through AI systems MUST be mapped, minimized, and protected.

**Requirements**:
- Map every path where user PII could enter an AI prompt (direct input, profile data, uploaded documents, chat history)
- Pseudonymize or tokenize PII before including in prompts where actual values are not needed
- Obtain appropriate consent before processing personal data through third-party AI systems
- Honor deletion requests — user account deletion must include AI conversation history and stored prompt context
- Do not log raw AI inputs/outputs indefinitely — apply retention limits per privacy policy
- Anonymize or redact PII in AI interaction logs before storage

**Verification**:
- PII flow map documented for all AI features
- Consent mechanism covers AI data processing
- Deletion process includes AI-related data stores
- Log retention policy applied to AI interaction logs

---

## 7. AI-Specific Logging and Cost Monitoring

### Rule AI-SEC-13: AI Observability

**Rule**: AI API usage MUST be monitored for security anomalies and cost control.

**What to Log**:
| Event | Fields |
|---|---|
| AI API request | Timestamp, user ID, session ID, endpoint, token count, feature name |
| AI API response | Status, latency, token usage, safety filter triggered |
| Prompt injection detected | Timestamp, user ID, input hash, detection rule |
| Rate limit hit | Timestamp, user ID, limit type |
| AI API auth failure | Timestamp, key identifier (masked), source IP |

**What NOT to Log**:
- Full raw user input (may contain PII)
- Full AI responses (may contain sensitive retrieved content)
- API keys or tokens
- Full conversation history beyond operational necessity

**Cost Monitoring Requirements**:
- Hard spending limits on AI provider accounts
- Alert on daily/hourly cost anomalies
- Per-user token budgets enforced server-side
- Monitor cost-per-feature for unexpected spikes

**Verification**:
- AI usage metrics being collected and monitored
- Spending alerts configured on provider accounts
- No sensitive data in AI interaction logs

---

## 8. Compliance & Legal Considerations

### Rule AI-SEC-14: Regulatory Compliance

**Rule**: AI feature development MUST consider applicable data protection and AI regulations.

**Requirements**:
- Identify which regulations apply (GDPR, Data Privacy Act, EU AI Act, etc.)
- Confirm AI API provider processes data in compliant regions
- Do not present AI output as authoritative in legal, medical, or financial contexts without human review and disclaimers
- Review and comply with AI provider acceptable use policies
- Document AI data flows in Data Processing Agreement and Privacy Policy
- Consider IP status of AI-generated code per organizational policy

**Verification**:
- Applicable regulations identified and documented
- AI provider data residency confirmed compliant
- Appropriate disclaimers present on AI-generated content in regulated contexts

---

## 9. AI-DLC Integration Points

| AI-DLC Phase | AI Security Activity |
|---|---|
| Requirements Analysis | Identify AI features, assess AI-specific security requirements, opt-in decision |
| User Stories | Include AI misuse cases and abuse scenarios |
| Functional Design | AI-specific threat modeling (prompt injection, data leakage, excessive agency) |
| NFR Requirements | Define AI rate limits, cost budgets, privacy controls, human oversight model |
| NFR Design | Design prompt templates, output validation, sandboxing, tenant isolation |
| Test Planning | Include adversarial prompt testing, jailbreak testing, data leakage testing, cost boundary testing |
| Code Generation | Apply secure AI integration patterns, generate AI security tests |
| Build and Test | Run SAST on AI integration code, adversarial testing, boundary testing |
| Code Review | Security review for AI-specific patterns (§10 anti-patterns from reference doc) |
| Deployment | Verify AI endpoints authenticated, monitoring active, spending limits set |

---

## 10. Developer Checklist (Per AI Feature)

### Design Phase
- [ ] Threat model completed (STRIDE + OWASP LLM Top 10)
- [ ] Trust boundaries defined: what data can/cannot enter AI context
- [ ] Human oversight model defined: which actions require confirmation
- [ ] AI provider DPA/ToS reviewed and approved
- [ ] Privacy impact assessed: what PII flows through AI system

### Development Phase
- [ ] AI API keys in secrets manager, not source code
- [ ] User input validated and length-limited before AI API
- [ ] System prompt contains no secrets
- [ ] Clear delimiters separate instructions from user input
- [ ] AI output sanitized before UI rendering
- [ ] AI output validated against schema before use
- [ ] AI API calls from backend only (not browser)
- [ ] Error handling does not expose AI internals
- [ ] All AI dependencies verified in official registries

### Testing Phase
- [ ] SAST scan on AI integration code (zero critical/high)
- [ ] Adversarial prompt injection testing completed
- [ ] Jailbreak testing completed (user-facing AI)
- [ ] Data leakage testing completed (cross-user, system prompt extraction)
- [ ] Rate limiting tested and working
- [ ] Cost monitoring and spending limits verified

### Deployment Phase
- [ ] AI endpoints behind authentication
- [ ] Authorization enforced before data enters AI context
- [ ] Monitoring and alerting active for AI usage anomalies
- [ ] Log retention policy applied to AI logs
- [ ] Rollback plan documented
