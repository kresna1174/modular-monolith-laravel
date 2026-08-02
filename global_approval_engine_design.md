# Global Approval Engine: Architectural Design Document

This document outlines the architectural design and database schema for the **Global Dynamic Approval Engine**. The engine is designed to be highly generic, reusable, and modular, capable of handling approval workflows for any module in the system (e.g., Vendor Activation, Purchase Requisition, Purchase Order, etc.).

---

## 1. Core Workflow Scenarios

The engine handles three distinct approval assignment strategies:

```mermaid
graph TD
    Start[Proses Pengajuan Dimulai] --> CheckStep{Cek Aturan Step}
    
    CheckStep -->|1. User-Selected PIC| S1[Membaca User ID yang dikirim oleh Requestor]
    CheckStep -->|2. Admin-Configured User| S2[Membaca User ID tetap dari Approval Rules]
    CheckStep -->|3. Admin-Configured Role| S3[Membaca Role ID dari Approval Rules]
    
    S1 --> Resolve[Tentukan Siapa yang Berhak Mengapprove]
    S2 --> Resolve
    S3 --> Resolve
```

1. **User-Selected PIC (Dynamic Selection):** The request initiator dynamically selects the approval PIC for a specific step during the submission process.
2. **Admin-Configured User (Fixed User):** The admin sets a specific, fixed user who must approve a given step in the template.
3. **Admin-Configured Role (Role-Based / Position-Based):** The admin assigns the approval step to an entire role/position. Any user possessing that role is authorized to approve.

### Consensual Rules: "First-In Wins" (OR-Type)
For steps where multiple users are authorized to approve (e.g., Role-based steps with 10 users having that role), the engine implements the **"First-In Wins" (OR) Skenario**:
* Only **one person** among the authorized pool needs to approve.
* Once the first user approves, the step is completed, a history record is logged for that user, and the request immediately advances to the next step (or changes to `APPROVED` if it was the final step).
* The remaining authorized users no longer need to perform any action.

---

## 2. Global Database Schema Design

```
+------------------+          +----------------------------------+
|  approval_rules  |          |        approval_requests         |
+------------------+          +----------------------------------+
| id               |          | id                               |
| source_type      |          | source_type                      |
| step_number      |          | source_id                        |
| name             |          | current_step_number              |
| approver_type    |          | status (PENDING/APPROVED/...)    |
| target_id (null) |          +-----------------+----------------+
+--------+---------+                            |
         |                                      | 1
         | 1                                    |
         |                                      | *
         | *                                    v
+--------v-------------------------+  +---------+------------------------+
|   approval_request_users         |  |    approval_request_histories    |
+----------------------------------+  +----------------------------------+
| id                               |  | id                               |
| request_id                       |  | request_id                       |
| step_number                      |  | step_number                      |
| user_id (resolved approver)      |  | approver_user_id                 |
+----------------------------------+  | status (APPROVED/REJECTED/...)   |
                                      | comment                          |
                                      +----------------------------------+
```

### A. Template Configuration Table
#### `approval_rules`
* `id` (Primary Key)
* `source_type` (String, e.g., `'VENDOR_ACTIVATION'`, `'PURCHASE_REQUISITION'`)
* `step_number` (Integer, sequence order e.g., 1, 2, 3)
* `name` (String, step label e.g., "Finance Review")
* `approver_type` (Enum: `'USER'`, `'ROLE'`, `'DYNAMIC_USER'`)
* `approver_target_id` (BigInteger, nullable)

### B. Transaction Instance Tables
#### `approval_requests`
* `id` (Primary Key)
* `source_type` (String, e.g., `'VENDOR_ACTIVATION'`)
* `source_id` (BigInteger, the unique identifier of the target document, e.g., `vendor_id`)
* `current_step_number` (Integer, active step, default: 1)
* `status` (Enum: `'PENDING'`, `'APPROVED'`, `'REJECTED'`, `'REVISION'`)

#### `approval_request_users`
* `id` (Primary Key)
* `request_id` (Foreign Key to `approval_requests`)
* `step_number` (Integer)
* `user_id` (BigInteger, resolved User ID assigned to approve this step)

#### `approval_request_histories`
* `id` (Primary Key)
* `request_id` (Foreign Key to `approval_requests`)
* `step_number` (Integer)
* `approver_user_id` (BigInteger, the User ID who performed the action)
* `status` (Enum: `'APPROVED'`, `'REJECTED'`, `'REVISION'`)
* `comment` (Text, optional rationale comment)
* `created_at` (Timestamp)

---

## 3. Step-by-Step Approval Verification & Transition

### Step 1: Verification (Authorize Access)
When a user attempts to approve an active request:
1. Retrieve the active `current_step_number` and `source_type` from `approval_requests`.
2. Look up the corresponding rule in `approval_rules`.
3. Check authorization:
   * **`USER` type:** Check if `Auth::user()->id === rule->approver_target_id`.
   * **`DYNAMIC_USER` type:** Check if `Auth::user()->id === approval_request_users.user_id` for that request and step.
   * **`ROLE` type:** Fetch Role IDs of the logged-in user. Verify if `rule->approver_target_id` exists in their roles list.

### Step 2: Transition Action (First-In Wins)
If authorized and approved:
1. Create a log in `approval_request_histories` with `approver_user_id = Auth::user()->id`.
2. Check if a subsequent step exists in `approval_rules` (i.e. `step_number = current_step_number + 1` for that `source_type`).
3. **If a next step exists:**
   * Update `current_step_number = current_step_number + 1` in `approval_requests`.
4. **If it was the final step:**
   * Update `status = 'APPROVED'` in `approval_requests`.
   * Trigger the callback/event to the source module (e.g. set vendor state to active).

---

## 4. Concrete Data Simulation

### Context Setup
* **Users:** User `1` (Budi), User `2` (Siti - Manager), User `3` (Joko - Director)
* **Roles:** Role `10` (Finance Approver). Both User `2` (Siti) and User `3` (Joko) have this role.

### A. Template Configuration (`approval_rules`)
```sql
-- Admin configures a 2-step approval workflow for Vendor Activation
INSERT INTO approval_rules (id, source_type, step_number, name, approver_type, approver_target_id) VALUES
(1, 'VENDOR_ACTIVATION', 1, 'Initial Verification', 'DYNAMIC_USER', NULL),
(2, 'VENDOR_ACTIVATION', 2, 'Final Approver Group', 'ROLE', 10);
```

### B. Transacting Request Initiation (`approval_requests`)
*Vendor ID `95` is submitted for activation. The requestor selects User `1` (Budi) to review Step 1.*
```sql
-- Request created at step 1
INSERT INTO approval_requests (id, source_type, source_id, current_step_number, status) VALUES
(101, 'VENDOR_ACTIVATION', 95, 1, 'PENDING');

-- Map the dynamic approver for step 1
INSERT INTO approval_request_users (id, request_id, step_number, user_id) VALUES
(1, 101, 1, 1);
```

### C. Processing Step 1 (User-Selected Approval)
* User `1` (Budi) calls the approval endpoint. Budi is authorized because he matches the record in `approval_request_users` for Step 1.
* Budi approves:
```sql
-- 1. Log the history
INSERT INTO approval_request_histories (request_id, step_number, approver_user_id, status, comment) VALUES
(101, 1, 1, 'APPROVED', 'Legal documents look clean.');

-- 2. Increment step number to 2
UPDATE approval_requests SET current_step_number = 2 WHERE id = 101;
```

### D. Processing Step 2 (First-In Wins Role Approval)
* Step 2 requires Role ID `10` (Finance Approver).
* Both User `2` (Siti) and User `3` (Joko) have Role `10` and are authorized to approve.
* User `2` (Siti) approves first:
```sql
-- 1. Log the history for User 2 (Siti)
INSERT INTO approval_request_histories (request_id, step_number, approver_user_id, status, comment) VALUES
(101, 2, 2, 'APPROVED', 'Budget and compliance verified.');

-- 2. Since step 2 is the final step, update status to APPROVED
UPDATE approval_requests SET status = 'APPROVED' WHERE id = 101;
```
*The workflow is complete. User `3` (Joko) does not need to approve, and the vendor is activated.*
