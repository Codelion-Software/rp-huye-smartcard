# RP Huye SmartCard
## Student Identification & Management System
### Rwanda Polytechnic – Huye College

---

## How to Run

This is a **frontend-only prototype** using HTML5, CSS3, and Vanilla JavaScript.  
No server, database, or build tool is required.

**Simply open `index.html` in any modern browser:**

```
rp-huye-smartcard/
└── index.html   ← Open this file
```

> **Tip:** Use a local server (VS Code Live Server, Python `http.server`, etc.) for the best experience.  
> Camera-based QR scanning requires `http://localhost` or `https://` — not `file://`.

---

## Demo Credentials

### Administration Panel
| Role | Email | Password |
|------|-------|----------|
| Super Administrator | `admin@rp.ac.rw` | `Admin@123` |
| Card Management Officer | `cards@rp.ac.rw` | `Card@123` |
| Registrar | `registrar@rp.ac.rw` | `Reg@1234` |
| Student Affairs | `affairs@rp.ac.rw` | `Aff@1234` |
| Dept Admin (ICT) | `dept.ict@rp.ac.rw` | `Dept@123` |

### Student Portal
| Registration No | Password | Student Name |
|-----------------|----------|--------------|
| `25RP10198` | `Student@123` | Kevin ISHIMWE |
| `25RP11291` | `Student@123` | Amina UMUTONIWASE |
| `24RP20045` | `Student@123` | Eric NIYONZIMA |
| `26RP40011` | `Student@123` | Chantal BIZIMANA |

---

## Project Structure

```
rp-huye-smartcard/
│
├── index.html                  ← Login page (Admin + Student tabs)
│
├── css/
│   ├── variables.css           ← CSS design tokens (colours, spacing, etc.)
│   ├── style.css               ← Base styles & utilities
│   ├── components.css          ← Reusable UI components
│   ├── admin.css               ← Admin panel layout & sidebar
│   ├── cards.css               ← Student ID card template styles
│   ├── student.css             ← Student portal styles
│   └── responsive.css          ← Mobile/tablet breakpoints
│
├── js/
│   ├── storage.js              ← localStorage data layer + demo data seeding
│   ├── auth.js                 ← Demo authentication (NOT production secure)
│   ├── app.js                  ← Core utilities, Toast, Confirm, Sidebar, helpers
│   ├── validation.js           ← Form validation engine
│   ├── qr-generator.js         ← QR code generation wrapper (qrcode.js)
│   ├── qr-scanner.js           ← Camera QR scanning wrapper (html5-qrcode)
│   ├── pdf-generator.js        ← PDF export + print wrapper (jsPDF + html2canvas)
│   └── notifications.js        ← Notification send/receive logic
│
├── admin/                      ← 15 Administration Panel pages
│   ├── dashboard.html          ← Stats, charts, quick actions, activity feed
│   ├── students.html           ← Student list with search/filter/bulk select
│   ├── add-student.html        ← Add / Edit student form
│   ├── student-details.html    ← Full student profile with tabs
│   ├── departments.html        ← Department management
│   ├── programmes.html         ← Programme management
│   ├── academics.html          ← Academic years, semesters, levels, intakes
│   ├── card-management.html    ← Card generator wizard + card preview + table
│   ├── bulk-generation.html    ← Multi-student card generation
│   ├── card-requests.html      ← Review and process card requests
│   ├── qr-verification.html    ← QR scan (camera + manual) verification
│   ├── notifications.html      ← Send notifications to students
│   ├── reports.html            ← Analytics with charts and CSV export
│   ├── activity-logs.html      ← Full audit log
│   └── settings.html           ← College info, card settings, password change
│
└── student/                    ← 7 Student Portal pages
    ├── dashboard.html          ← Welcome banner, card status, notifications
    ├── profile.html            ← View personal & academic details
    ├── my-card.html            ← Digital ID card with flip, download, print
    ├── card-requests.html      ← Submit and track card requests
    ├── notifications.html      ← All/unread notification centre
    ├── support.html            ← FAQ accordion + contact form
    └── settings.html           ← Password change, notification preferences
```

---

## Key Features

### Administration Panel
- Role-based login (5 admin roles)
- Dashboard with Chart.js analytics (trend, department, card status, level charts)
- Full student CRUD with photo upload, all required fields, duplicate reg no prevention
- **Student ID Card Generator** — 4-step wizard reproducing the actual RP Huye card design
- Card front: RP logo, student photo, all fields, QR code, Principal signature, watermark
- Card back: College property notice, address, contact info, found-return notice
- QR code generated per card with unique verification reference
- QR verification page with camera scan (requires localhost/HTTPS) + manual entry
- Bulk card generation with department/programme/year filters and progress bar
- Card lifecycle management (activate, deactivate, replace)
- Card request management (approve, reject, process)
- Notification broadcast (all, department, individual student)
- Reports with Chart.js bar + doughnut charts, CSV export
- Activity audit log for all admin actions

### Student Portal
- Student login via registration number
- Dashboard showing admission details (AIS-style), card status, notifications
- Same ID card template as admin panel (flip animation, front + back)
- PDF download via jsPDF + html2canvas
- Card request submission with 5-step status tracker
- Notification centre with read/unread filtering
- FAQ accordion support page
- Correction request submission to Registrar

### Integration
- All data shared via localStorage between both portals
- Cards generated by admin appear instantly in student My Card page
- Requests submitted by students appear in admin Card Requests
- Notifications sent by admin appear in student Notification Centre

---

## Third-Party Libraries (CDN)

| Library | Version | Purpose |
|---------|---------|---------|
| Bootstrap | 5.3.2 | UI framework |
| Bootstrap Icons | 1.11.3 | Icon set |
| Chart.js | 4.4.0 | Dashboard charts |
| QRCode.js | 1.0.0 | QR code generation |
| html5-qrcode | 2.3.8 | Camera QR scanning |
| html2canvas | 1.4.1 | Card screenshot for PDF |
| jsPDF | 2.5.1 | PDF generation |

---

## Important Notes

1. **Frontend prototype only** — authentication, QR verification, and data persistence are simulated.
2. **Not production secure** — no real encryption, server-side validation, or database.
3. **Camera scanning** requires `http://localhost` or `https://` (browser security restriction).
4. **Data persists** in `localStorage` — use the "Reset Data" button on the dashboard to restore demo data.
5. **Future PHP/MySQL integration** — the data layer is in `js/storage.js` and can be replaced with API calls.

---

## Future Backend Integration Requirements

To convert this to a production system, replace `js/storage.js` with:

- **PHP REST API** for all CRUD operations
- **MySQL database** with proper schema (students, cards, requests, users, notifications, logs)
- **PHP sessions** or JWT tokens for real authentication
- **Server-side QR verification** endpoint
- **Email notifications** via PHP mailer
- **File upload** for student photos (PHP multipart handling)
- **PDF generation** via PHP TCPDF or Dompdf (server-side)

---

*RP Huye SmartCard v1.0 — Frontend Prototype*  
*Rwanda Polytechnic – Huye College, 2026*
