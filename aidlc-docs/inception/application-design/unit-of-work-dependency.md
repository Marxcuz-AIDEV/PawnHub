# Unit of Work Dependencies — Pawnshop Loan Monitoring System

## Dependency Matrix

```
         U1   U2   U3   U4   U5   U6   U7   U8   U9   U10  U11  U12
U1  (F)   -    -    -    -    -    -    -    -    -    -    -    -
U2  (C)   ●    -    -    -    -    -    -    -    -    -    -    -
U3  (L)   ●    ●    -    -    -    ●    -    -    -    -    -    -
U4  (I)   ●    -    ●    -    -    -    -    -    -    -    -    -
U5  (P)   ●    -    ●    ●    -    ●    -    -    -    -    -    -
U6  (Cf)  ●    -    -    -    -    -    -    -    -    -    -    -
U7  (N)   ●    -    ●    ●    -    -    -    -    -    -    -    -
U8  (A)   ●    -    ●    -    ●    -    ●    -    -    -    -    -
U9  (Cm)  ●    ●    ●    -    -    -    -    -    -    -    -    -
U10 (S)   ●    -    -    -    -    -    -    -    -    -    -    -
U11 (Cp)  ●    ●    -    -    -    -    -    -    -    -    -    -
U12 (R)   ●    ●    ●    ●    ●    ●    ●    ●    ●    -    ●    -
```

● = row unit depends on column unit

**Legend**: F=Foundation, C=Customer, L=Loan, I=Interest, P=Payment, Cf=Config, N=Notice/Grace, A=Auction, Cm=Compliance, S=Security, Cp=Complaint, R=Reports

---

## Critical Path (R1 MVP)

```
Unit 1 (Foundation) ──┬──→ Unit 2 (Customer) ──→ Unit 3 (Loan) ──→ Unit 4 (Interest) ──→ Unit 5 (Payment)
                      │                              ↑
                      └──→ Unit 6 (Configuration) ───┘
```

**Interpretation**:
- Unit 1 must complete first (everything depends on it)
- Unit 2 and Unit 6 can be developed **in parallel** after Unit 1
- Unit 3 requires both Unit 2 AND Unit 6 to be complete
- Unit 4 requires Unit 3
- Unit 5 requires Units 3, 4, and 6

**Critical path duration**: U1 (1 wk) → U2 (1.5 wk) → U3 (2.5 wk) → U4 (1 wk) → U5 (2 wk) = **~8 weeks**

**With parallelism** (4-6 devs): U1 (1 wk) → [U2 + U6 parallel] (1.5 wk) → U3 (2 wk) → [U4 + U5 partial parallel] (2 wk) = **~6.5 weeks**

---

## Development Sequence

### Sprint 1 (Week 1)
| Developer | Task |
|-----------|------|
| Dev 1-2 | Unit 1: Foundation & Auth (project setup, Docker, schema, auth, RBAC, quick login) |

### Sprint 2 (Week 2-3)
| Developer | Task |
|-----------|------|
| Dev 1 | Unit 2: Customer Module (CRUD, KYC, IDs, sanctions) |
| Dev 2 | Unit 6: Configuration Module (rate schedules, LTV, policies) |
| Dev 3 | Unit 1: Frontend foundation (login page, layout, routing, stores) |

### Sprint 3 (Week 3-5)
| Developer | Task |
|-----------|------|
| Dev 1-2 | Unit 3: Loan Origination (appraisal wizard, TILA, ticket, release) |
| Dev 3 | Unit 3: Loan Origination frontend (multi-step wizard, PDF display) |
| Dev 4 | Unit 2: Customer frontend (registration form, search, profile) |

### Sprint 4 (Week 5-6)
| Developer | Task |
|-----------|------|
| Dev 1 | Unit 4: Interest Engine (computation, scheduler, real-time display) |
| Dev 2-3 | Unit 5: Payments & Redemption (redeem, renew, partial, overpayment) |
| Dev 4 | Unit 5: Payment frontend (processing page, receipt) |

### Sprint 5 (Week 7)
| Developer | Task |
|-----------|------|
| All | Integration testing, bug fixes, E2E flow validation |
| All | CI/CD finalization, deployment to DigitalOcean staging |

---

## Inter-Unit Communication (Within Monolith)

Since all units live in the same Laravel application, communication is via:

| Pattern | Usage |
|---------|-------|
| **Direct Service Injection** | Primary method — services call other services via constructor DI |
| **Eloquent Relationships** | Models reference other models via FK relationships |
| **Domain Events** | Side effects triggered asynchronously (audit, compliance checks) |
| **Shared Enums** | Status values, role names, categories shared across modules |
| **Laravel Queue** | Heavy operations (PDF generation, report export) dispatched to queue |

### No Direct Cross-Module DB Queries
Services should NEVER directly query another module's tables. Always go through the owning module's service. Example:
- ❌ `PaymentService` directly querying `loans` table
- ✅ `PaymentService` calling `LoanService::getById()` 

---

## Shared Resources

| Resource | Owner | Consumers |
|----------|-------|-----------|
| `audit_logs` table | AuditService (Unit 1) | All units (via Observer) |
| `branches` table | BranchController (Unit 1) | All units |
| `employees` table | EmployeeController (Unit 1) | All units |
| Encryption key | EncryptionService (Unit 1) | Customer, Loan, Auction |
| Storage (DO Spaces) | StorageService (Unit 1) | Customer (IDs), Loan (photos), Notice (proofs) |
| PDF Generator | PdfGenerator (Unit 1) | Loan (ticket, TILA), Payment (receipt), Report |
| Notification alerts | NotificationService (Unit 1) | All units that generate alerts |

---

## Integration Test Points

| Test Point | Units Involved | What to Verify |
|-----------|---------------|----------------|
| Full loan origination | U1 + U2 + U3 + U6 | Customer → Appraisal → Rate lookup → TILA → Ticket → Release |
| Redemption flow | U1 + U3 + U4 + U5 | Loan exists → Interest computed → Payment → Status REDEEMED |
| Renewal flow | U1 + U3 + U4 + U5 + U6 | Existing loan → Pay/capitalize interest → New loan created |
| CTR detection | U1 + U3 + U9 | Loan ≥₱500k → Alert generated → Deadline set |
| KYC block | U1 + U2 + U3 | Expired KYC → Loan creation blocked |
| Sanctions block | U1 + U2 + U3 | Flagged customer → Loan creation blocked |
| Quick login | U1 | Each role → Correct dashboard → Correct permissions |
