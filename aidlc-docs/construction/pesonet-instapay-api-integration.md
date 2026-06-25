# PESONet & InstaPay API Integration Documentation

## Pawnshop Loan Monitoring System — Automated Bank Transfer Module

---

## 1. Overview

This document defines the API integration design for automated disbursement of loan proceeds to customer bank accounts via the Philippine payment rails:

| Channel | Purpose | Speed | Cutoff | Max Amount |
|---------|---------|-------|--------|-----------|
| **InstaPay** | Real-time transfers | Instant (< 15 sec) | 24/7 | ₱50,000 per transaction |
| **PESONet** | Batch transfers | Same-day (if before cutoff) or next business day | 3:00 PM PHT | No limit |

**Decision rule in our system:**
- If amount ≤ ₱50,000 → use **InstaPay** (instant)
- If amount > ₱50,000 → use **PESONet** (batch, next-day)

---

## 2. Architecture

```
┌────────────────────────┐
│  Pawnshop LMS          │
│  (Disbursements Module)│
└──────────┬─────────────┘
           │ REST API (HTTPS)
           v
┌────────────────────────┐
│  Bank Partner API      │
│  (e.g., UnionBank,     │
│   BPI Open Banking,    │
│   PayMongo, Brankas)   │
└──────────┬─────────────┘
           │
    ┌──────┴──────┐
    │             │
    v             v
┌────────┐  ┌─────────┐
│InstaPay│  │ PESONet │
│(RTGS)  │  │ (Batch) │
└────────┘  └─────────┘
    │             │
    v             v
┌────────────────────────┐
│  Customer's Bank       │
│  (BDO, BPI, Metrobank) │
└────────────────────────┘
```

---

## 3. API Endpoints (Our System)

### 3.1 Initiate Transfer

```
POST /api/v1/disbursements/{disbursement_id}/transfer
```

**Headers:**
```
Authorization: Bearer {token}
Content-Type: application/json
```

**Request Body:**
```json
{
  "channel": "INSTAPAY",         // or "PESONET"
  "amount": 15000.00,
  "currency": "PHP",
  "recipient": {
    "bank_code": "BDO",          // BSP bank code
    "account_number": "001234567890",
    "account_name": "Juan Santos Dela Cruz"
  },
  "reference": "MNL-2026-000001",
  "remarks": "Pawn loan proceeds - Ticket MNL-2026-000001",
  "source_account": "PAWNSHOP-OPERATING-001"
}
```

**Response (Success):**
```json
{
  "success": true,
  "data": {
    "transaction_id": "TXN-20260623-001",
    "channel": "INSTAPAY",
    "status": "PROCESSING",
    "amount": 15000.00,
    "fee": 25.00,
    "net_amount": 15000.00,
    "recipient_bank": "BDO",
    "recipient_account": "****7890",
    "reference_number": "IPAY-2026062300123",
    "estimated_arrival": "2026-06-23T10:05:00+08:00",
    "created_at": "2026-06-23T10:04:45+08:00"
  }
}
```

**Response (Error):**
```json
{
  "success": false,
  "error_code": "TRANSFER_FAILED",
  "error_message": "Recipient account not found or inactive",
  "bank_error_code": "ACCT_NOT_FOUND"
}
```

---

### 3.2 Check Transfer Status

```
GET /api/v1/disbursements/{disbursement_id}/transfer-status
```

**Response:**
```json
{
  "success": true,
  "data": {
    "transaction_id": "TXN-20260623-001",
    "status": "COMPLETED",        // PROCESSING | COMPLETED | FAILED | REVERSED
    "channel": "INSTAPAY",
    "amount": 15000.00,
    "reference_number": "IPAY-2026062300123",
    "completed_at": "2026-06-23T10:04:58+08:00",
    "bank_reference": "BDO-REF-789012"
  }
}
```

---

### 3.3 Webhook — Transfer Status Update

Our system registers a webhook with the bank partner to receive status updates:

```
POST /api/v1/webhooks/transfer-status
```

**Webhook Payload (from bank partner):**
```json
{
  "event": "transfer.completed",
  "transaction_id": "TXN-20260623-001",
  "reference": "MNL-2026-000001",
  "status": "COMPLETED",
  "completed_at": "2026-06-23T10:04:58+08:00",
  "bank_reference": "BDO-REF-789012",
  "signature": "sha256=abc123..."
}
```

**Our system on webhook receipt:**
1. Verify HMAC signature
2. Update disbursement status → COMPLETED
3. Record bank_reference
4. Notify customer (in-app alert)
5. Log in audit trail

---

## 4. Bank Partner API (Third-Party)

### Option A: UnionBank Open Finance API

**Base URL:** `https://api.unionbankph.com/partners/v3`

| Endpoint | Method | Purpose |
|----------|--------|---------|
| `/instapay/transfers` | POST | Initiate InstaPay transfer |
| `/pesonet/transfers` | POST | Initiate PESONet transfer |
| `/transfers/{id}/status` | GET | Check status |
| `/accounts/balance` | GET | Check pawnshop operating account balance |

**Authentication:** OAuth 2.0 (Client Credentials)
```
POST /oauth/token
Content-Type: application/x-www-form-urlencoded

grant_type=client_credentials
&client_id={CLIENT_ID}
&client_secret={CLIENT_SECRET}
```

**InstaPay Transfer Request:**
```json
POST /partners/v3/instapay/transfers
{
  "senderRefId": "MNL-2026-000001",
  "tranRequestDate": "2026-06-23",
  "amount": {
    "currency": "PHP",
    "value": "15000.00"
  },
  "sender": {
    "name": "PAWNSHOP LMS INC",
    "address": {
      "line1": "123 Rizal Ave",
      "city": "Manila"
    }
  },
  "beneficiary": {
    "accountNumber": "001234567890",
    "name": "JUAN SANTOS DELA CRUZ",
    "bankCode": "010530667"  // BDO InstaPay bank code
  },
  "remarks": "Pawn loan proceeds"
}
```

### Option B: Brankas (Multi-Bank Aggregator)

**Base URL:** `https://api.brankas.com/v1`

Brankas provides a single API that routes to any Philippine bank:

```json
POST /v1/send
{
  "amount": 15000,
  "currency": "PHP",
  "channel": "instapay",       // or "pesonet"
  "destination": {
    "bank_code": "BDO",
    "account_number": "001234567890",
    "account_name": "Juan Santos Dela Cruz"
  },
  "reference_id": "MNL-2026-000001",
  "callback_url": "https://api.pawnshop-lms.com/api/v1/webhooks/transfer-status"
}
```

### Option C: PayMongo (Simplified)

PayMongo offers disbursement via their Payouts API:

```json
POST /v1/payouts
{
  "data": {
    "attributes": {
      "amount": 1500000,         // In centavos
      "description": "Pawn loan proceeds - MNL-2026-000001",
      "bank_code": "bdo",
      "account_number": "001234567890",
      "account_name": "Juan Santos Dela Cruz"
    }
  }
}
```

---

## 5. BSP Bank Codes (Philippine Banks)

| Bank | InstaPay Code | PESONet Code |
|------|---------------|--------------|
| BDO Unibank | 010530667 | ABORPH2X |
| BPI | 010040018 | BABORPH2 |
| Metrobank | 010269996 | MABORPH2 |
| Landbank | 010350025 | LBPEPHM2 |
| PNB | 010080010 | PNBAPHM2 |
| UnionBank | 010589988 | UBPHPHMM |
| RCBC | 010280028 | RCBCPHM2 |
| Security Bank | 010360036 | SECBPHM2 |
| EastWest Bank | 010599994 | EWBCPHM2 |
| China Bank | 010100013 | CHBKPHM2 |
| GCash (CIMB) | 010379996 | — |
| Maya (PayMaya) | 010579999 | — |

---

## 6. Environment Configuration

```bash
# .env — Bank Transfer Configuration

# Channel selection
TRANSFER_PROVIDER=unionbank       # unionbank | brankas | paymongo | manual

# UnionBank API
UBP_BASE_URL=https://api.unionbankph.com/partners/v3
UBP_CLIENT_ID=
UBP_CLIENT_SECRET=
UBP_SOURCE_ACCOUNT=

# Brankas API
BRANKAS_BASE_URL=https://api.brankas.com/v1
BRANKAS_API_KEY=
BRANKAS_SECRET_KEY=

# PayMongo API
PAYMONGO_BASE_URL=https://api.paymongo.com/v1
PAYMONGO_SECRET_KEY=

# Webhook
TRANSFER_WEBHOOK_SECRET=         # HMAC verification key

# Fees
INSTAPAY_FEE=25.00              # Per transaction fee
PESONET_FEE=50.00               # Per transaction fee
FEE_CHARGED_TO=PAWNSHOP         # PAWNSHOP | CUSTOMER
```

---

## 7. Laravel Service Implementation

```php
// app/Services/Transfer/TransferService.php

interface TransferServiceInterface
{
    public function initiateTransfer(Disbursement $disbursement): TransferResult;
    public function checkStatus(string $transactionId): TransferStatus;
}

class TransferService implements TransferServiceInterface
{
    public function initiateTransfer(Disbursement $disbursement): TransferResult
    {
        // 1. Determine channel
        $channel = $disbursement->amount <= 50000 ? 'INSTAPAY' : 'PESONET';

        // 2. Get provider (from config)
        $provider = $this->getProvider(); // UnionBank | Brankas | PayMongo

        // 3. Build request
        $request = [
            'amount' => $disbursement->amount,
            'recipient_bank' => $disbursement->bank_code,
            'recipient_account' => $disbursement->account_number,
            'recipient_name' => $disbursement->account_name,
            'reference' => $disbursement->ticket_number,
            'channel' => $channel,
        ];

        // 4. Call provider API
        $response = $provider->send($request);

        // 5. Update disbursement
        $disbursement->update([
            'status' => 'PROCESSING',
            'channel' => $channel,
            'transaction_id' => $response->transactionId,
            'fee' => $channel === 'INSTAPAY' ? 25.00 : 50.00,
        ]);

        // 6. Log in audit
        $this->auditService->log(/* ... */);

        return $response;
    }
}
```

---

## 8. Transfer Flow States

```
PENDING → PROCESSING → COMPLETED
    │          │
    │          └→ FAILED (bank rejected)
    │                 │
    │                 └→ RETRY (max 3 attempts)
    │
    └→ CANCELLED (by Branch Manager)
```

---

## 9. Reconciliation

Daily reconciliation job (`TransferReconciliationJob`):

1. Query all disbursements with status = PROCESSING older than 30 minutes (InstaPay) or 24 hours (PESONet)
2. Call bank API to check actual status
3. Update our records accordingly
4. Flag discrepancies for Branch Manager review
5. Generate daily reconciliation report

---

## 10. Security Requirements

| Requirement | Implementation |
|-------------|----------------|
| API keys encrypted at rest | `.env` + Laravel Crypt |
| HTTPS only | TLS 1.2+ enforced |
| Webhook signature verification | HMAC-SHA256 |
| IP whitelisting for webhooks | Middleware |
| Idempotency keys | Prevent duplicate transfers |
| Rate limiting | 10 transfers/minute max |
| Audit trail | Every transfer logged |
| Dual authorization | BM initiates, system executes |
| Amount limits | Daily limit per branch (configurable) |
| Cool-down period | 5 minutes between transfers to same account |

---

## 11. Current Implementation Status

| Feature | Status | Notes |
|---------|--------|-------|
| Manual transfer workflow | ✅ Done | BM triggers, marks complete manually |
| InstaPay integration | 🔲 Ready for integration | Requires bank partner onboarding |
| PESONet integration | 🔲 Ready for integration | Requires bank partner onboarding |
| Webhook receiver | 🔲 Designed | Endpoint defined, awaiting partner |
| Reconciliation | 🔲 Designed | Job ready to implement |
| Provider switching | ✅ Config-based | `TRANSFER_PROVIDER` env variable |

**Current mode: MANUAL** — Branch Manager uses the Disbursements module to track transfers and manually processes them via the pawnshop's bank portal. Switch to automated mode once bank API credentials are obtained.
