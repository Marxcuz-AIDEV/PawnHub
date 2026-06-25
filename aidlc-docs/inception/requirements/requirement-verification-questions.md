# Requirements Verification Questions

## Pawnshop Loan Monitoring System

Please answer each question by filling in the letter choice after the [Answer]: tag.
If none of the options match your needs, choose "Other" and describe your preference.

---

## Section A: Implementation Scope & Priority

## Question 1
Your documents reference both "React/Next.js or Vue.js" (System Design) and your team standards mandate Vue 3 + TypeScript. Should we follow the team tech stack (Vue 3 + TypeScript frontend, Laravel 10 backend) as the definitive tech stack?

A) Yes — follow team tech stack exactly (Vue 3 + TypeScript, Laravel 10, PostgreSQL, Redis, Docker)
B) No — use a different tech stack (please specify after [Answer]: tag)
X) Other (please describe after [Answer]: tag below)

[Answer]: A

## Question 2
What is the deployment target for this system?

A) Docker Compose on VPS/bare-metal servers (as described in team standards with ECR)
B) AWS cloud-native (ECS/EKS + RDS + ElastiCache)
C) Local development only for now — deployment strategy later
D) On-premises servers at pawnshop branches
X) Other (please describe after [Answer]: tag below)

[Answer]: X digital ocean will do

## Question 3
How many branches will this system support at launch?

A) Single branch (1 location)
B) Small multi-branch (2-5 locations)
C) Medium multi-branch (6-20 locations)
D) Large chain (20+ locations)
X) Other (please describe after [Answer]: tag below)

[Answer]: B

---

## Section B: Business Logic Clarifications

## Question 4
Your database schema includes `interest_rate_monthly` as a per-loan field. How are interest rates determined?

A) Fixed rate set by branch manager — same for all loans at a branch
B) Variable rate based on item category (e.g., jewelry vs. electronics)
C) Variable rate based on loan amount (tiered)
D) Variable rate based on combination of item category and loan amount
E) Appraiser sets the rate per transaction within BSP-approved range
X) Other (please describe after [Answer]: tag below)

[Answer]: be flexible, all is possible

## Question 5
For the loan-to-value ratio, what percentage of appraised value is typically lent?

A) Fixed percentage (e.g., 30% of appraised value for all items)
B) Variable by item category (e.g., 30% jewelry, 20% electronics)
C) Appraiser discretion within a configurable range per category
D) Branch manager sets the percentage range per category
X) Other (please describe after [Answer]: tag below)

[Answer]: D combination of all

## Question 6
Your schema supports `PARTIAL` payment type. What is the partial payment policy?

A) Partial payments allowed — reduce outstanding balance, extend maturity
B) Partial payments allowed — reduce outstanding balance, no extension
C) Partial payments NOT allowed — must pay in full to redeem
D) Partial payments allowed only during grace period
X) Other (please describe after [Answer]: tag below)

[Answer]: Flexible. must be flexible. 

## Question 7
For loan renewals, what happens to the outstanding interest?

A) All outstanding interest must be paid before renewal
B) Outstanding interest is added to the new principal (capitalized)
C) Configurable per branch policy
X) Other (please describe after [Answer]: tag below)

[Answer]: C

---

## Section C: User & Access Management

## Question 8
How will user accounts be provisioned?

A) System Admin creates all accounts manually
B) Branch Managers create accounts for their branch staff
C) Self-registration with admin approval
D) Integration with existing identity provider (LDAP, Azure AD, etc.)
X) Other (please describe after [Answer]: tag below)

[Answer]: C

## Question 9
Your schema has MFA support. Which roles require mandatory MFA?

A) All roles require MFA
B) Only compliance-sensitive roles (Compliance Officer, DPO, System Admin, Branch Manager)
C) Configurable per role by System Admin
D) Only when accessing sensitive data (AML reports, customer PII)
X) Other (please describe after [Answer]: tag below)

[Answer]: A

---

## Section D: External Integrations

## Question 10
What is the current status of the AMLC FTRF (File Transfer & Reporting Facility) integration?

A) API credentials available — integrate now
B) Manual filing process — system generates the form, officer uploads manually
C) Build the integration interface but use mock/stub until credentials are obtained
X) Other (please describe after [Answer]: tag below)

[Answer]: C

## Question 11
How will sanctions list screening be implemented?

A) Integration with a commercial screening API (e.g., Refinitiv, LexisNexis)
B) Manual upload of sanctions list files (UN/OFAC CSV downloads) — system matches locally
C) Build screening interface with mock data — integrate real source later
X) Other (please describe after [Answer]: tag below)

[Answer]: C

## Question 12
Does the system need real-time notifications (push notifications, email, SMS)?

A) Email notifications only (maturity alerts, grace period warnings, CTR deadlines)
B) Email + SMS notifications
C) Email + SMS + in-app push notifications
D) In-app alerts only (no email/SMS for now)
X) Other (please describe after [Answer]: tag below)

[Answer]: D

---

## Section E: Reporting & Output

## Question 13
What format should regulatory reports (CTR, compliance reports) be generated in?

A) PDF only
B) PDF + Excel export
C) PDF + Excel + CSV for AMLC submission
D) HTML preview + PDF download + Excel export
X) Other (please describe after [Answer]: tag below)

[Answer]: D

## Question 14
Should the system support printing of pawn tickets directly from the application?

A) Yes — thermal/receipt printer support (POS-style)
B) Yes — standard A4/Letter printer (formatted pawn ticket form)
C) Yes — both thermal and standard printing options
D) No — PDF generation only, printing is handled externally
X) Other (please describe after [Answer]: tag below)

[Answer]: D

---

## Section F: Extension Opt-In Questions

## Question 15: Security Baseline Extension
Should security extension rules be enforced for this project?

A) Yes — enforce all SECURITY rules as blocking constraints (recommended for production-grade applications)
B) No — skip all SECURITY rules (suitable for PoCs, prototypes, and experimental projects)
X) Other (please describe after [Answer]: tag below)

[Answer]: A

## Question 16: Security Compliance Extension
Should the security compliance framework be enforced for this project? (This is separate from the Security Baseline rules — it adds release checklists, scanning schedules, vulnerability response SLAs, and incident response procedures.)

A) Yes — enforce all security compliance rules (OWASP checklist per release, scanning schedule, vulnerability SLAs, incident response)
B) Partial — enforce OWASP checklist and dependency scanning only (skip incident response and penetration testing requirements)
C) No — skip security compliance framework (Security Baseline rules still apply if enabled separately)
X) Other (please describe after [Answer]: tag below)

[Answer]: B

## Question 17: Data Privacy Act (RA 10173) Compliance Extension
Does this project collect, store, or process personal data of Philippine citizens or residents? If so, should RA 10173 compliance rules be enforced?

A) Yes — enforce all DPA compliance rules (data classification, consent mechanisms, data subject rights, PIA, breach notification, NPC registration checks, encryption requirements, retention policies)
B) Partial — enforce core security measures and data subject rights only (skip PIA and NPC registration requirements for internal/low-volume systems)
C) No — this project does not process personal data of Philippine citizens or residents (skip all DPA rules)
X) Other (please describe after [Answer]: tag below)

[Answer]: A

## Question 18: AI Application Security Extension
Does this project integrate AI APIs, build AI-powered features for users, or use agentic AI workflows? If so, should AI-specific security rules be enforced?

A) Yes — enforce all AI security rules (prompt injection defenses, AI output sanitization, API key management, data privacy for AI, agentic sandboxing, AI-specific threat modeling)
B) Partial — enforce AI API security only (API key management, input/output validation, rate limiting) but skip agentic and compliance rules
C) No — this project does not integrate AI APIs or build AI-powered features (skip all AI security rules)
X) Other (please describe after [Answer]: tag below)

[Answer]: C

## Question 19: QA & Testing Extension
Should QA and testing framework rules be enforced for this project?

A) Yes — enforce all QA rules as blocking constraints (automated gates, coverage targets, manual QA checklist, regression testing rules)
B) Partial — enforce automated gates only (lint, tests, build) but skip manual QA checklist requirements
C) No — skip all QA rules (suitable for quick prototypes or spikes)
X) Other (please describe after [Answer]: tag below)

[Answer]: A

## Question 20: Code Review Extension
Should code review framework rules be enforced for this project?

A) Yes — enforce all code review rules (reviewer requirements, checklist, SLA, PR standards)
B) Partial — enforce checklist and PR standards only (skip reviewer count and SLA requirements for solo developers)
C) No — skip code review rules (suitable for solo projects or learning exercises)
X) Other (please describe after [Answer]: tag below)

[Answer]: A

## Question 21: Deployment & CI/CD Extension
Should deployment and CI/CD framework rules be enforced for this project?

A) Yes — enforce all deployment rules (CI pipeline, environment strategy, rollback plan, monitoring, DORA metrics)
B) Partial — enforce CI pipeline only (lint, test, build gates) but skip deployment automation and monitoring
C) No — skip deployment rules (suitable for local-only development or projects with existing CI/CD)
X) Other (please describe after [Answer]: tag below)

[Answer]: A

## Question 22: Property-Based Testing Extension
Should property-based testing (PBT) rules be enforced for this project?

A) Yes — enforce all PBT rules as blocking constraints (recommended for projects with business logic, data transformations, serialization, or stateful components)
B) Partial — enforce PBT rules only for pure functions and serialization round-trips (suitable for projects with limited algorithmic complexity)
C) No — skip all PBT rules (suitable for simple CRUD applications, UI-only projects, or thin integration layers with no significant business logic)
X) Other (please describe after [Answer]: tag below)

[Answer]: B

---

## Section G: Development Preferences

## Question 23
What is the development team size working on this project?

A) Solo developer
B) Small team (2-3 developers)
C) Medium team (4-6 developers)
D) Large team (7+ developers)
X) Other (please describe after [Answer]: tag below)

[Answer]: C

## Question 24
What is the target timeline for MVP delivery?

A) 1-2 months
B) 3-4 months
C) 5-6 months
D) 6+ months
E) No fixed deadline — quality over speed
X) Other (please describe after [Answer]: tag below)

[Answer]: A

---

**Instructions**: Please fill in all [Answer]: tags with your letter choice. Let me know when you're done.
