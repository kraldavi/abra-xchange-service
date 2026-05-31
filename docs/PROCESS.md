# Process flow: ABRA + e-shop + Xchange

This document describes the data and operation flow between the e-shop, ABRA system, and Xchange service.

---

## 1. E-shop

The customer creates an order in the e-shop, which starts the entire process.

---

## 2. Received order (in ABRA)

- The order from the e-shop is automatically transferred to ABRA.
- The transfer is handled by the *OPES* connector.

---

## 3. Review – stock sub-cards

- The order is split into individual stock items.
- Their quantities and availability are checked.
- If some items need to be purchased, the process continues to the next step.
- Processing continues only when:
    - the order is fully paid,
    - it has an assigned SUK,
    - it is marked as an *Xchange* purchase.

---

## 4. Create issued purchase order

An issued purchase order is created from the received order (to buy the required items).

---

## 5. Serial number processing

A license key is purchased via *Xchange*.

---

## 6. Goods receipt

A goods receipt is automatically created based on the issued purchase order.

---

## 7. Insert serial number

The purchased serial number from *Xchange* (license key) is then inserted into the goods receipt.

---

## 8. Run ABRA script "Online prodej"

- The **Online prodej** script is executed for further automated processing.
- An order may contain multiple items, not all of which are intended for online sale – this must be taken into account.

---

## Sequence diagram

```mermaid
sequenceDiagram
    participant Customer
    participant Eshop
    participant ABRA
    participant Xchange

    Customer->>Eshop: Create order
    Eshop->>ABRA: Received order (OPES)
    ABRA->>ABRA: Review stock cards
    ABRA->>ABRA: Check SUK, paid, Xchange flag
    ABRA->>ABRA: Create issued purchase order
    ABRA->>Xchange: Purchase license key
    Xchange-->>ABRA: Serial number (key)
    ABRA->>ABRA: Create goods receipt
    ABRA->>ABRA: Insert serial number into goods receipt
    ABRA->>ABRA: Run Online prodej script
```

---

## Flow diagram

```mermaid
flowchart TD
    A[E-shop - Create order] --> B[Received order in ABRA]
    B --> C[Review stock cards]
    C --> D{Paid and marked as Xchange?}
    D -- Yes --> E[Create issued purchase order]
    E --> F[Purchase key via Xchange]
    F --> G[Create goods receipt]
    G --> H[Insert serial number into goods receipt]
    H --> I[Run ABRA Online prodej script]
    D -- No --> Z[End / waiting]
```
