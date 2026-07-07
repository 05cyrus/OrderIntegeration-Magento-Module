# Order Integration — API Reference

Base URL: `https://<host>/rest`
Auth header (all endpoints): `Authorization: Bearer <integration-access-token>`
Content type: `application/json`

All write endpoints return the **uniform result envelope**:

```json
{
  "success": true,
  "status": "processing",
  "message": "Order created successfully.",
  "error_code": null,
  "errors": [],
  "order_id": 15,
  "increment_id": "000000015",
  "customer_id": 7,
  "external_order_id": "EXT-1001",
  "entity_id": null,
  "entity_increment_id": null,
  "log_id": 42
}
```

On failure:

```json
{
  "success": false,
  "status": null,
  "message": "Product validation failed: SKU \"ABC\": product does not exist.",
  "error_code": "PRODUCT_NOT_FOUND",
  "errors": ["SKU \"ABC\": product does not exist."],
  "order_id": null,
  "increment_id": null,
  "customer_id": null,
  "external_order_id": "EXT-1001",
  "entity_id": null,
  "entity_increment_id": null,
  "log_id": 43
}
```

> Always branch on `success`. HTTP status is `200` for both success and handled business failures;
> `401/403` indicate authentication/authorization problems handled by Magento.

---

## 1. Create Order — `POST /V1/integration/order/create`

### Request

```json
{
  "request": {
    "external_order_id": "EXT-1001",
    "store_id": 1,
    "customer_group_id": 1,
    "customer": {
      "email": "jane.doe@example.com",
      "firstname": "Jane",
      "lastname": "Doe",
      "mobile": "+919812345678"
    },
    "billing_address": {
      "firstname": "Jane",
      "lastname": "Doe",
      "street": ["221B Baker Street"],
      "city": "London",
      "region": "Greater London",
      "postcode": "NW16XE",
      "country_id": "GB",
      "telephone": "+449812345678"
    },
    "shipping_address": {
      "firstname": "Jane",
      "lastname": "Doe",
      "street": ["221B Baker Street"],
      "city": "London",
      "region": "Greater London",
      "postcode": "NW16XE",
      "country_id": "GB",
      "telephone": "+449812345678"
    },
    "items": [
      { "sku": "24-MB01", "qty": 2, "price": 34.0 },
      { "sku": "24-WB04", "qty": 1 }
    ],
    "shipping_method": "flatrate_flatrate",
    "payment_method": "checkmo",
    "coupon_code": "SUMMER10",
    "order_comment": "Imported from ERP order EXT-1001",
    "send_email": false,
    "max_retry_count": 3,
    "metadata": { "source": "erp", "channel": "wholesale" }
  }
}
```

| Field | Required | Notes |
|-------|----------|-------|
| `external_order_id` | yes | Idempotency key |
| `store_id` / `store_code` | one recommended | Defaults to the default store |
| `customer` | yes | Email → Mobile → Create mapping |
| `billing_address` | yes | |
| `shipping_address` | for physical | Omitted for fully virtual orders |
| `items[]` | yes | `price` optional (catalog price if omitted) |
| `shipping_method` | for physical | e.g. `flatrate_flatrate` |
| `payment_method` | yes | Must be active for the store, e.g. `checkmo` |
| `coupon_code` | no | Applied if valid; ignored otherwise |
| `max_retry_count` | no | Per-request override of the configured max |
| `metadata` | no | Flat string→string map, logged & echoed |

### Success response

```json
{ "success": true, "status": "pending", "message": "Order created successfully.",
  "order_id": 15, "increment_id": "000000015", "customer_id": 7,
  "external_order_id": "EXT-1001", "log_id": 42 }
```

### Duplicate (idempotent) response

```json
{ "success": true, "status": "duplicate",
  "message": "Order already exists for this external order id; existing order returned.",
  "order_id": 15, "increment_id": "000000015", "external_order_id": "EXT-1001", "log_id": 44 }
```

---

## 2. Update Order Status — `POST /V1/integration/order/status`

Identify the order by **one** of `order_id`, `increment_id`, `external_order_id`.

```json
{
  "request": {
    "external_order_id": "EXT-1001",
    "status": "dispatched",
    "comment": "Handed over to carrier",
    "notify_customer": true,
    "is_visible_on_front": true
  }
}
```

Supported `status` values: `pending`, `confirmed`, `processing`, `invoice_created`, `packed`,
`ready_to_ship`, `shipment_created`, `dispatched`, `in_transit`, `out_for_delivery`, `delivered`,
`cancelled`, `returned`, `refunded`, `tracking_updated`.

```json
{ "success": true, "status": "dispatched", "message": "Order status updated to \"Dispatched\".",
  "order_id": 15, "increment_id": "000000015", "external_order_id": "EXT-1001", "log_id": 45 }
```

---

## 3. Create Invoice — `POST /V1/integration/order/invoice`

```json
{
  "request": {
    "increment_id": "000000015",
    "external_invoice_id": "INV-9001",
    "items": [ { "sku": "24-MB01", "qty": 2 } ],
    "capture": false,
    "comment": "Invoiced by ERP",
    "notify_customer": true
  }
}
```

* Omit `items` to invoice everything still invoiceable.
* If the order is already fully invoiced, the existing invoice is returned (`status: "duplicate"`) — no
  duplicate invoice is created.

```json
{ "success": true, "status": "processing", "message": "Invoice 000000010 created.",
  "order_id": 15, "increment_id": "000000015",
  "entity_id": 10, "entity_increment_id": "000000010", "log_id": 46 }
```

---

## 4. Create Shipment — `POST /V1/integration/order/shipment`

```json
{
  "request": {
    "increment_id": "000000015",
    "external_shipment_id": "SHP-7001",
    "items": [ { "sku": "24-MB01", "qty": 2 } ],
    "tracks": [
      { "carrier_code": "custom", "title": "Blue Dart", "track_number": "BD123456789",
        "tracking_url": "https://track.bluedart.com/BD123456789" }
    ],
    "comment": "Packed & shipped",
    "notify_customer": true
  }
}
```

* Omit `items` to ship everything still shippable.
* If the order is already fully shipped, the existing shipment is returned (`status: "duplicate"`).

```json
{ "success": true, "status": "processing", "message": "Shipment 000000005 created.",
  "order_id": 15, "increment_id": "000000015",
  "entity_id": 5, "entity_increment_id": "000000005", "log_id": 47 }
```

---

## 5. Update Tracking — `POST /V1/integration/order/tracking`

```json
{
  "request": {
    "increment_id": "000000015",
    "shipment_increment_id": "000000005",
    "carrier_code": "custom",
    "title": "Blue Dart",
    "track_number": "BD123456789",
    "tracking_url": "https://track.bluedart.com/BD123456789",
    "status": "in_transit",
    "comment": "In transit to destination hub",
    "notify_customer": false
  }
}
```

* `shipment_increment_id` is optional (defaults to the latest shipment; a shipment is created if none
  exists and the order is shippable).
* An existing track with the same `track_number` is **updated in place** (no duplicate track).
* `status` is optional; when present the order status is also updated.

```json
{ "success": true, "status": "in_transit",
  "message": "Tracking number \"BD123456789\" recorded on shipment 000000005.",
  "order_id": 15, "increment_id": "000000015",
  "entity_id": 5, "entity_increment_id": "000000005", "log_id": 48 }
```

---

## 6. Read Logs

```
GET /V1/integration/logs/42
GET /V1/integration/logs?searchCriteria[filter_groups][0][filters][0][field]=status&searchCriteria[filter_groups][0][filters][0][value]=failed&searchCriteria[pageSize]=20
```

`getById` returns one `IntegrationLog` object; `getList` returns the standard
`items / search_criteria / total_count` envelope.

---

## Error codes

`INVALID_PAYLOAD`, `MODULE_DISABLED`, `CUSTOMER_NOT_FOUND`, `CUSTOMER_CREATION_FAILED`,
`PRODUCT_NOT_FOUND`, `PRODUCT_DISABLED`, `PRODUCT_NOT_IN_WEBSITE`, `PRODUCT_NOT_SALEABLE`,
`OUT_OF_STOCK`, `INSUFFICIENT_QTY`, `INVALID_SHIPPING_METHOD`, `INVALID_PAYMENT_METHOD`,
`INVALID_COUPON`, `DUPLICATE_EXTERNAL_ORDER_ID`, `CONCURRENT_REQUEST`, `ORDER_NOT_FOUND`,
`ORDER_IDENTIFIER_MISSING`, `DUPLICATE_INVOICE`, `CANNOT_INVOICE`, `DUPLICATE_SHIPMENT`,
`CANNOT_SHIP`, `INVALID_TRACKING_DATA`, `INVALID_STATUS`, `QUOTE_ERROR`, `RETRY_NOT_ALLOWED`,
`RETRY_LIMIT_REACHED`, `INTERNAL_ERROR`.

---

## curl example

```bash
curl -sS -X POST "https://example.com/rest/V1/integration/order/create" \
  -H "Authorization: Bearer <token>" \
  -H "Content-Type: application/json" \
  -d '{"request":{"external_order_id":"EXT-1001","store_id":1,
       "customer":{"email":"jane.doe@example.com","firstname":"Jane","lastname":"Doe","mobile":"+919812345678"},
       "billing_address":{"firstname":"Jane","lastname":"Doe","street":["221B Baker Street"],"city":"London","region":"Greater London","postcode":"NW16XE","country_id":"GB","telephone":"+449812345678"},
       "shipping_address":{"firstname":"Jane","lastname":"Doe","street":["221B Baker Street"],"city":"London","region":"Greater London","postcode":"NW16XE","country_id":"GB","telephone":"+449812345678"},
       "items":[{"sku":"24-MB01","qty":2}],
       "shipping_method":"flatrate_flatrate","payment_method":"checkmo"}}'
```
