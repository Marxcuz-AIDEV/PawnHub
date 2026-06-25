# Unit of Work ↔ Story Map — Pawnshop Loan Monitoring System

## R1 MVP Story Assignments

### Unit 1: Foundation & Auth
| Story ID | Story Title | Persona |
|----------|-------------|---------|
| US-X.4 | Quick Login (Development/Demo) | All roles |
| US-8.1 (partial) | Role-Based Access Control (framework) | System Admin |
| US-8.5 (partial) | Session Security (basic - timeout, lockout, MFA) | System |

**Additional non-story work**:
- Project scaffolding (Laravel + Vue + Docker)
- Database migrations (all R1 tables)
- Database seeders (branch, users, demo data)
- CI/CD pipeline
- Base frontend layout and routing

---

### Unit 2: Customer Module
| Story ID | Story Title | Persona |
|----------|-------------|---------|
| US-1.1 | New Customer Registration | Teller |
| US-1.2 | Sanctions List Screening | Compliance Officer |
| US-1.3 | KYC Update Reminder | Branch Manager |
| US-1.4 | Customer Search and Profile View | Teller |

---

### Unit 3: Loan Origination & Contracts
| Story ID | Story Title | Persona |
|----------|-------------|---------|
| US-2.1 | Item Appraisal and Documentation | Appraiser |
| US-2.2 | Interest Rate Selection | Appraiser |
| US-2.3 | Ownership Declaration | Teller |
| US-2.4 | TILA Disclosure Generation | Teller |
| US-2.5 | Service Charge Computation | Teller |
| US-2.6 | Pawn Ticket Generation | Teller |
| US-2.7 | Loan Release | Teller |
| US-2.8 | CTR Threshold Detection | Compliance Officer |
| US-CON.1 | Contract Generation | Teller |
| US-CON.2 | Contract Printing and Reprinting | Teller |
| US-CON.3 | Contract Amendment for Renewal | Teller |
| US-INV.1 | Item Intake and Storage Assignment | Teller |

---

### Unit 4: Interest Computation Engine
| Story ID | Story Title | Persona |
|----------|-------------|---------|
| US-3.1 | Monthly Interest Calculation | System |
| US-3.2 | Post-Maturity Interest Calculation | System |
| US-3.3 | Redemption Amount Display | Teller |

---

### Unit 5: Payments & Redemption
| Story ID | Story Title | Persona |
|----------|-------------|---------|
| US-5.1 | Loan Redemption Processing | Teller |
| US-5.2 | Loan Renewal Processing | Teller |
| US-5.3 | Partial Payment Processing | Teller |
| US-5.4 | Overpayment Detection | System |
| US-5.5 | Duplicate Payment Prevention | System |
| US-INV.2 | Inventory Search and Dashboard | Branch Manager |
| US-INV.3 | Item Release Recording | Teller |

---

### Unit 6: Configuration Module
| Story ID | Story Title | Persona |
|----------|-------------|---------|
| US-X.1 | Rate Schedule Configuration | Branch Manager |
| US-X.2 | LTV Range Configuration | Branch Manager |
| US-X.3 | Branch Policy Configuration | Branch Manager |

---

## R2 Story Assignments

### Unit 7: Grace Period & Notice Management
| Story ID | Story Title | Persona |
|----------|-------------|---------|
| US-4.1 | Automatic Status Transitions (MATURED→GRACE) | System |
| US-4.2 | Written Notice Generation | Branch Manager |
| US-4.3 | Newspaper Publication Tracking | Branch Manager |
| US-4.4 | Grace Period Expiry Alerts | Teller |

### Unit 8: Auction & Surplus
| Story ID | Story Title | Persona |
|----------|-------------|---------|
| US-6.1 | Auction Scheduling | Branch Manager |
| US-6.2 | Auction Result Recording | Branch Manager |
| US-6.3 | Surplus Proceeds Management | Compliance Officer |
| US-6.4 | Pactum Commissorium Prevention | System |

### Unit 9: AML Compliance (Full)
| Story ID | Story Title | Persona |
|----------|-------------|---------|
| US-7.1 | CTR Generation and Filing | Compliance Officer |
| US-7.2 | Suspicious Transaction Flagging | Compliance Officer |
| US-7.3 | Record Retention Enforcement | System |

### Unit 10: Security & Privacy Hardening
| Story ID | Story Title | Persona |
|----------|-------------|---------|
| US-8.1 (full) | Role-Based Access Control (DB-level) | System Admin |
| US-8.2 | Data Encryption (hardening) | System Admin |
| US-8.3 | Breach Notification Workflow | DPO |
| US-8.4 | Immutable Audit Trail (search/export) | Compliance Officer |
| US-8.5 (full) | Session Security (IP whitelist) | System |

---

## R3 Story Assignments

### Unit 11: Consumer Complaints
| Story ID | Story Title | Persona |
|----------|-------------|---------|
| US-9.1 | Complaint Logging | Teller |
| US-9.2 | Complaint Resolution Tracking | Branch Manager |

### Unit 12: Reporting & Dashboards
| Story ID | Story Title | Persona |
|----------|-------------|---------|
| US-10.1 | Regulatory Compliance Dashboard | Branch Manager |
| US-10.2 | Loan Portfolio Summary | Branch Manager |
| US-10.3 | AML Compliance Report | Compliance Officer |
| US-10.4 | Auction Proceeds Report | Branch Manager |

---

## Coverage Verification

| Metric | Count |
|--------|-------|
| Total stories | 52 |
| Stories assigned to units | 52 |
| Unassigned stories | 0 |
| R1 stories | 30 |
| R2 stories | 16 |
| R3 stories | 6 |
| Units (R1) | 6 |
| Units (R2) | 4 |
| Units (R3) | 2 |
| **Total units** | **12** |

All 46 stories are mapped to exactly one unit. No gaps.

---

## Unit Complexity Summary

| Unit | Stories | Complexity | Risk |
|------|---------|-----------|------|
| U1: Foundation | 3 (+ infra) | Medium | Low (well-understood patterns) |
| U2: Customer | 4 | Medium | Medium (encryption, sanctions matching) |
| U3: Loan Origination | 8 | High | High (multi-step workflow, legal compliance) |
| U4: Interest Engine | 3 | Medium | High (computation accuracy critical) |
| U5: Payments | 5 | High | High (financial transactions, edge cases) |
| U6: Configuration | 3 | Low | Low (CRUD with validation) |
| U7: Grace/Notice | 4 | Medium | Medium (date logic, notice compliance) |
| U8: Auction | 4 | High | High (legal procedures, pactum commissorium) |
| U9: Compliance | 3 | Medium | Medium (deadline tracking, report generation) |
| U10: Security | 5 | Medium | Medium (infrastructure, DB permissions) |
| U11: Complaints | 2 | Low | Low (standard CRUD + deadlines) |
| U12: Reports | 4 | Medium | Low (read-only aggregation) |
