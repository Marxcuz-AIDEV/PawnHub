# RA 10173 Data Privacy Act
## Developer Technical Compliance Guide

> **How to use this guide:** This is not a legal document. It is a technical reference for software developers building systems that process personal data. Every requirement includes the specific law/IRR citation so you can trace it to the source. Items marked **[HIGH RISK]**, **[PIA REQUIRED]**, and **[NPC REGISTRATION REQUIRED]** need special attention before go-live.

---

## Table of Contents

1. [What Counts as Personal Data](#1-what-counts-as-personal-data-know-your-data)
2. [Lawful Basis for Processing](#2-lawful-basis-for-processing-before-you-build)
3. [Privacy by Design – Architecture Requirements](#3-privacy-by-design--architecture-requirements)
4. [Required Security Measures](#4-required-security-measures-technical-controls)
5. [Data Subject Rights – System Features You Must Build](#5-data-subject-rights--system-features-you-must-build)
6. [Privacy Impact Assessment (PIA) Triggers](#6-privacy-impact-assessment-pia-triggers)
7. [NPC Registration Requirements](#7-npc-registration-requirements)
8. [Data Breach Response](#8-data-breach-response--what-the-system-must-support)
9. [Third-Party and API Integrations](#9-third-party-and-api-integrations)
10. [Prohibited Acts – What Your Code Must Never Do](#10-prohibited-acts--what-your-code-must-never-do)
11. [Developer Compliance Checklist](#11-developer-compliance-checklist)
12. [References](#references)

---

## 1. What Counts as Personal Data (Know Your Data)

### Data Classification

| Term | Definition | Citation |
|------|-----------|----------|
| **Personal Information (PI)** | Any information from which the identity of an individual is apparent or can be reasonably and directly ascertained, or when combined with other data would certainly identify an individual. | IRR, Rule I, Sec. 3(l) |
| **Sensitive Personal Information (SPI)** | A higher-protection subcategory of PI — see list below. | IRR, Rule I, Sec. 3(t) |
| **Privileged Information** | Data that constitutes privileged communication under the Rules of Court or other pertinent laws (e.g., attorney-client communications). | IRR, Rule I, Sec. 3(q) |
| **Personal Data** | Umbrella term covering all PI and SPI. | IRR, Rule I, Sec. 3(j) |

**Sensitive Personal Information includes:**
- Race, ethnic origin, marital status, age, color, and religious/philosophical/political affiliations
- Health, education, genetic or sexual life data, or records of offenses committed or alleged
- Government-issued identifiers (SSS, PhilHealth, TIN, health records, licenses, tax returns)
- Data specifically classified by executive order or law

### System Input Classification Reference

| System Input | Classification | Risk Level |
|---|---|---|
| Full name, email, phone number | Personal Information | Standard |
| Home address, IP address + name | Personal Information | Standard |
| Server logs with user identifiers | Personal Information | Standard |
| Date of birth, age, marital status | Sensitive Personal Information | **[HIGH RISK]** |
| SSS / TIN / PhilHealth number | Sensitive Personal Information | **[HIGH RISK]** |
| Medical records, health data | Sensitive Personal Information | **[HIGH RISK]** |
| Religious or political affiliation | Sensitive Personal Information | **[HIGH RISK]** |
| Education records | Sensitive Personal Information | **[HIGH RISK]** |
| Criminal records | Sensitive Personal Information | **[HIGH RISK]** |
| Uploaded government IDs | Sensitive Personal Information | **[HIGH RISK]** |
| Attorney-client communications | Privileged Information | **[HIGH RISK]** |

### What Triggers DPA Coverage

The system is covered by the DPA if **any** of the following apply *(IRR, Rule II, Sec. 4)*:

- The entity processing personal data is found or established in the Philippines
- The processing relates to personal data of a Philippine citizen or resident
- The processing is being done in the Philippines
- The entity uses equipment located in the Philippines
- A contract is entered into in the Philippines
- The entity carries on business in the Philippines
- The entity collects or holds personal data in the Philippines

> **Critical for developers:** Even *partial identifiability* counts. If information "when put together with other information would directly and certainly identify an individual," it is personal information. *(IRR, Rule I, Sec. 3(l))*

---

## 2. Lawful Basis for Processing (Before You Build)

### Valid Legal Bases — Personal Information

Processing is allowed when **at least one** of the following applies *(IRR, Rule V, Sec. 21)*:

| Basis | Description |
|---|---|
| **Consent** | Data subject gave prior, informed consent |
| **Contract** | Necessary to fulfill a contract with the data subject |
| **Legal obligation** | Required by law to process |
| **Vital interests** | Necessary to protect the life/health of the data subject |
| **National emergency** | Necessary to respond to national emergency or public order |
| **Public authority mandate** | Necessary for a constitutional or statutory mandate of a public authority |
| **Legitimate interest** | Necessary for the PIC's or third party's legitimate interests, unless overridden by data subject's fundamental rights |

### Valid Legal Bases — Sensitive Personal Information

**Processing SPI is prohibited** except in these cases *(IRR, Rule V, Sec. 22)*:

- Explicit **consent** given for a declared, specific, and legitimate purpose
- **Existing laws** provide for processing and guarantee protection
- **Vital interests** — necessary to protect life/health and data subject cannot consent
- **Public/non-commercial organizations** — lawful, noncommercial objectives, members only, no third-party transfer, with consent
- **Medical treatment** — carried out by a medical practitioner or institution with adequate protections
- **Legal claims** — necessary for protection of lawful rights in court or defense of legal claims

### Consent Requirements: UI/UX Implementation

Valid consent must be *(IRR, Rule I, Sec. 3(c))*:

- **Freely given** — No pre-ticked checkboxes. No bundling consent with Terms of Service. No denial of service for refusing optional processing. *(See: NPC Advisory No. 2023-01 on Deceptive Design Patterns)*
- **Specific** — Separate consent for each distinct purpose; granular opt-in per processing activity
- **Informed** — Plain language explaining what data is collected, why, how long, and who receives it
- **Evidenced** — Written, electronic, or recorded (timestamps, consent logs, digital signatures)
- **Time-bound** — Linked to the declared purpose *(IRR, Rule IV, Sec. 19(a)(1))*

**The system must record for each consent event:**
- Timestamp of consent
- Version of privacy notice shown
- Specific purposes consented to
- Method of consent (checkbox, signature, etc.)

**UI/UX implementation requirements:**
- Consent banner or modal appears **before** data collection begins
- Privacy notice is accessible at all times *(IRR, Rule VIII, Sec. 34(a))*
- Use plain language — "easy to access and understand, using clear and plain language" *(IRR, Rule IV, Sec. 18(a))*

### Consent Withdrawal

- The system **must** provide a mechanism to withdraw consent at any time *(IRR, Rule IV, Sec. 19(a)(1))*
- Upon withdrawal, processing must **cease immediately** unless another lawful basis applies *(IRR, Rule VIII, Sec. 34(b))*
- The withdrawal control must be **as easy to access** as the original consent mechanism
- The system must log the withdrawal event and propagate it to all downstream processors

---

## 3. Privacy by Design – Architecture Requirements

### Data Minimization

- Collect **only** personal data "necessary and compatible with declared, specified, and legitimate purpose" *(IRR, Rule IV, Sec. 19(a)(4))*
- Data must be "adequate, relevant, and limited to what is necessary in relation to the purposes for which they are processed" *(IRR, Rule IV, Sec. 19(b)(4))*
- Implement form validation that rejects collection of unnecessary fields
- The system must control "the amount of personal data collected, including the extent of processing involved, the period of their storage, and their accessibility" *(IRR, Rule VI, Sec. 26(b)(2))*

### Purpose Limitation

- Processing must be "in a manner compatible with declared, specified, and legitimate purpose" *(IRR, Rule IV, Sec. 19(b)(3))*
- Purpose must be declared **before, or as soon as reasonably practicable after, collection** *(IRR, Rule IV, Sec. 19(a)(3))*
- The system must enforce **purpose-bound access controls** — data collected for purpose X cannot be queried or used for purpose Y without new consent or legal basis
- "Personal data shall not be retained in perpetuity in contemplation of a possible future use yet to be determined" *(IRR, Rule IV, Sec. 19(e)(3))*

### Storage Limitation

Retain personal data **only** as long as necessary for *(IRR, Rule IV, Sec. 19(d))*:
- (a) Fulfillment of the declared purpose
- (b) Establishment, exercise, or defense of legal claims
- (c) Legitimate business purposes consistent with industry standards

**Implementation requirements:**
- Implement a **data retention schedule** with automated triggers for deletion *(IRR, Rule VI, Sec. 26(e)(5))*
- "Personal data shall be disposed or discarded in a secure manner that would prevent further processing, unauthorized access, or disclosure" *(IRR, Rule IV, Sec. 19(d)(3))*
- Aggregated or anonymized data may be retained longer *(IRR, Rule IV, Sec. 19(e)(2))*

### Access Control: Least Privilege Principle

- Implement **role-based access control (RBAC)** ensuring "only personal data which is necessary for the specified purpose of the processing are processed" *(IRR, Rule VI, Sec. 26(b)(2))*
- "Any natural person acting under their authority who has access to personal data does not process them except upon their instructions, or as required by law" *(IRR, Rule VI, Sec. 25)*
- For government systems: "No employee shall have access to sensitive personal information unless he or she has received a security clearance" *(IRR, Rule VII, Sec. 31(a)(1))*
- Implement access management policies and system monitoring protocols *(IRR, Rule VI, Sec. 26(e)(3))*

### Pseudonymization and Anonymization

- "Personal data which is aggregated or kept in a form which does not permit identification of data subjects may be kept longer than necessary" *(IRR, Rule IV, Sec. 19(e)(2))*
- Implement **pseudonymization** for analytics and testing environments (replace real data with tokens)
- Use **anonymization** for data that no longer requires individual identification
- Reference: NPC-IC Joint Advisory No. 2025-001 on Privacy Enhancing Technologies (PETs)
- Reference: NPC Advisory No. 2025-02 on Privacy Engineering in Systems Life Cycle Processes

### Audit Logging Requirements

The system must maintain records that *(IRR, Rule VI, Sec. 26(c))*:

- Describe the data processing system
- Identify duties and responsibilities of those with access to personal data

**Each record must include** *(IRR, Rule VI, Sec. 26(c)(1-5))*:
- Purpose of processing
- Categories of data subjects
- Data flow information
- Time limits for disposal
- Description of security measures in place

**Operational log requirements:**
- "All security incidents and personal data breaches shall be documented through written reports" *(IRR, Rule IX, Sec. 41(b))*
- Implement **immutable audit logs** capturing: who accessed what data, when, from where, and for what purpose

---

## 4. Required Security Measures (Technical Controls)

### 4a. Organizational

#### Roles: PIC vs. PIP *(IRR, Rule I, Sec. 3(m)(n))*

| Role | Description |
|---|---|
| **Personal Information Controller (PIC)** | Decides *what* data is collected and the *purpose* of processing. The system owner/operator is typically the PIC. |
| **Personal Information Processor (PIP)** | Processes data on behalf of and under instruction of the PIC. Third-party service providers, cloud vendors, and API providers are usually PIPs. |

- Designate a **Data Protection Officer (DPO)** or compliance officer *(IRR, Rule VI, Sec. 26(a); NPC Advisory No. 2017-01)*

#### Data Sharing Agreements *(IRR, Rule IV, Sec. 20; NPC Circular No. 2020-03)*

- Data sharing for commercial purposes (including direct marketing) **must be covered by a Data Sharing Agreement (DSA)**
- Consent for data sharing is required **even when sharing with affiliates or parent companies**
- The DSA must establish adequate safeguards and uphold the rights of data subjects
- The DSA is subject to NPC review

#### Staff Access Policies *(IRR, Rule VI, Sec. 26(d))*

- Employees with access to personal data must operate under strict confidentiality
- Confidentiality obligation **continues after employment ends**
- Implement capacity building and training programs on privacy and security policies

---

### 4b. Physical

#### Server and Infrastructure Requirements *(IRR, Rule VI, Sec. 27)*

- Implement policies to monitor and limit access to server rooms, workstations, and facilities
- Secure workstations against natural disasters, power disturbances, external access, and similar threats
- Implement policies for transfer, removal, disposal, and re-use of electronic media
- For government systems: data centers must comply with DICT-prescribed standards *(IRR, Rule VII, Sec. 30)*
- Off-site access to SPI requires encryption using "the most secure encryption standard recognized by the Commission" *(IRR, Rule VII, Sec. 31(b)(2)(c))*

---

### 4c. Technical (Most Relevant to Developers)

#### Encryption at Rest and in Transit **[HIGH RISK]** *(IRR, Rule VI, Sec. 28(g))*

- Implement encryption "during storage and while in transit"
- Use "the most appropriate standard recognized by the information and communications technology industry" *(IRR, Rule VII, Sec. 30)*
- **Minimum standards:**
  - `TLS 1.2+` for all data in transit
  - `AES-256` or equivalent for data at rest
  - All hard drives storing personal data must be encrypted

#### Authentication and Password Requirements *(IRR, Rule VI, Sec. 28(g))*

- Implement "authentication process and other technical security measures that control and limit access"
- Enforce strong password policies (minimum complexity, rotation)
- Implement **multi-factor authentication (MFA)** for access to sensitive personal information
- For government systems: security clearance required before access is granted *(IRR, Rule VII, Sec. 31)*

#### Session Management

- Implement **session timeouts** for inactive users
- Invalidate sessions upon logout and password change
- Protect session tokens from hijacking — use `Secure`, `HttpOnly`, `SameSite` cookie flags

#### Input Validation and Injection Prevention *(IRR, Rule VI, Sec. 28(b))*

- Implement safeguards to "protect computer networks against accidental, unlawful or unauthorized usage, any interference which will affect data integrity"
- Sanitize **all** user inputs to prevent SQL injection, XSS, and other injection attacks
- Validate data types, lengths, and formats on **both client and server side**

#### API Security *(IRR, Rule VI, Sec. 28(b)(g))*

- Implement tokenization for API authentication (OAuth 2.0, JWT)
- Implement **rate limiting** to prevent abuse
- Encrypt all API communications (TLS)
- Validate and sanitize all API inputs
- Implement API versioning and deprecation policies

#### Logging and Monitoring *(IRR, Rule VI, Sec. 28(d))*

- Implement "regular monitoring for security breaches"
- Maintain "a process for identifying and accessing reasonably foreseeable vulnerabilities"
- Take "preventive, corrective, and mitigating action against security incidents"
- Log all: data access events, authentication events, and administrative actions

#### Vulnerability Management and Patching *(IRR, Rule VI, Sec. 28(d)(f))*

- Implement "a process for regularly testing, assessing, and evaluating the effectiveness of security measures"
- Conduct **Vulnerability Assessment Tests (VAT)** prior to deployment
- Keep firewall protection and OS security patches up-to-date
- Perform regular **penetration testing**

#### Data Backup and Recovery *(IRR, Rule VI, Sec. 28(e))*

- Implement "the ability to restore the availability and access to personal data in a timely manner in the event of a physical or technical incident"
- Maintain **encrypted backups** with tested restoration procedures
- Implement **disaster recovery plans** with defined RTOs and RPOs

---

## 5. Data Subject Rights – System Features You Must Build

> Reference: NPC Advisory No. 2021-01 on Data Subject Rights

For each right below, the system must provide a working technical mechanism.

---

### Right to Be Informed *(IRR, Rule VIII, Sec. 34(a))*

**The system must display or provide the following BEFORE or at the time of collection:**

- Description of personal data to be collected
- Purposes for processing (including profiling, direct marketing, data sharing)
- Basis of processing when not based on consent
- Scope and method of processing
- Recipients or classes of recipients
- Methods of automated access and the logic involved
- Identity and contact details of the PIC
- Period of storage
- Existence of data subject rights and how to exercise them

**Implementation:** Privacy notice page, consent modal, in-app notifications for processing changes.

**Response timeframe:** Before the entry of personal data into the processing system, or at the next practical opportunity *(IRR, Rule VIII, Sec. 34(a)(2))*

---

### Right to Access *(IRR, Rule VIII, Sec. 34(c))*

**The system must provide, upon demand:**

- Contents of personal data processed
- Sources from which data was obtained
- Names and addresses of recipients
- Manner of processing
- Reasons for disclosure to recipients
- Information on automated decision-making
- Date of last access and modification
- Identity and address of the PIC

**Implementation:** "My Data" dashboard, data export feature, access request form.

**Response timeframe:** Within a reasonable period — NPC guidance suggests **30 days** *(see NPC Circular No. 21-01)*

---

### Right to Rectification *(IRR, Rule VIII, Sec. 34(d))*

**The system must:**

- Allow data subjects to dispute inaccuracy and request correction
- Correct data "immediately and accordingly" unless the request is vexatious
- Maintain accessibility of both old and new information
- Notify recipients and third parties of the rectification

**Implementation:** Edit profile feature, data correction request form, propagation to downstream systems.

**Response timeframe:** Immediately upon valid request *(IRR, Rule VIII, Sec. 34(d))*

---

### Right to Erasure or Blocking *(IRR, Rule VIII, Sec. 34(e))*

**The system must support blocking, removal, or destruction when:**

- Data is incomplete, outdated, false, or unlawfully obtained
- Data is used for unauthorized purposes
- Data is no longer necessary for the original purpose
- Consent is withdrawn with no other legal ground
- Data is prejudicial to the data subject
- Processing is unlawful
- PIC/PIP violated data subject rights

**Implementation:** Account deletion feature, data purge mechanism.

> **Hard delete is required** unless legal retention obligations exist. Soft delete (blocking) is acceptable as an interim measure but must lead to permanent deletion.

**Response timeframe:** Upon "discovery and substantial proof" by the data subject *(IRR, Rule VIII, Sec. 34(e)(1))*

---

### Right to Data Portability *(IRR, Rule VIII, Sec. 36)*

**The system must:**

- Provide personal data "in an electronic or structured format that is commonly used and allows for further use by the data subject"
- Apply when data is processed by electronic means and in a structured format
- Primarily applies to data processed based on consent, contract, commercial purpose, or automated means

**Implementation:** Export feature supporting JSON, CSV, or XML. Implement a **"Download My Data"** button.

**Response timeframe:** Upon request; reasonable processing time (NPC may specify technical standards)

---

### Right to Object *(IRR, Rule VIII, Sec. 34(b))*

**The system must:**

- Allow data subjects to object to processing — including direct marketing, automated processing, and profiling
- **Cease processing upon objection** UNLESS: (1) data is needed pursuant to subpoena; (2) processing is for obvious or contractual purposes; (3) there is a legal obligation to continue
- Notify data subjects and provide opportunity to withhold consent upon changes to processing

**Implementation:** Opt-out toggles for marketing, unsubscribe links, objection request form, preference center.

**Response timeframe:** Processing must stop immediately upon valid objection *(IRR, Rule VIII, Sec. 34(b))*

---

### Right to Damages *(IRR, Rule VIII, Sec. 34(f))*

**The system must:**

- Maintain comprehensive audit trails to support accountability
- Log all processing activities, access events, and data modifications
- Preserve evidence of compliance

**Implementation:** Immutable audit logs, processing activity records, consent history. The NPC may award indemnity based on the New Civil Code *(IRR, Rule XII, Sec. 64)*.

**Response timeframe:** Claims may be filed at any time — retain logs sufficient to support investigation.

---

## 6. Privacy Impact Assessment (PIA) Triggers

### Systems Requiring a PIA **[PIA REQUIRED]**

A PIA shall be conducted for *(NPC Advisory No. 2025-02)*:

- **All new systems** that process personal data — conduct during conceptualization/design stage
- Systems processing **sensitive personal information** of any volume
- Systems involving **automated decision-making** that significantly affects data subjects *(IRR, Rule XI, Sec. 48)*
- Systems processing data of **1,000+ individuals** *(IRR, Rule XI, Sec. 46(a))*
- Systems involving **data sharing** with third parties — conduct before entering a DSA
- Systems involving **cross-border data transfers**
- Systems involving **profiling** or behavioral tracking
- Systems processing **children's data** *(NPC Advisory No. 2024-03)*
- Systems using **AI/machine learning** on personal data *(NPC Advisory No. 2024-04)*

### Key Questions Developers Must Answer During PIA

- What personal data does the system collect, and is each field necessary?
- What is the lawful basis for each processing activity?
- How does data flow through the system (collection → processing → storage → sharing → deletion)?
- What are the privacy risks at each stage of the data lifecycle?
- What security measures mitigate identified risks?
- How are data subject rights technically supported?
- What is the data retention schedule and deletion mechanism?
- Are there cross-border transfers, and what safeguards exist?
- What breach detection and response mechanisms are in place?

### NPC Submission Requirements

- Submit PIA results to the DPO for review
- DPO shall register the system with the NPC *(IRR, Rule XI, Sec. 47)*
- PIA documentation must be maintained and available for NPC review *(IRR, Rule XI, Sec. 49)*

---

## 7. NPC Registration Requirements

### **[NPC REGISTRATION REQUIRED]** — Which Systems Must Register

Registration with the NPC is required for *(IRR, Rule XI, Sec. 46-47; NPC Circular No. 17-01)*:

- Systems processing **sensitive personal information of at least 1,000 individuals**
- Systems of **government contractors** involving SPI of 1,000+ individuals *(IRR, Rule VII, Sec. 33)*
- Systems where processing is **likely to pose a risk to rights and freedoms** of data subjects
- Systems where processing is **not occasional**
- Organizations employing **250 or more persons** (unless exempt under Sec. 47)

### Data Protection Officer (DPO) Requirement

*(IRR, Rule VI, Sec. 26(a); NPC Advisory No. 2017-01; NPC Circular No. 2022-04)*

- **Every entity processing personal data** shall designate a DPO
- DPO's role in the SDLC includes:
  - Reviewing system designs for privacy compliance
  - Approving PIAs
  - Overseeing data subject rights implementation
  - Monitoring security measures
  - Serving as liaison with the NPC
- DPO contact details must be included in NPC registration and updated immediately upon changes

### What Registration Must Include *(IRR, Rule XI, Sec. 47(a))*

- Name and address of PIC/PIP and representative
- Purpose(s) of processing
- Description of data subject categories and data categories
- Recipients or categories of recipients
- Proposed transfers outside the Philippines
- General description of privacy and security measures
- Brief description of the data processing system
- Copy of all data governance, privacy, and security policies
- Attestation to relevant certifications
- Name and contact details of the DPO

---

## 8. Data Breach Response – What the System Must Support

### Breach Detection: Required Logs and Alerts *(IRR, Rule VI, Sec. 28(d))*

The system must implement:

- Real-time monitoring for unauthorized access attempts
- Alerts for anomalous data access patterns
- Intrusion detection/prevention systems (IDS/IPS)
- File integrity monitoring
- Database activity monitoring
- **Automated alerting to the DPO/security team** upon detection

### 72-Hour Notification Rule **[HIGH RISK]** *(IRR, Rule IX, Sec. 38(a))*

> "The Commission and affected data subjects shall be notified by the personal information controller within **seventy-two (72) hours** upon knowledge of, or when there is reasonable belief by the personal information controller or personal information processor that, a personal data breach requiring notification has occurred."

**Notification to NPC is required when** *(IRR, Rule IX, Sec. 38(b))*:

- Sensitive personal information **or** information enabling identity fraud is reasonably believed to have been acquired by an unauthorized person, **AND**
- Such acquisition is likely to give rise to a **real risk of serious harm** to any affected data subject

> Reference: NPC Circular No. 16-03, Personal Data Breach Management (December 15, 2016)

### Notification to Affected Data Subjects *(IRR, Rule IX, Sec. 39)*

The notification must include:

- Nature of the breach
- Personal data possibly involved
- Measures taken to address the breach
- Measures to reduce harm or negative consequences
- Contact details of PIC representative
- Assistance to be provided to affected data subjects

> Delay is permitted **only** to: determine scope, prevent further disclosures, or restore system integrity *(IRR, Rule IX, Sec. 40)*

### Breach Log Requirements *(IRR, Rule IX, Sec. 41)*

The system must maintain:

- Documentation of **ALL** security incidents and personal data breaches (including those not requiring notification)
- For breaches: facts surrounding the incident, effects, and remedial actions taken
- For other security incidents: aggregated data reports
- **Annual summary** submitted to the NPC
- Reports must be available upon NPC request **at any time**

---

## 9. Third-Party and API Integrations

### Sub-Processor Rules: What Contracts Must Cover *(IRR, Rule X, Sec. 43-44)*

Outsourcing contracts **must** stipulate that the PIP shall:

- Process data **only upon documented instructions** of the PIC
- Impose confidentiality obligations on all authorized personnel
- Implement appropriate security measures per the Act and IRR
- **Not engage another processor** without prior PIC instruction
- Assist the PIC in responding to **data subject rights requests**
- **Delete or return ALL personal data** after service ends (including all copies)
- Make all information available for **compliance audits**
- Immediately inform the PIC if an instruction infringes the Act

The contract must also specify: subject-matter and duration, nature and purpose, type of personal data, categories of data subjects, PIC obligations and rights, and **geographic location of processing** *(IRR, Rule X, Sec. 44(a))*.

### Cross-Border Data Transfer Restrictions *(IRR, Rule XII, Sec. 50; NPC Advisory No. 2024-01)*

- The PIC **remains accountable** for personal data transferred internationally
- Use "contractual or other reasonable means to provide a comparable level of protection" *(IRR, Rule XII, Sec. 50(a))*
- Proposed transfers outside the Philippines must be declared during NPC registration *(IRR, Rule XI, Sec. 47(a)(5))*
- Reference: NPC Advisory No. 2024-01 — Model Contractual Clauses for Cross-Border Transfers
- Reference: NPC Advisory No. 2021-02 — Guidance for Use of ASEAN Model Contract Clauses

### Cloud Hosting Compliance Considerations

- Cloud providers acting on PIC instructions are **Personal Information Processors**
- The PIC must ensure the cloud provider implements security measures per the Act *(IRR, Rule X, Sec. 43)*
- Geographic location of processing must be **specified in the contract** *(IRR, Rule X, Sec. 44(a))*
- Encryption must be maintained from the data center, in transit, and until the requesting party receives it
- Conduct due diligence on the cloud provider's **security certifications** and compliance posture

---

## 10. Prohibited Acts – What Your Code Must Never Do

| Section | Prohibited Act | Developer Anti-Pattern | Penalty (Personal Info) | Penalty (Sensitive PI) |
|---|---|---|---|---|
| **Sec. 25** | Unauthorized Processing | Processing without consent or legal basis; feature creep beyond declared purpose | 1–3 yrs + ₱500K–₱2M | 3–6 yrs + ₱500K–₱4M |
| **Sec. 26** | Accessing Due to Negligence | Weak access controls; no authentication; exposed endpoints; default credentials | 1–3 yrs + ₱500K–₱2M | 3–6 yrs + ₱500K–₱4M |
| **Sec. 27** | Improper Disposal | Unencrypted DB dumps in public storage; no secure deletion; abandoned servers | 6mo–2 yrs + ₱100K–₱500K | 1–3 yrs + ₱100K–₱1M |
| **Sec. 28** | Processing for Unauthorized Purposes | Using data for analytics or marketing not in declared purpose; selling user data | 1.5–5 yrs + ₱500K–₱1M | 2–7 yrs + ₱500K–₱2M |
| **Sec. 29** | Unauthorized Access or Intentional Breach | Backdoors; hardcoded credentials; intentional system compromise; bypassing access controls | 1–3 yrs + ₱500K–₱2M | 1–3 yrs + ₱500K–₱2M |
| **Sec. 30** | Concealment of Security Breaches | Suppressing breach alerts; not reporting to NPC; deleting breach evidence | 1.5–5 yrs + ₱500K–₱1M | 1.5–5 yrs + ₱500K–₱1M |
| **Sec. 31** | Malicious Disclosure | Intentionally leaking user data; disclosing false information about data subjects | 1.5–5 yrs + ₱500K–₱1M | 1.5–5 yrs + ₱500K–₱1M |
| **Sec. 32** | Unauthorized Disclosure | Sharing data with third parties without consent; API responses exposing other users' data | 1–3 yrs + ₱500K–₱1M | 3–5 yrs + ₱500K–₱2M |

> **Combination or Series of Acts** *(RA 10173, Sec. 33; IRR, Rule XIII, Sec. 60)*: 3–6 years + ₱1M–₱5M
>
> **Large-Scale** *(RA 10173, Sec. 34; IRR, Rule XIII, Sec. 62)*: Maximum penalty imposed when **100+ persons** are affected
>
> **Corporate Liability** *(IRR, Rule XIII, Sec. 61)*: Penalties imposed on responsible officers who participated in, or by gross negligence allowed, the commission of the crime

---

## 11. Developer Compliance Checklist

### Design Phase

- [ ] Identify all personal data the system will collect and classify each field (PI / SPI / Privileged) *(IRR, Rule I, Sec. 3)*
- [ ] Document the lawful basis for each processing activity *(IRR, Rule V, Sec. 21-22)*
- [ ] Conduct a Privacy Impact Assessment (PIA) **[PIA REQUIRED]**
- [ ] Define data flow diagrams showing collection, processing, storage, sharing, and deletion
- [ ] Establish a data retention schedule with automated deletion triggers *(IRR, Rule IV, Sec. 19(d))*
- [ ] Design consent mechanisms that are freely given, specific, informed, and time-bound
- [ ] Plan for all data subject rights: access, rectification, erasure, portability, objection
- [ ] Design role-based access control (RBAC) with least privilege principle
- [ ] Specify encryption standards for data at rest and in transit *(IRR, Rule VI, Sec. 28(g))*
- [ ] Plan breach detection, logging, and 72-hour NPC notification workflow
- [ ] Identify all third-party processors and plan contractual requirements *(IRR, Rule X, Sec. 44)*
- [ ] Determine if cross-border transfers occur and plan safeguards *(NPC Advisory No. 2024-01)*
- [ ] Determine if NPC registration is required **[NPC REGISTRATION REQUIRED]** *(IRR, Rule XI, Sec. 46)*
- [ ] Engage the DPO for design review *(NPC Advisory No. 2017-01)*
- [ ] Review NPC Advisory No. 2025-02 on Privacy Engineering in Systems Life Cycle Processes

### Development Phase

- [ ] Implement encryption at rest (`AES-256` or equivalent) and in transit (`TLS 1.2+`) *(IRR, Rule VI, Sec. 28(g))*
- [ ] Implement strong authentication with MFA for SPI access *(IRR, Rule VI, Sec. 28(g))*
- [ ] Implement input validation and injection prevention on all endpoints *(IRR, Rule VI, Sec. 28(b))*
- [ ] Implement session management: secure tokens, timeouts, invalidation on logout
- [ ] Build consent collection UI with granular opt-in and timestamp logging
- [ ] Build privacy notice display before data collection begins *(IRR, Rule VIII, Sec. 34(a))*
- [ ] Implement "My Data" dashboard — Right to Access *(IRR, Rule VIII, Sec. 34(c))*
- [ ] Implement data export feature (JSON/CSV) — Right to Portability *(IRR, Rule VIII, Sec. 36)*
- [ ] Implement profile edit feature — Right to Rectification *(IRR, Rule VIII, Sec. 34(d))*
- [ ] Implement account deletion / data purge — Right to Erasure *(IRR, Rule VIII, Sec. 34(e))*
- [ ] Implement opt-out mechanisms — Right to Object *(IRR, Rule VIII, Sec. 34(b))*
- [ ] Implement consent withdrawal mechanism as accessible as consent collection
- [ ] Implement immutable audit logging for all data access and modifications
- [ ] Implement API security: tokenization (OAuth 2.0 / JWT), rate limiting, input validation
- [ ] Enforce RBAC — ensure no unauthorized access to personal data
- [ ] Ensure **no hardcoded credentials**, backdoors, or debug endpoints in production code
- [ ] Implement secure data disposal mechanisms *(IRR, Rule IV, Sec. 19(d)(3))*
- [ ] Implement breach detection alerts and monitoring *(IRR, Rule VI, Sec. 28(d))*
- [ ] Avoid deceptive design patterns in consent UIs *(NPC Advisory No. 2023-01)*

### Pre-Launch / Testing Phase

- [ ] Conduct Vulnerability Assessment Test (VAT) and penetration testing *(IRR, Rule VI, Sec. 28(f))*
- [ ] Conduct Software Quality Assurance (SQA) review
- [ ] Verify all data subject rights features function correctly end-to-end
- [ ] Test consent flow: collection → withdrawal → propagation to downstream systems
- [ ] Test data deletion and anonymization procedures
- [ ] Test breach notification workflow: detection → assessment → 72-hour notification
- [ ] Verify encryption implementation at rest and in transit
- [ ] Review access control configurations — confirm least privilege enforcement
- [ ] Validate that audit logs capture all required events
- [ ] Confirm privacy notice is accurate, complete, and in plain language
- [ ] Obtain DPO sign-off on compliance readiness
- [ ] Submit NPC registration if required **[NPC REGISTRATION REQUIRED]** *(IRR, Rule XI, Sec. 47)*
- [ ] Notify NPC of automated processing operations if applicable *(IRR, Rule XI, Sec. 48)*
- [ ] Finalize Data Sharing Agreements with all third-party processors *(NPC Circular No. 2020-03)*
- [ ] Ensure **no test or dummy personal data** remains in the production environment

### Post-Launch / Operations Phase

- [ ] Monitor security logs and breach detection systems continuously *(IRR, Rule VI, Sec. 28(d))*
- [ ] Respond to data subject rights requests within required timeframes
- [ ] Maintain and update Records of Processing Activities *(IRR, Rule VI, Sec. 26(c))*
- [ ] Submit annual summary of security incidents and breaches to NPC *(IRR, Rule IX, Sec. 41(b))*
- [ ] Conduct regular security assessments and patch vulnerabilities *(IRR, Rule VI, Sec. 28(f))*
- [ ] Review and update privacy policies and notices as processing changes
- [ ] Enforce data retention schedule — delete data past the retention period
- [ ] Conduct periodic DPO audits of system compliance
- [ ] Retrain staff on privacy and security policies *(IRR, Rule VI, Sec. 26(d))*
- [ ] Review and update Data Sharing Agreements and processor contracts annually
- [ ] Report any personal data breach to NPC **within 72 hours** **[HIGH RISK]** *(IRR, Rule IX, Sec. 38(a))*
- [ ] Document all security incidents regardless of notification requirement *(IRR, Rule IX, Sec. 41(b))*
- [ ] Monitor NPC advisories and circulars for new compliance requirements
- [ ] Update NPC registration upon changes to DPO or processing activities

---

## References

This guide references the following laws, rules, and NPC issuances:

| Issuance | Subject |
|---|---|
| RA 10173 | Data Privacy Act of 2012 |
| IRR of RA 10173 (as amended) | Implementing Rules and Regulations |
| NPC Circular No. 16-01 | Security of Personal Data in Government Agencies |
| NPC Circular No. 16-03 | Personal Data Breach Management |
| NPC Circular No. 17-01 | Registration and Automated Decision-Making |
| NPC Circular No. 18-01 | Advisory Opinions |
| NPC Circular No. 18-02 | Compliance Checks |
| NPC Circular No. 20-02 | Cease and Desist Orders |
| NPC Circular No. 20-03 | Data Sharing Agreements |
| NPC Circular No. 21-01 | Rules of Procedure |
| NPC Circular No. 22-01 | Administrative Fines |
| NPC Circular No. 2022-04 | DPO Designation |
| NPC Advisory No. 2017-01 | Data Protection Officers |
| NPC Advisory No. 2021-01 | Data Subject Rights |
| NPC Advisory No. 2021-02 | ASEAN Model Contract Clauses |
| NPC Advisory No. 2023-01 | Deceptive Design Patterns |
| NPC Advisory No. 2024-01 | Model Contractual Clauses for Cross-Border Transfers |
| NPC Advisory No. 2024-03 | Child-Oriented Transparency |
| NPC Advisory No. 2024-04 | AI Systems Processing Personal Data |
| NPC Advisory No. 2025-01 | Data Sharing Agreements Clarification |
| NPC Advisory No. 2025-02 | Privacy Engineering in Systems Life Cycle Processes |
| NPC-IC Joint Advisory No. 2025-001 | Privacy Enhancing Technologies (PETs) |

---

*Last updated: June 2026 — For the latest NPC issuances, visit [privacy.gov.ph](https://www.privacy.gov.ph)*
