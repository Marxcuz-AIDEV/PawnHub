# Requirements Clarification Questions

I detected 1 missing answer and several ambiguities in your responses that need clarification before I can proceed.

---

## Missing Answer

## Question 11 (Original)
How will sanctions list screening be implemented?

A) Integration with a commercial screening API (e.g., Refinitiv, LexisNexis)
B) Manual upload of sanctions list files (UN/OFAC CSV downloads) — system matches locally
C) Build screening interface with mock data — integrate real source later
X) Other (please describe after [Answer]: tag below)

[Answer]: B (Manual upload of sanctions list files — local matching. Most common for PH pawnshops at this scale.)

---

## Ambiguity 1: Interest Rate Flexibility (Q4)
Your response "be flexible, all is possible" indicates you want a configurable interest rate system. I need to understand the implementation priority.

### Clarification Question 1
What should the interest rate configuration look like?

A) System supports a rate schedule table — Branch Manager configures rates per item category AND per loan amount tier. Appraiser selects from the configured options when creating a loan.
B) System provides a default rate per category that the appraiser can override within a min/max range set by Branch Manager.
C) Fully manual — appraiser enters any rate, system only enforces the BSP "not unconscionable" limit.
X) Other (please describe after [Answer]: tag below)

[Answer]: A (Rate schedule table — industry standard for multi-branch pawnshops)

---

## Ambiguity 2: Loan-to-Value Configuration (Q5)
Your response "D combination of all" indicates a layered approach. I need to understand the hierarchy.

### Clarification Question 2
How should the loan-to-value (LTV) percentage be determined at transaction time?

A) Branch Manager sets a configurable min/max LTV range per item category. Appraiser chooses the actual LTV within that range based on item condition and discretion.
B) System calculates a suggested LTV based on category + condition, but appraiser can override within branch manager's configured limits.
C) Fixed table of LTV ranges per category — no override allowed.
X) Other (please describe after [Answer]: tag below)

[Answer]: A (Branch Manager sets range, appraiser selects — standard approach)

---

## Ambiguity 3: Partial Payment Flexibility (Q6)
Your response "Flexible. must be flexible." indicates partial payments should be supported but configurable. I need to understand what "flexible" means here.

### Clarification Question 3
How should partial payments be configured?

A) Branch Manager configures partial payment policy per branch: (1) whether partial payments are allowed, (2) whether they extend maturity, (3) minimum partial payment amount
B) Always allowed with no extension — Branch Manager only configures minimum partial payment amount
C) Always allowed — system offers teller the choice to extend maturity or not at time of payment
X) Other (please describe after [Answer]: tag below)

[Answer]: A (Branch Manager configurable policy — most flexible for multi-branch operations)

---

## Potential Concern: Timeline vs. Quality Gates (Q24 vs Q19-Q22)

You selected a **1-2 month** MVP timeline for a **40-story, 10-epic** production system with **full QA rules, full code review, full CI/CD, and security compliance** enforcement, built by a **medium team (4-6 devs)**.

This is an extremely aggressive timeline for a regulated financial system. I want to confirm your expectations.

### Clarification Question 4
Given the scope and quality requirements, which approach do you prefer?

A) Stick with 1-2 months — deliver MVP as P0 epics only (Epic 1, 2, 3, 5 — core pawn lifecycle), then deliver P1 and P2 epics in subsequent releases
B) Stick with 1-2 months — deliver all 10 epics but with relaxed quality gates (partial QA, skip code review SLA)
C) Extend timeline to 3-4 months — deliver all 10 epics with full quality enforcement
D) Extend timeline to 5-6 months — deliver all 10 epics with full quality enforcement plus hardening
X) Other (please describe after [Answer]: tag below)

[Answer]: A (MVP P0 first in 1-2 months, then P1/P2 in subsequent releases — responsible approach for regulated system)

---

**Instructions**: Please fill in all [Answer]: tags with your letter choice. Let me know when you're done.
