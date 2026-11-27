# Assumptions

Assignment requirements are distinguished from implementation choices.

| Topic | Assumption used | Reason |
|---|---|---|
| Points per product | Admin enters points on product creation | Flexible product rules |
| QR expiry | Optional; generated demo codes do not expire | Assignment does not define duration |
| QR usage | One QR token can be claimed once | Prevent duplicate rewards |
| Multiple scans | Customer may claim multiple different valid QR tokens | Supports multiple purchases |
| Points expiry | No expiry in this version | Simplifies customer balance policy |
| Lost QR | No manual customer claim; factory investigates offline | Prevents unverified point grants |
| Out-of-stock reward | Redemption disabled by stock check | Prevents overselling |
| Suspicious attempts | Log for admin review; no automatic accusation | A failed scan alone is not proof of fraud |
| Corrections | Points table supports adjustment type, but admin correction UI is not included yet | Preserve transaction traceability |
| Reward approval | Automatic redemption | Simplest initial workflow |
| Batch tracking | Table exists; batch management UI is not yet included | Schema prepared for extension |
| QR label printing | Browser print from generated labels | Easy local printing |
