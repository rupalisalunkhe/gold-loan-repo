# Daily Transaction Report - Automatic Balance Calculation

## Overview
The Daily Transaction Report now automatically calculates all opening balances from the loan and external loan databases. No manual entry or separate tables are needed.

## How It Works

### 1. **Cash Opening Balance**
Calculated from all transactions before the selected date:

**Formula:**
```
Cash Opening Balance = Total Cash Received - Total Cash Given
```

**Components:**
- **Cash In:** Sum of all cash interest payments before selected date
  - From: `interest_payments` table where `payment_mode = 'cash'`
  - Field: `total_amount_paid`

- **Cash Out:** Sum of all disbursed loans before selected date
  - From: `loans` table where `status = 'disbursed'`
  - Field: `loan_amount`

**Example:**
```
If selected date is 12-02-2026:
- All cash payments from 01-01-2020 to 11-02-2026: ₹500,000
- All loans disbursed from 01-01-2020 to 11-02-2026: ₹400,000
- Cash Opening Balance = ₹500,000 - ₹400,000 = ₹100,000
```

### 2. **Bank Opening Balance**
Calculated from all bank transactions before the selected date:

**Formula:**
```
Bank Opening Balance = Total Bank Payments Received
```

**Components:**
- **Bank In:** Sum of all bank/UPI/cheque payments before selected date
  - From: `interest_payments` table where `payment_mode IN ('bank', 'upi', 'cheque')`
  - Field: `total_amount_paid`

**Example:**
```
If selected date is 12-02-2026:
- All bank payments from 01-01-2020 to 11-02-2026: ₹300,000
- Bank Opening Balance = ₹300,000
```

### 3. **Packet Opening Balance**
Calculated from all gold packet movements before the selected date:

**Formula:**
```
Opening Packets = Packets Received - Packets Given Back
Opening Grams = Grams Received - Grams Given Back
```

**Components:**
- **Packets In:** All loans disbursed before selected date
  - From: `loans` table with `gold_packets` relation
  - Count: Number of loans
  - Weight: Sum of `net_weight` from `gold_packets`

- **Packets Out:** All closed loans before selected date
  - From: `interest_payments` table where `pre_closing_amount > 0`
  - Count: Number of closings
  - Weight: Sum of `net_weight` from related `gold_packets`

**Example:**
```
If selected date is 12-02-2026:
- Loans disbursed before date: 150 packets, 3000 grams
- Loans closed before date: 50 packets, 1000 grams
- Opening Balance = 100 packets, 2000 grams
```

## Today's Transactions

### Cash Transactions (Selected Date)
```
Opening Balance: (calculated above)
+ Receive Amount: Cash payments on selected date
- Given Amount: Loans disbursed on selected date
- Cash Deposit Bank: 0 (can be added manually if needed)
+ Withdrawal Cash Bank: 0 (can be added manually if needed)
= Closing Cash Balance
```

### Bank Transactions (Selected Date)
```
Opening Balance: (calculated above)
+ Deposit Amount: Bank/Cheque payments on selected date
- Withdrawal Amount: 0 (can be added manually if needed)
+ Online Amount In: UPI payments on selected date
- Online Amount Out: 0 (can be added manually if needed)
= Closing Bank Balance
```

### Packet Transactions (Selected Date)
```
Opening Balance: (calculated above)
+ Received PKT: New loans on selected date
- Given PKT: Closed loans on selected date
= Closing PKT & GRAM
```

## Database Tables Used

### 1. `loans` Table
- `loan_date` - Date of loan disbursement
- `loan_amount` - Amount disbursed
- `status` - Must be 'disbursed'
- Relation: `goldPacket` (for weight calculation)

### 2. `interest_payments` Table
- `payment_date` - Date of payment
- `total_amount_paid` - Total amount collected
- `payment_mode` - cash/bank/upi/cheque
- `pre_closing_amount` - If > 0, it's a closing transaction
- Relation: `loan.goldPacket` (for weight calculation)

### 3. `gold_packets` Table
- `net_weight` - Weight in grams
- `packet_no` - Packet identifier

## Advantages of This Approach

✅ **No Manual Entry Required** - Everything is calculated automatically
✅ **Always Accurate** - Based on actual transaction data
✅ **Historical Data** - Can view any date's transactions
✅ **No Separate Tables** - Uses existing loan and payment data
✅ **Audit Trail** - All calculations can be verified
✅ **Real-time Updates** - Opening balance updates as new transactions are added

## Payment Mode Mapping

| Payment Mode | Cash Transaction | Bank Transaction |
|--------------|------------------|------------------|
| cash         | ✅ Yes           | ❌ No            |
| bank         | ❌ No            | ✅ Yes           |
| upi          | ❌ No            | ✅ Yes (Online)  |
| cheque       | ❌ No            | ✅ Yes           |

## Example Scenario

**Date Selected: 15-02-2026**

### Opening Balances (All transactions before 15-02-2026):
- Cash payments received: ₹1,000,000
- Loans disbursed: ₹800,000
- **Cash Opening Balance: ₹200,000**

- Bank payments received: ₹500,000
- **Bank Opening Balance: ₹500,000**

- Packets received: 200 (4000g)
- Packets returned: 80 (1600g)
- **Packet Opening Balance: 120 packets, 2400g**

### Today's Transactions (15-02-2026):
- New loans: 5 (₹100,000, 100g)
- Cash interest: ₹50,000
- Bank interest: ₹30,000
- Closings: 2 (₹40,000, 40g)

### Closing Balances:
- **Cash Closing: ₹200,000 + ₹50,000 - ₹100,000 = ₹150,000**
- **Bank Closing: ₹500,000 + ₹30,000 = ₹530,000**
- **Packet Closing: 120 + 5 - 2 = 123 packets, 2460g**

## Notes

1. **External Loans:** Currently not included in calculations. Can be added if needed.
2. **Manual Adjustments:** Fields for cash deposit/withdrawal are set to 0 but can be made editable if needed.
3. **Date Range:** Calculations work for any date, past or future.
4. **Performance:** Optimized queries with proper indexing on date fields recommended.

---

**Status:** ✅ Fully automated calculation from existing database!
