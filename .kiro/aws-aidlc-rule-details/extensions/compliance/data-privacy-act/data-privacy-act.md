# RA 10173 Data Privacy Act — Compliance Framework

**Purpose**: Enforces Philippine Data Privacy Act (RA 10173) requirements throughout the AI-DLC workflow for systems processing personal data of Philippine citizens or residents.  
**Applies to**: All phases (cross-cutting concern). Enforced as blocking constraints when the project processes Filipino personal data.

**Reference**: RA 10173, IRR of RA 10173 (as amended), and applicable NPC Advisories/Circulars through June 2026.

---

## 1. Data Classification

### Rule DPA-01: Personal Data Identification and Classification

**Rule**: Every data field collected or processed MUST be classified and documented before implementation begins.

**Classification Levels**:
| Classification | Examples | Risk Level |
|---|---|---|
| Personal Information (PI) | Full name, email, phone, address, IP + name | Standard |
| Sensitive Personal Information (SPI) | DOB, age, SSS/TIN/PhilHealth, medical records, religion, political affiliation, education, criminal records, government IDs | HIGH RISK |
| Privileged Information | Attorney-client communications, court records | HIGH RISK |

**Requirements**:
- Document every personal data field in the system design
- Classify each field as PI, SPI, or Privileged
- SPI requires explicit consent with declared, specific, and legitimate purpose
- Systems processing SPI trigger enhanced security requirements (MFA, encryption, access logging)

**Verification**:
- Data classification table exists in design artifacts
- All SPI fields identified and marked HIGH RISK
- Lawful basis documented for each processing activity

---

## 2. Consent and Lawful Basis

### Rule DPA-02: Consent Mechanisms

**Rule**: All personal data processing MUST have a documented lawful basis. When consent is the basis, it MUST be freely given, specific, informed, and evidenced.

**Requirements**:
- No pre-ticked checkboxes — consent must be an affirmative action
- Separate consent for each distinct processing purpose (granular opt-in)
- Privacy notice displayed BEFORE data collection begins
- Plain language — "easy to access and understand, using clear and plain language"
- System must record: timestamp, privacy notice version shown, specific purposes consented to, method of consent
- Consent withdrawal mechanism must be as easy to access as consent collection
- Upon withdrawal, processing must cease immediately (unless another lawful basis applies)

**Verification**:
- Consent UI has no pre-ticked boxes or bundled consent
- Privacy notice accessible before and during data collection
- Consent events logged with required metadata
- Withdrawal mechanism exists and triggers processing cessation

---

### Rule DPA-03: Purpose Limitation

**Rule**: Personal data MUST be processed only for the declared, specified, and legitimate purpose. Data collected for purpose X cannot be used for purpose Y without new consent.

**Requirements**:
- Purpose declared before or at the time of collection
- Purpose-bound access controls enforced at the database/API level
- No data retained "in perpetuity in contemplation of a possible future use yet to be determined"
- Feature creep beyond declared purpose is a criminal offense (Sec. 28 — Unauthorized Purposes)

**Verification**:
- Each API endpoint and data access path is tied to a declared purpose
- No "catch-all" data collection beyond what's necessary
- Access controls prevent cross-purpose data usage

---

## 3. Data Subject Rights

### Rule DPA-04: Required System Features for Data Subject Rights

**Rule**: The system MUST implement working technical mechanisms for ALL data subject rights.

**Required Features**:

| Right | Feature Required | Response Time |
|---|---|---|
| Right to Be Informed | Privacy notice page, consent modal | Before collection |
| Right to Access | "My Data" dashboard, data export | 30 days |
| Right to Rectification | Edit profile, correction request form | Immediately |
| Right to Erasure/Blocking | Account deletion, data purge | Upon valid request |
| Right to Data Portability | Export in JSON/CSV/XML format | Upon request |
| Right to Object | Opt-out toggles, unsubscribe, preference center | Immediately |
| Right to Damages | Immutable audit logs, processing records | Retain for claims |

**Verification**:
- Each right has a corresponding implemented feature
- Export produces structured, machine-readable format
- Deletion performs hard delete (not just soft delete) unless legal retention applies
- Audit trail captures who accessed what data, when, from where, for what purpose

---

## 4. Security Measures

### Rule DPA-05: Technical Security Controls

**Rule**: Systems processing personal data MUST implement security measures as prescribed by the IRR.

**Requirements**:
- **Encryption at rest**: AES-256 or equivalent for all stored personal data
- **Encryption in transit**: TLS 1.2+ for all data movement — never disable certificate verification
- **Authentication**: Strong password policies + MFA for access to SPI
- **Session management**: Timeouts for inactive users, invalidation on logout, Secure/HttpOnly/SameSite cookies
- **Input validation**: Sanitize all inputs (SQL injection, XSS prevention) — both client and server side
- **API security**: OAuth 2.0/JWT authentication, rate limiting, input validation on all endpoints
- **Access control**: RBAC with least privilege — no employee accesses personal data without authorization
- **Logging**: All data access events, authentication events, and admin actions logged
- **Vulnerability management**: Regular VAT and penetration testing, patch management
- **Backup and recovery**: Encrypted backups with tested restoration, defined RTO/RPO

**Verification**:
- Encryption active on all data stores and connections
- MFA enabled for SPI access
- RBAC implemented and audited
- No raw SQL with user input, no disabled SSL, no hardcoded credentials
- Vulnerability scans passing with zero critical/high findings

---

### Rule DPA-06: Audit Logging

**Rule**: The system MUST maintain immutable audit logs capturing all personal data access and processing activities.

**Required Log Fields**:
- Who (user ID, role) accessed what data (data category, record ID)
- When (timestamp)
- From where (IP, device)
- For what purpose (action performed, business context)
- Changes made (before/after for modifications)

**What MUST NOT be in logs**:
- Passwords, tokens, or session IDs
- Full unmasked SPI (use masked/truncated values)

**Retention**: Minimum 5 years (to support NPC investigations and civil claims)

**Verification**:
- Audit log implementation covers all data access paths
- Logs are immutable (append-only, no deletion capability for non-admins)
- No sensitive data exposed in log entries
- Retention policy configured and enforced

---

## 5. Data Retention and Disposal

### Rule DPA-07: Storage Limitation and Secure Disposal

**Rule**: Personal data MUST NOT be retained longer than necessary. Disposal MUST prevent further processing or unauthorized access.

**Requirements**:
- Define and implement a data retention schedule for each data category
- Automated triggers for deletion when retention period expires
- Hard delete — "disposed or discarded in a secure manner that would prevent further processing"
- Anonymized/aggregated data may be retained longer (no longer personal data)
- Test/development environments must NOT contain real personal data (use pseudonymized data)

**Verification**:
- Retention schedule documented per data category
- Automated deletion mechanism implemented and tested
- No real personal data in non-production environments
- Disposal process prevents data recovery

---

## 6. Privacy Impact Assessment (PIA)

### Rule DPA-08: PIA Requirements

**Rule**: A Privacy Impact Assessment MUST be conducted during the design phase for systems that meet PIA triggers.

**PIA is REQUIRED when**:
- System processes Sensitive Personal Information (any volume)
- System processes data of 1,000+ individuals
- System involves automated decision-making affecting data subjects
- System involves data sharing with third parties
- System involves cross-border data transfers
- System involves profiling or behavioral tracking
- System processes children's data
- System uses AI/ML on personal data

**PIA Must Address**:
- What personal data is collected and is each field necessary?
- Lawful basis for each processing activity
- Data flow: collection → processing → storage → sharing → deletion
- Privacy risks at each stage
- Security measures mitigating identified risks
- How data subject rights are technically supported
- Data retention schedule and deletion mechanism
- Cross-border transfers and safeguards
- Breach detection and response mechanisms

**Verification**:
- PIA document completed and reviewed by DPO (if applicable)
- All identified risks have documented mitigations
- DPO sign-off obtained before development proceeds

---

## 7. Breach Notification

### Rule DPA-09: 72-Hour Breach Notification Support

**Rule**: The system MUST support detection, assessment, and notification of personal data breaches within 72 hours.

**Requirements**:
- Real-time monitoring for unauthorized access attempts
- Alerts for anomalous data access patterns
- Automated alerting to DPO/security team upon detection
- Breach assessment workflow (determine if notification threshold met)
- NPC notification template and mechanism
- Affected data subject notification mechanism
- Breach log maintained for ALL security incidents (including non-reportable ones)
- Annual breach summary for NPC submission

**Notification Threshold** (both must be true):
1. SPI or identity-fraud-enabling data was likely acquired by unauthorized person
2. Acquisition likely gives rise to real risk of serious harm

**Verification**:
- Breach detection monitoring active
- Alert pipeline reaches security team
- Breach response runbook documented and tested
- Breach log maintained with required fields

---

## 8. Third-Party and Cross-Border

### Rule DPA-10: Data Processing Agreements

**Rule**: All third-party processors (cloud providers, API services, SaaS vendors) MUST be governed by contracts meeting IRR requirements.

**Contract Must Specify**:
- Processing only upon documented instructions of the PIC
- Confidentiality obligations on all personnel
- Appropriate security measures per the Act
- No sub-processing without PIC approval
- Assist PIC in data subject rights responses
- Delete or return ALL personal data after service ends
- Make all information available for compliance audits
- Geographic location of processing

**Cross-Border Requirements**:
- PIC remains accountable for transferred data
- Contractual or other reasonable means to ensure comparable protection
- Declare all cross-border transfers in NPC registration

**Verification**:
- Data Processing Agreement signed with every third-party processor
- Contract includes all required clauses
- Geographic location of processing documented
- Cross-border transfers declared if NPC registration applies

---

## 9. NPC Registration

### Rule DPA-11: Registration Requirements Check

**Rule**: During Requirements Analysis, determine if the system requires NPC registration.

**Registration REQUIRED when**:
- Processing SPI of 1,000+ individuals
- Government contractor processing SPI of 1,000+ individuals
- Processing likely poses risk to rights and freedoms of data subjects
- Processing is not occasional
- Organization employs 250+ persons

**If registration required, system artifacts MUST document**:
- Purpose(s) of processing
- Categories of data subjects and data categories
- Recipients or categories of recipients
- Proposed cross-border transfers
- Description of privacy and security measures
- DPO name and contact details

**Verification**:
- Registration requirement assessed during Requirements Analysis
- If required, registration items documented in design artifacts
- DPO contact details included

---

## 10. Prohibited Patterns (Criminal Liability)

### Rule DPA-12: Code Must Never Enable These Acts

**Rule**: The codebase MUST NOT contain patterns that enable prohibited acts under RA 10173 (criminal penalties: imprisonment + fines).

**Prohibited Patterns**:
| Prohibited Act | Developer Anti-Pattern | Penalty Range |
|---|---|---|
| Unauthorized Processing (Sec. 25) | Processing without consent; feature creep beyond declared purpose | 1–6 yrs + ₱500K–₱4M |
| Access Due to Negligence (Sec. 26) | Weak access controls, exposed endpoints, default credentials | 1–6 yrs + ₱500K–₱4M |
| Improper Disposal (Sec. 27) | Unencrypted DB dumps in public storage, no secure deletion | 6mo–3 yrs + ₱100K–₱1M |
| Unauthorized Purposes (Sec. 28) | Using data for analytics/marketing not in declared purpose | 1.5–7 yrs + ₱500K–₱2M |
| Unauthorized Access (Sec. 29) | Backdoors, hardcoded credentials, bypassing access controls | 1–3 yrs + ₱500K–₱2M |
| Concealment (Sec. 30) | Suppressing breach alerts, deleting evidence | 1.5–5 yrs + ₱500K–₱1M |
| Unauthorized Disclosure (Sec. 32) | API exposing other users' data, sharing without consent | 1–5 yrs + ₱500K–₱2M |

**Verification**:
- No exposed endpoints without authentication
- No data usage beyond declared purposes in code logic
- No hardcoded credentials or backdoors
- Breach detection active (not suppressed)
- API responses scoped to authenticated user only (no data leakage)

---

## 11. AI-DLC Integration Points

| AI-DLC Phase | DPA Compliance Activity |
|---|---|
| **Requirements Analysis** | Classify all personal data fields (PI/SPI/Privileged). Document lawful basis per processing activity. Determine PIA and NPC registration requirements. Opt-in decision. |
| **User Stories** | Include data subject rights as acceptance criteria. Add consent flow stories. Include privacy notice requirements. |
| **Application Design** | Design consent mechanisms, data subject rights features, audit logging, retention schedule, breach notification workflow. |
| **Functional Design** | Detail consent UI/UX (no pre-ticked boxes). Design "My Data" dashboard, export, deletion, correction features. Define purpose-bound access control logic. |
| **NFR Requirements** | Define encryption standards (AES-256, TLS 1.2+). Define retention periods per data category. Define breach notification SLA (72h). Define MFA requirements for SPI access. |
| **NFR Design** | Design encryption implementation, session management, RBAC, audit logging, backup/recovery, breach detection pipeline. |
| **Test Planning** | Include: consent flow testing, data subject rights end-to-end tests, deletion verification, cross-user data leakage tests, encryption validation, breach workflow test. |
| **Code Generation** | Generate: consent components, privacy notice, data export, account deletion, audit logging, encrypted storage, RBAC enforcement. Apply secure coding patterns per DPA. |
| **Build and Test** | Verify: all data subject rights work end-to-end, consent flows correct, no data leakage across users, encryption active, audit logs capturing correctly, retention automation working. |
| **Code Review** | Check: no unauthorized data usage, no exposed endpoints, no PII in logs, consent mechanisms correct, deletion is hard delete, RBAC enforced. |
| **Deployment** | Verify: production encryption active, monitoring/alerts configured, breach runbook accessible, DPA signed with all processors, NPC registration submitted (if required). |

---

## 12. Developer Quick-Reference Checklist

### Before Writing Code
- [ ] All personal data fields classified (PI/SPI/Privileged)
- [ ] Lawful basis documented for each processing activity
- [ ] PIA completed if triggers apply
- [ ] Data retention schedule defined
- [ ] Data subject rights features planned

### During Development
- [ ] Consent UI: no pre-ticked boxes, granular, with timestamp logging
- [ ] Privacy notice displayed before data collection
- [ ] All data subject rights implemented (access, export, edit, delete, object)
- [ ] Encryption: AES-256 at rest, TLS 1.2+ in transit
- [ ] MFA for SPI access
- [ ] RBAC with least privilege
- [ ] Immutable audit logging on all data access
- [ ] Input validation on all endpoints
- [ ] API responses scoped to authenticated user (no cross-user leakage)
- [ ] No hardcoded credentials, no backdoors
- [ ] No real personal data in test environments

### Before Launch
- [ ] VAT and penetration testing completed
- [ ] All data subject rights tested end-to-end
- [ ] Breach detection and notification workflow tested
- [ ] DPO sign-off obtained
- [ ] NPC registration submitted (if required)
- [ ] DPA contracts signed with all third-party processors
- [ ] No test/dummy personal data in production
