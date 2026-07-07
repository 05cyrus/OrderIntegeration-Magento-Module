# Eighteentech_OrderIntegration

Production-ready REST integration module for **Adobe Commerce / Magento Open Source 2.4.x** that lets an
external system create orders and drive the full order lifecycle (status, invoice, shipment, tracking),
with **idempotent processing**, **complete request/response logging**, an **admin log grid**, and a
**configurable retry (re-push) mechanism** capped at a default of **3** automatic attempts.

It is built strictly on Magento **Service Contracts**, **Dependency Injection**, the **Repository
Pattern** and declarative schema — no `ObjectManager`, no hardcoded behaviour.

---

## 1. Endpoints

| # | Method & URL | Service contract | ACL resource |
|---|--------------|------------------|--------------|
| 1 | `POST /rest/V1/integration/order/create`   | `OrderManagementInterface::createOrder`        | `Eighteentech_OrderIntegration::order_create`   |
| 2 | `POST /rest/V1/integration/order/status`   | `OrderStatusManagementInterface::updateStatus` | `Eighteentech_OrderIntegration::order_status`   |
| 3 | `POST /rest/V1/integration/order/invoice`  | `InvoiceManagementInterface::createInvoice`    | `Eighteentech_OrderIntegration::invoice_create` |
| 4 | `POST /rest/V1/integration/order/shipment` | `ShipmentManagementInterface::createShipment`  | `Eighteentech_OrderIntegration::shipment_create`|
| 5 | `POST /rest/V1/integration/order/tracking` | `TrackingManagementInterface::updateTracking`  | `Eighteentech_OrderIntegration::tracking_update`|
| 6 | `GET  /rest/V1/integration/logs/:logId`    | `IntegrationLogRepositoryInterface::getById`   | `Eighteentech_OrderIntegration::log_view`       |
| 7 | `GET  /rest/V1/integration/logs`           | `IntegrationLogRepositoryInterface::getList`   | `Eighteentech_OrderIntegration::log_view`       |

Full request/response payloads with examples are in [`docs/API.md`](docs/API.md).

---

## 2. Authentication & security

* All endpoints require a Magento **Integration access token** sent as `Authorization: Bearer <token>`.
* Each route is bound to a granular **ACL resource** (see table above). Grant the relevant resources to
  the integration under **System → Extensions → Integrations**.
* **HTTPS only** — serve the REST API over TLS; tokens must never travel over plain HTTP.
* Unauthorized/forbidden requests are rejected by the Magento Web API framework with the standard
  **401 / 403** responses before any module code runs.
* **No PHP stack traces** are ever returned. Business failures return a structured error envelope; truly
  unexpected errors return a generic `INTERNAL_ERROR` while the full detail is written to
  `var/log/order_integration.log` and the integration log row.

### Response convention

Every endpoint returns the **same `ResultInterface` envelope** with HTTP `200`, and callers MUST inspect
the `success` flag:

```json
{ "success": true,  "message": "…", "order_id": 12, "increment_id": "000000012", … }
{ "success": false, "message": "…", "error_code": "OUT_OF_STOCK", "errors": ["SKU \"ABC\": …"] }
```

This keeps the documented success/failure schema stable for the client. (Authentication/authorization
failures are the exception — those are handled by the framework with 401/403.)

---

## 3. Installation

```bash
# Module lives at app/code/Eighteentech/OrderIntegration
bin/magento module:enable Eighteentech_OrderIntegration
bin/magento setup:upgrade            # creates the log table + custom order statuses
bin/magento setup:di:compile         # production
bin/magento setup:static-content:deploy
bin/magento cache:flush
```

### Create the integration token

1. **System → Extensions → Integrations → Add New Integration**.
2. Under **API**, grant the **Order Integration** resources you need.
3. **Activate** and copy the **Access Token**.
4. Send it as `Authorization: Bearer <token>` on every request.

### Mobile customer attribute

Customer mapping step 2 looks customers up by a mobile attribute. Set its code under
**Stores → Configuration → Integration → Order Integration → Customer Mapping → Mobile Customer
Attribute Code** (default `mobile_number`). Create that customer attribute if your store does not have
one already (it must be filterable so the repository search works).

---

## 4. Configuration

**Stores → Configuration → Integration → Order Integration**

| Group | Field | Default | Purpose |
|-------|-------|---------|---------|
| General | Enable Module | No | Master switch |
| General | Enable Debug Logging | No | Verbose file logging |
| Customer Mapping | Mobile Customer Attribute Code | `mobile_number` | Attribute for mobile lookup |
| Customer Mapping | Default Customer Group | General (1) | Group for created customers |
| Retry | Enable Retry Mechanism | Yes | Master retry switch |
| Retry | **Maximum Retry Count** | **3** | Hard cap on automatic retries |
| Retry | Retry Interval (Minutes) | 10 | Min gap between retries of one record |
| Retry | Enable Cron Retry | Yes | Allow cron to auto-process failures |
| Retry | Cron Batch Size | 50 | Records per cron run |
| Logging & Housekeeping | Enable Log Cleanup Cron | No | Prune old SUCCESS logs |
| Logging & Housekeeping | Success Log Retention (Days) | 90 | Retention window |
| Cron Schedules | 3 × crontab expressions | `*/10 * * * *`, `0 3 * * *` | Configurable schedules |

---

## 5. Order creation flow

1. Validate payload + idempotency (external order id).
2. Acquire a named lock on the external order id (prevents duplicate/concurrent creation).
3. **Customer mapping**: Email → Mobile attribute → Create (guest checkout is never used).
4. **Product validation**: exists, enabled, assigned to website, saleable, sufficient stock.
5. Build quote → assign store/customer → add items → addresses → validate shipping & payment methods →
   apply coupon (optional) → collect totals → place order.
6. Persist `ext_order_id`, optional order comment, send confirmation email (optional).
7. Log the request/response and return the uniform result.

If an order with the same `external_order_id` already exists, the existing order is returned
(`status: "duplicate"`) — **no duplicate order is created**, on first call or on any retry.

---

## 6. Order lifecycle / status mapping

`order/status` maps an external lifecycle key onto a Magento `{state, status}` and records an order
status-history comment. Custom statuses are created by the `AddOrderStatuses` data patch.

| External key | State | Status |
|--------------|-------|--------|
| `pending` | new | pending |
| `confirmed` | processing | confirmed* |
| `processing` | processing | processing |
| `invoice_created` | processing | processing |
| `packed` | processing | packed* |
| `ready_to_ship` | processing | ready_to_ship* |
| `shipment_created` | processing | processing |
| `dispatched` | processing | dispatched* |
| `in_transit` | processing | in_transit* |
| `out_for_delivery` | processing | out_for_delivery* |
| `delivered` | complete | delivered* |
| `cancelled` | canceled | canceled (uses `Order::cancel()` when possible) |
| `returned` | processing | returned* |
| `refunded` | closed | closed |
| `tracking_updated` | (unchanged) | (comment only) |

`*` = custom status created by this module. Keys are normalized (e.g. `"Out for Delivery"` →
`out_for_delivery`).

---

## 7. Retry (re-push) mechanism

* Every request is logged **before** processing.
* **Success** → log marked `success`, no retry.
* **Failure** → log marked `failed` with the error and the full request/response JSON.
* The cron (`eighteentech_order_integration_retry_creation` / `_retry_status`) picks up records that are
  `failed`/`retrying`, with `retry_count < max_retry_count`, older than the retry interval, and re-pushes
  them by **replaying the original request JSON** through the same service.
* Each attempt increments `retry_count` and stamps `last_retry_at`.
* When `retry_count` reaches the configured maximum (default **3**), the record becomes
  **`manual_action_required`** and the cron never touches it again.
* **Manual retry** is available from the admin grid (row action / mass action) and CLI. If the limit is
  already reached, the admin must use **Force Retry** to attempt again.

### Statuses

`pending`, `processing`, `success`, `failed`, `retrying`, `retry_exhausted`, `manual_action_required`.

---

## 8. Admin log grid

**Order Integration → Order Integration Logs**

* Full search / filter / sort / pagination on every column.
* Columns: Log ID, External Order ID, Magento Order ID, Increment ID, API Type, Status, Retry Count,
  Max Retry, Last Retry At, Customer Email, Error Message, Created At, Updated At.
* **View** action → request JSON, response JSON, error, retry metadata, and Retry / Force-Retry buttons.
* **Retry** row action and **Retry Selected** mass action.
* **Export** to CSV and Excel (built-in grid export).

---

## 9. CLI

```bash
# Process the whole retry queue (respects config + interval + max retry)
bin/magento eighteentech:order-integration:retry
bin/magento eighteentech:order-integration:retry --type=order_create --limit=20

# Retry a single log (force to exceed the max retry count)
bin/magento eighteentech:order-integration:retry --log-id=42
bin/magento eighteentech:order-integration:retry --log-id=42 --force

# Prune old successful logs (per retention config)
bin/magento eighteentech:order-integration:cleanup
```

---

## 10. Architecture

```
REST → Api\*ManagementInterface (webapi.xml)
        → Model\Api\*Management (thin facade)
            → Service\RequestProcessor   (logging, timing, exceptions, retry counters)
                → Service\Handler\*Handler (RequestHandlerInterface — business logic)
                    → Service\{OrderResolver, CustomerResolver, ProductValidator,
                               QuoteBuilder, StatusMapper, IdempotencyGuard, OrderItemMapper}

Retry: Cron / Console / Admin → Service\Retry\RetryProcessor
            → Service\Retry\RetryDispatcher (rebuild typed request from stored JSON)
            → Service\RequestProcessor (re-run, advance retry counters)
```

The facade → processor → handler split keeps the DI graph acyclic and lets the live path and the retry
path share the exact same business logic.

---

## 11. Compatibility & notes

* Adobe Commerce / Magento Open Source **2.4.x**, PHP **8.1+**.
* Tracking URLs are stored in the shipment track `description` field (no native URL column).
* `refunded` updates the order status/state only; issue an actual credit memo for a real refund.
* The uniform `success`-envelope response (HTTP 200) is intentional — always branch on `success`.
