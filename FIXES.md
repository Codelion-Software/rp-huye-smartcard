# Fixes (14 Dec 2026)

1. Paths: the app now works in any folder (it was hardcoded to /rp-huye-smartcard/).
2. Removed unresolved Git merge-conflict markers from 8 files and .env.example.
3. Connected to the database (they still used the old browser-storage demo code):
   - admin: card requests, update approvals, info requests, bulk generation, QR verification, reports
   - student: dashboard, profile, payment, card requests, update request, info request,
     my card, notifications, messages
4. Top bar name, badges and notifications now load for all roles without 403 errors.
5. Uploaded photo links no longer depend on APP_URL.
6. Rejecting an info response now also rejects its linked update request.
7. database/seed.sql: wrong column name in card_template_settings.
