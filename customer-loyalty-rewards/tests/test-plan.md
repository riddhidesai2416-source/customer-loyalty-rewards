# Manual Test Plan

Record actual results only after running each test. Initial status is NOT RUN.

| ID | Test | Expected result | Actual result | Status |
|---|---|---|---|---|
| T01 | Register valid customer | Account created | Not run | NOT RUN |
| T02 | Register duplicate email | Rejected | Not run | NOT RUN |
| T03 | Login valid credentials | Correct portal opens | Not run | NOT RUN |
| T04 | Login invalid credentials | Error shown | Not run | NOT RUN |
| T05 | Redeem valid QR | Points credited once | Not run | NOT RUN |
| T06 | Redeem same QR again | Rejected and logged | Not run | NOT RUN |
| T07 | Submit invalid QR | Rejected and logged | Not run | NOT RUN |
| T08 | Submit disabled QR | Rejected | Not run | NOT RUN |
| T09 | Check points balance | Matches transaction sum | Not run | NOT RUN |
| T10 | Redeem with insufficient points | Rejected | Not run | NOT RUN |
| T11 | Redeem available reward | Code created, points deducted, stock decremented | Not run | NOT RUN |
| T12 | Redeem out-of-stock reward | Rejected | Not run | NOT RUN |
| T13 | Customer opens admin page | HTTP 403 | Not run | NOT RUN |
| T14 | Customer requests another user's data | No cross-user access | Not run | NOT RUN |
| T15 | Admin adds product | Product saved | Not run | NOT RUN |
| T16 | Generate multiple QR codes | Unique random tokens generated | Not run | NOT RUN |
| T17 | Disable QR | Not implemented in current UI | Not run | NOT RUN |
| T18 | Fraud log | Suspicious attempt recorded | Not run | NOT RUN |
