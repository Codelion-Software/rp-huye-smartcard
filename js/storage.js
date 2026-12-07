/* ============================================================
   RP HUYE SMARTCARD – Storage & Demo Data Module
   Manages localStorage persistence and seed data
   ============================================================ */

'use strict';

const STORAGE_KEYS = {
  STUDENTS:     'rp_students',
  DEPARTMENTS:  'rp_departments',
  PROGRAMMES:   'rp_programmes',
  ACADEMICS:    'rp_academics',
  CARDS:        'rp_cards',
  REQUESTS:     'rp_card_requests',
  NOTIFICATIONS:'rp_notifications',
  ACTIVITY_LOG: 'rp_activity_log',
  SETTINGS:     'rp_settings',
  CURRENT_USER: 'rp_current_user',
  ADMIN_USERS:  'rp_admin_users',
  STUDENT_UPDATES: 'rp_student_updates',
  PAYMENTS:     'rp_card_payments',
  OUTBOX:       'rp_message_outbox',
  CARD_INFO_REQUESTS: 'rp_card_info_req',
};

/* ── CARD FEES (RWF) ── */
const CARD_FEES = { 'new-card': 2000, 'replacement': 3000 };

/* ── SEED DEPARTMENTS ── */
const SEED_DEPARTMENTS = [
  { id:'D001', code:'ICT', name:'Information and Communication Technology', hod:'Dr. Jean Pierre NSHIMIYIMANA', students:0, programmes:['P001','P002'], createdAt:'2024-01-15', status:'active', description:'Covers computing, networking, and software development programmes.' },
  { id:'D002', code:'ENG', name:'Engineering', hod:'Eng. Alice UWIMANA', students:0, programmes:['P003','P004'], createdAt:'2024-01-15', status:'active', description:'Mechanical, Electrical and Civil Engineering disciplines.' },
  { id:'D003', code:'BUS', name:'Business and Management', hod:'Dr. Patrick HABIMANA', students:0, programmes:['P005','P006'], createdAt:'2024-01-15', status:'active', description:'Commerce, accounting and entrepreneurship programmes.' },
  { id:'D004', code:'AGR', name:'Agriculture', hod:'Agr. Marie MUKAMANA', students:0, programmes:['P007'], createdAt:'2024-01-15', status:'active', description:'Crop science, animal production, and agribusiness.' },
  { id:'D005', code:'HSC', name:'Health Sciences', hod:'Dr. Emmanuel BIZIMANA', students:0, programmes:['P008'], createdAt:'2024-01-15', status:'active', description:'Nursing, public health, and community health.' },
  { id:'D006', code:'TOU', name:'Tourism and Hospitality', hod:'Ms. Diane UWASE', students:0, programmes:['P009'], createdAt:'2024-01-15', status:'active', description:'Tourism management and hotel administration.' },
];

/* ── SEED PROGRAMMES ── */
const SEED_PROGRAMMES = [
  { id:'P001', code:'DIT',  name:'Diploma in Information Technology',              deptId:'D001', duration:3, level:'Advanced Diploma', status:'active', students:0 },
  { id:'P002', code:'DCN',  name:'Diploma in Computer Networking',                  deptId:'D001', duration:3, level:'Advanced Diploma', status:'active', students:0 },
  { id:'P003', code:'DME',  name:'Diploma in Mechanical Engineering',               deptId:'D002', duration:3, level:'Advanced Diploma', status:'active', students:0 },
  { id:'P004', code:'DEE',  name:'Diploma in Electrical Engineering',               deptId:'D002', duration:3, level:'Advanced Diploma', status:'active', students:0 },
  { id:'P005', code:'DBA',  name:'Diploma in Business Administration',              deptId:'D003', duration:2, level:'Diploma',          status:'active', students:0 },
  { id:'P006', code:'DAC',  name:'Diploma in Accounting',                           deptId:'D003', duration:2, level:'Diploma',          status:'active', students:0 },
  { id:'P007', code:'DCP',  name:'Diploma in Crop Production',                      deptId:'D004', duration:2, level:'Diploma',          status:'active', students:0 },
  { id:'P008', code:'DNG',  name:'Advanced Diploma in Nursing',                     deptId:'D005', duration:3, level:'Advanced Diploma', status:'active', students:0 },
  { id:'P009', code:'DTH',  name:'Diploma in Tourism and Hotel Management',         deptId:'D006', duration:2, level:'Diploma',          status:'active', students:0 },
];

/* ── SEED ACADEMIC YEARS ── */
const SEED_ACADEMICS = {
  years: [
    { id:'AY001', label:'2023-2024', current:false, startDate:'2023-09-01', endDate:'2024-08-31' },
    { id:'AY002', label:'2024-2025', current:false, startDate:'2024-09-01', endDate:'2025-08-31' },
    { id:'AY003', label:'2025-2026', current:false, startDate:'2025-09-01', endDate:'2026-08-31' },
    { id:'AY004', label:'2026-2027', current:true,  startDate:'2026-09-01', endDate:'2027-08-31' },
  ],
  semesters: [
    { id:'S1', name:'Semester 1', months:'September – January' },
    { id:'S2', name:'Semester 2', months:'February – June' },
    { id:'S3', name:'Trimester / Recess', months:'July – August' },
  ],
  levels: [
    { id:'L1', name:'Level 4 Year 1', shortName:'L4Y1' },
    { id:'L2', name:'Level 4 Year 2', shortName:'L4Y2' },
    { id:'L3', name:'Level 5 Year 1', shortName:'L5Y1' },
    { id:'L4', name:'Level 5 Year 2', shortName:'L5Y2' },
    { id:'L5', name:'Level 6 Year 1', shortName:'L6Y1' },
    { id:'L6', name:'Level 6 Year 2', shortName:'L6Y2' },
    { id:'L7', name:'Level 6 Year 3', shortName:'L6Y3' },
  ],
  intakes: ['August 2023','January 2024','August 2024','January 2025','August 2025','August 2026'],
  statuses: ['Active','Inactive','Suspended','Graduated','Deferred','Withdrawn'],
};

/* ── SEED STUDENTS ── */
function generateStudents() {
  const photos = [
    'https://i.pravatar.cc/150?img=1',
    'https://i.pravatar.cc/150?img=2',
    'https://i.pravatar.cc/150?img=3',
    'https://i.pravatar.cc/150?img=4',
    'https://i.pravatar.cc/150?img=5',
    'https://i.pravatar.cc/150?img=6',
    'https://i.pravatar.cc/150?img=7',
    'https://i.pravatar.cc/150?img=8',
    'https://i.pravatar.cc/150?img=9',
    'https://i.pravatar.cc/150?img=10',
    'https://i.pravatar.cc/150?img=11',
    'https://i.pravatar.cc/150?img=12',
    'https://i.pravatar.cc/150?img=15',
    'https://i.pravatar.cc/150?img=16',
    'https://i.pravatar.cc/150?img=20',
  ];

  const students = [
    { id:'STU001', regNo:'25RP10198', firstName:'Kevin', middleName:'', lastName:'ISHIMWE', gender:'Male',   dob:'2003-05-14', nationality:'Rwandan', email:'keivinishimwe8@gmail.com',  phone:'+250788123456', deptId:'D001', progId:'P001', level:'L6Y1', academicYear:'AY004', semester:'S1', intake:'August 2025', admissionDate:'2025-08-20', graduationDate:'2026-08-31', status:'Active', sponsorship:'Government', photo: photos[0], address:'KN 5 Ave, Kigali', emergencyName:'Jean ISHIMWE', emergencyPhone:'+250788001001' },
    { id:'STU002', regNo:'25RP11291', firstName:'Amina',  middleName:'', lastName:'UMUTONIWASE', gender:'Female', dob:'2004-02-28', nationality:'Rwandan', email:'amina.umutoniwase@rp.ac.rw', phone:'+250782345678', deptId:'D001', progId:'P001', level:'L6Y1', academicYear:'AY004', semester:'S1', intake:'August 2025', admissionDate:'2025-08-20', graduationDate:'2026-08-31', status:'Active', sponsorship:'Government', photo: photos[1], address:'Huye District, Southern Province', emergencyName:'Pierre UMUTONIWASE', emergencyPhone:'+250788002002' },
    { id:'STU003', regNo:'24RP20045', firstName:'Eric',   middleName:'', lastName:'NIYONZIMA', gender:'Male',   dob:'2003-11-10', nationality:'Rwandan', email:'eric.niyonzima@rp.ac.rw',   phone:'+250783456789', deptId:'D002', progId:'P003', level:'L5Y2', academicYear:'AY004', semester:'S1', intake:'August 2024', admissionDate:'2024-08-20', graduationDate:'2027-08-31', status:'Active', sponsorship:'Government', photo: photos[2], address:'Muhanga, Southern Province', emergencyName:'Alice NIYONZIMA', emergencyPhone:'+250788003003' },
    { id:'STU004', regNo:'24RP20098', firstName:'Grace',  middleName:'', lastName:'UWIMANA', gender:'Female', dob:'2004-07-22', nationality:'Rwandan', email:'grace.uwimana@rp.ac.rw',    phone:'+250784567890', deptId:'D003', progId:'P005', level:'L4Y2', academicYear:'AY004', semester:'S1', intake:'August 2024', admissionDate:'2024-08-20', graduationDate:'2026-08-31', status:'Active', sponsorship:'Private', photo: photos[3], address:'Ruhango, Southern Province', emergencyName:'John UWIMANA', emergencyPhone:'+250788004004' },
    { id:'STU005', regNo:'23RP30123', firstName:'David',  middleName:'', lastName:'HAKIZIMANA', gender:'Male',   dob:'2002-09-05', nationality:'Rwandan', email:'david.hakizimana@rp.ac.rw', phone:'+250785678901', deptId:'D001', progId:'P002', level:'L6Y3', academicYear:'AY004', semester:'S1', intake:'August 2023', admissionDate:'2023-08-20', graduationDate:'2026-08-31', status:'Active', sponsorship:'Government', photo: photos[4], address:'Nyanza, Southern Province', emergencyName:'Marie HAKIZIMANA', emergencyPhone:'+250788005005' },
    { id:'STU006', regNo:'25RP10234', firstName:'Liliane',middleName:'', lastName:'MUKAMANA', gender:'Female', dob:'2004-04-18', nationality:'Rwandan', email:'liliane.mukamana@rp.ac.rw', phone:'+250786789012', deptId:'D005', progId:'P008', level:'L5Y1', academicYear:'AY004', semester:'S1', intake:'August 2025', admissionDate:'2025-08-20', graduationDate:'2027-08-31', status:'Active', sponsorship:'Government', photo: photos[5], address:'Gisagara, Southern Province', emergencyName:'Paul MUKAMANA', emergencyPhone:'+250788006006' },
    { id:'STU007', regNo:'25RP10301', firstName:'Jean',   middleName:'Pierre', lastName:'NSHIMIYIMANA', gender:'Male', dob:'2003-12-30', nationality:'Rwandan', email:'jp.nshimiyimana@rp.ac.rw', phone:'+250787890123', deptId:'D002', progId:'P004', level:'L5Y1', academicYear:'AY004', semester:'S1', intake:'August 2025', admissionDate:'2025-08-20', graduationDate:'2028-08-31', status:'Active', sponsorship:'Government', photo: photos[6], address:'Kamonyi, Southern Province', emergencyName:'Claudine NSHIMIYIMANA', emergencyPhone:'+250788007007' },
    { id:'STU008', regNo:'24RP20156', firstName:'Sandrine',middleName:'', lastName:'UWASE', gender:'Female', dob:'2004-08-11', nationality:'Rwandan', email:'sandrine.uwase@rp.ac.rw', phone:'+250788901234', deptId:'D006', progId:'P009', level:'L4Y2', academicYear:'AY004', semester:'S1', intake:'August 2024', admissionDate:'2024-08-20', graduationDate:'2026-08-31', status:'Active', sponsorship:'Private', photo: photos[7], address:'Butare, Southern Province', emergencyName:'Emmanuel UWASE', emergencyPhone:'+250788008008' },
    { id:'STU009', regNo:'23RP30210', firstName:'Patrick',middleName:'', lastName:'HABIMANA', gender:'Male',   dob:'2002-06-25', nationality:'Rwandan', email:'patrick.habimana@rp.ac.rw', phone:'+250789012345', deptId:'D004', progId:'P007', level:'L5Y2', academicYear:'AY004', semester:'S1', intake:'August 2023', admissionDate:'2023-08-20', graduationDate:'2025-08-31', status:'Graduated', sponsorship:'Government', photo: photos[8], address:'Nyaruguru, Southern Province', emergencyName:'Diane HABIMANA', emergencyPhone:'+250788009009' },
    { id:'STU010', regNo:'26RP40011', firstName:'Chantal',middleName:'', lastName:'BIZIMANA', gender:'Female', dob:'2005-01-15', nationality:'Rwandan', email:'chantal.bizimana@rp.ac.rw', phone:'+250780123456', deptId:'D001', progId:'P001', level:'L4Y1', academicYear:'AY004', semester:'S1', intake:'August 2026', admissionDate:'2026-08-20', graduationDate:'2028-08-31', status:'Active', sponsorship:'Government', photo: photos[9], address:'Huye, Southern Province', emergencyName:'Gerard BIZIMANA', emergencyPhone:'+250788010010' },
    { id:'STU011', regNo:'26RP40022', firstName:'Innocent',middleName:'', lastName:'NZABONIMPA', gender:'Male', dob:'2005-03-20', nationality:'Rwandan', email:'innocent.nzabonimpa@rp.ac.rw', phone:'+250781234567', deptId:'D003', progId:'P006', level:'L4Y1', academicYear:'AY004', semester:'S1', intake:'August 2026', admissionDate:'2026-08-20', graduationDate:'2028-08-31', status:'Active', sponsorship:'Private', photo: photos[10], address:'Rusizi, Western Province', emergencyName:'Monique NZABONIMPA', emergencyPhone:'+250788011011' },
    { id:'STU012', regNo:'24RP20178', firstName:'Vestine',middleName:'', lastName:'NYIRANEZA', gender:'Female', dob:'2003-10-07', nationality:'Rwandan', email:'vestine.nyiraneza@rp.ac.rw', phone:'+250782345670', deptId:'D002', progId:'P003', level:'L5Y2', academicYear:'AY004', semester:'S1', intake:'August 2024', admissionDate:'2024-08-20', graduationDate:'2027-08-31', status:'Inactive', sponsorship:'Government', photo: photos[11], address:'Ngoma, Eastern Province', emergencyName:'Daniel NYIRANEZA', emergencyPhone:'+250788012012' },
    { id:'STU013', regNo:'25RP10399', firstName:'Faustin',middleName:'', lastName:'MUGABO', gender:'Male',   dob:'2003-07-14', nationality:'Rwandan', email:'faustin.mugabo@rp.ac.rw', phone:'+250783456701', deptId:'D005', progId:'P008', level:'L5Y1', academicYear:'AY004', semester:'S1', intake:'August 2025', admissionDate:'2025-08-20', graduationDate:'2027-08-31', status:'Active', sponsorship:'Government', photo: photos[12], address:'Muhanga, Southern Province', emergencyName:'Josiane MUGABO', emergencyPhone:'+250788013013' },
    { id:'STU014', regNo:'26RP40033', firstName:'Brigitte',middleName:'', lastName:'UWINGABIRE', gender:'Female', dob:'2005-05-30', nationality:'Rwandan', email:'brigitte.uwingabire@rp.ac.rw', phone:'+250784567012', deptId:'D006', progId:'P009', level:'L4Y1', academicYear:'AY004', semester:'S1', intake:'August 2026', admissionDate:'2026-08-20', graduationDate:'2028-08-31', status:'Active', sponsorship:'Government', photo: photos[13], address:'Rubavu, Western Province', emergencyName:'Albert UWINGABIRE', emergencyPhone:'+250788014014' },
    { id:'STU015', regNo:'23RP30299', firstName:'Cedric', middleName:'', lastName:'NKURUNZIZA', gender:'Male',   dob:'2001-12-04', nationality:'Rwandan', email:'cedric.nkurunziza@rp.ac.rw', phone:'+250785678013', deptId:'D004', progId:'P007', level:'L6Y2', academicYear:'AY004', semester:'S1', intake:'August 2023', admissionDate:'2023-08-20', graduationDate:'2025-08-31', status:'Active', sponsorship:'Government', photo: photos[14], address:'Karongi, Western Province', emergencyName:'Solange NKURUNZIZA', emergencyPhone:'+250788015015' },
  ];

  // Add computed fields
  students.forEach(s => {
    s.fullName = `${s.firstName} ${s.middleName ? s.middleName + ' ' : ''}${s.lastName}`;
    s.cardStatus = 'none'; // will be updated when card generated
    s.createdAt = s.admissionDate;
    s.updatedAt = s.admissionDate;
  });

  return students;
}

/* ── SEED CARDS ── */
function generateSeedCards(students) {
  const now = new Date();
  const cards = [];

  // Generate cards for first 10 students
  students.slice(0, 10).forEach((s, idx) => {
    const issueDate = new Date(s.admissionDate);
    const expiryDate = new Date(issueDate);
    expiryDate.setFullYear(expiryDate.getFullYear() + 1);

    const isExpired = expiryDate < now;
    const cardStatus = (s.id === 'STU009') ? 'replaced' : (isExpired ? 'expired' : 'active');

    const card = {
      id:          `CARD${String(idx + 1).padStart(4,'0')}`,
      cardNo:      `RP-H-${issueDate.getFullYear()}-${String(10000 + idx).slice(1)}`,
      studentId:   s.id,
      regNo:       s.regNo,
      verifyRef:   `VRF-${s.regNo}-${String(Date.now() + idx).slice(-6)}`,
      issueDate:   issueDate.toISOString().split('T')[0],
      expiryDate:  expiryDate.toISOString().split('T')[0],
      status:      cardStatus,
      generatedBy: 'ADM001',
      generatedAt: issueDate.toISOString(),
      printedAt:   null,
      replacedBy:  null,
      notes:       '',
    };

    cards.push(card);
    s.cardStatus = cardStatus;
  });

  return cards;
}

/* ── SEED REQUESTS ── */
function generateSeedRequests(students) {
  return [
    { id:'REQ001', refNo:'CREQ-2026-0001', studentId:'STU011', regNo:'26RP40022', type:'first-time', reason:'New student, requires first-time card issuance.', description:'', status:'pending',    submittedAt:'2026-11-15T09:30:00', reviewedAt:null, reviewedBy:null, adminResponse:'', supportDoc:null },
    { id:'REQ002', refNo:'CREQ-2026-0002', studentId:'STU012', regNo:'24RP20178', type:'lost',       reason:'Card was lost during travel.', description:'Lost the card on 2026-10-20 during travel to Kigali.', status:'approved',   submittedAt:'2026-10-25T11:00:00', reviewedAt:'2026-10-28T10:00:00', reviewedBy:'ADM002', adminResponse:'Request approved. Please collect your replacement card from the student affairs office.', supportDoc:null },
    { id:'REQ003', refNo:'CREQ-2026-0003', studentId:'STU013', regNo:'25RP10399', type:'damaged',    reason:'Card is physically damaged and unreadable.', description:'The QR code is scratched and photo is faded.', status:'processing', submittedAt:'2026-11-20T14:00:00', reviewedAt:'2026-11-21T09:00:00', reviewedBy:'ADM001', adminResponse:'Replacement card being prepared.', supportDoc:null },
    { id:'REQ004', refNo:'CREQ-2026-0004', studentId:'STU014', regNo:'26RP40033', type:'first-time', reason:'First-time card for newly registered student.', description:'', status:'pending',    submittedAt:'2026-11-28T10:00:00', reviewedAt:null, reviewedBy:null, adminResponse:'', supportDoc:null },
    { id:'REQ005', refNo:'CREQ-2026-0005', studentId:'STU015', regNo:'23RP30299', type:'expired',    reason:'Card expired in August 2024.', description:'Card expired and needs renewal for continued academic year.', status:'completed',  submittedAt:'2026-10-01T08:00:00', reviewedAt:'2026-10-03T14:00:00', reviewedBy:'ADM001', adminResponse:'New card has been generated and is ready for collection.', supportDoc:null },
    { id:'REQ006', refNo:'CREQ-2026-0006', studentId:'STU005', regNo:'23RP30123', type:'correction', reason:'Name was misspelled on the card.', description:'First name printed as "Davide" instead of "David".', status:'review',     submittedAt:'2026-11-10T13:00:00', reviewedAt:'2026-11-12T10:00:00', reviewedBy:'ADM002', adminResponse:'Verification in progress with registrar.', supportDoc:null },
  ];
}

/* ── SEED NOTIFICATIONS ── */
function generateSeedNotifications(students) {
  return [
    { id:'N001', title:'Card Ready for Collection', message:'Your student ID card is ready. Please collect it from the Student Affairs office.', category:'card-ready', targetType:'student', targetId:'STU002', sentAt:'2026-11-25T10:00:00', readBy:[], sentBy:'ADM001' },
    { id:'N002', title:'Card Request Approved', message:'Your replacement card request (CREQ-2026-0002) has been approved.', category:'request-update', targetType:'student', targetId:'STU012', sentAt:'2026-10-28T10:30:00', readBy:[], sentBy:'ADM002' },
    { id:'N003', title:'Registration Update Required', message:'Please submit your updated emergency contact information at the registrar office.', category:'registration', targetType:'dept', targetId:'D001', sentAt:'2026-11-20T09:00:00', readBy:[], sentBy:'ADM001' },
    { id:'N004', title:'Academic Year 2026-2027 Registration Open', message:'Student registration for academic year 2026-2027 is now open. Visit the portal to complete your registration.', category:'announcement', targetType:'all', targetId:null, sentAt:'2026-09-01T08:00:00', readBy:[], sentBy:'ADM001' },
    { id:'N005', title:'Card Ready for Collection', message:'Your student ID card for academic year 2026-2027 is ready for collection.', category:'card-ready', targetType:'student', targetId:'STU001', sentAt:'2026-11-28T14:00:00', readBy:[], sentBy:'ADM001' },
    { id:'N006', title:'System Maintenance Notice', message:'The SmartCard portal will be under maintenance on Saturday 5th December 2026, 11pm–2am.', category:'announcement', targetType:'all', targetId:null, sentAt:'2026-12-01T10:00:00', readBy:[], sentBy:'ADM001' },
  ];
}

/* ── SEED STUDENT INFO UPDATE REQUESTS ── */
function generateSeedStudentUpdates() {
  return [
    {
      id: 'UPD001', refNo: 'SIR-2026-0001', studentId: 'STU010', regNo: '26RP40011',
      changes: { phone: '+250780999888', address: 'Huye Campus, Room B12', emergencyName: 'Gerard BIZIMANA', emergencyPhone: '+250780999000' },
      photo: null,
      reason: 'Moved to campus residence and changed phone number.',
      status: 'pending', submittedAt: '2026-12-01T09:15:00',
      reviewedAt: null, reviewedBy: null, adminResponse: '', appliedAt: null,
    },
    {
      id: 'UPD002', refNo: 'SIR-2026-0002', studentId: 'STU004', regNo: '24RP20098',
      changes: { emergencyPhone: '+250780777666' },
      photo: null,
      reason: 'Emergency contact number changed.',
      status: 'approved', submittedAt: '2026-11-18T10:00:00',
      reviewedAt: '2026-11-20T14:30:00', reviewedBy: 'ADM001',
      adminResponse: 'Approved and applied to the record.', appliedAt: '2026-11-20T14:30:00',
    },
  ];
}

/* ── SEED CARD PAYMENTS ── */
function generateSeedPayments(students) {
  const methods = ['MTN MoMo', 'Airtel Money', 'Bank Transfer'];
  const paid = ['STU001','STU002','STU003','STU004','STU005','STU006','STU007','STU008','STU010'];
  return paid.map((sid, i) => {
    const s = students.find(x => x.id === sid);
    const paidAt = new Date(s.admissionDate); paidAt.setDate(paidAt.getDate() + 2);
    return {
      id: 'PAY' + String(i + 1).padStart(3, '0'),
      refNo: 'RCP-' + paidAt.getFullYear() + '-' + String(10001 + i),
      studentId: sid, regNo: s.regNo,
      type: 'new-card', amount: CARD_FEES['new-card'],
      method: methods[i % methods.length],
      status: 'completed',
      paidAt: paidAt.toISOString(),
      usedForCard: i < 4 ? ('CARD' + String(i + 1).padStart(4, '0')) : null,
      consumedAt: i < 4 ? paidAt.toISOString() : null,
    };
  });
}

/* ── SEED ACTIVITY LOG ── */
function generateSeedActivityLog() {
  return [
    { id:'LOG001', adminId:'ADM001', adminName:'Super Admin', action:'Student Registered', target:'Kevin ISHIMWE (25RP10198)', category:'student', createdAt:'2025-08-20T09:00:00' },
    { id:'LOG002', adminId:'ADM001', adminName:'Super Admin', action:'Student Card Generated', target:'Kevin ISHIMWE – Card RP-H-2025-00001', category:'card', createdAt:'2025-08-21T10:30:00' },
    { id:'LOG003', adminId:'ADM002', adminName:'Card Officer', action:'Student Card Generated', target:'Amina UMUTONIWASE – Card RP-H-2025-00002', category:'card', createdAt:'2025-08-21T11:00:00' },
    { id:'LOG004', adminId:'ADM003', adminName:'Registrar', action:'Student Information Updated', target:'Eric NIYONZIMA (24RP20045) – Phone number updated', category:'student', createdAt:'2026-10-15T14:00:00' },
    { id:'LOG005', adminId:'ADM002', adminName:'Card Officer', action:'Card Request Approved', target:'CREQ-2026-0002 – Sandrine UWASE', category:'request', createdAt:'2026-10-28T10:00:00' },
    { id:'LOG006', adminId:'ADM001', adminName:'Super Admin', action:'Department Created', target:'ICT Department', category:'department', createdAt:'2024-01-15T08:00:00' },
    { id:'LOG007', adminId:'ADM001', adminName:'Super Admin', action:'Card Deactivated', target:'Card RP-H-2024-00009 – Patrick HABIMANA', category:'card', createdAt:'2026-09-05T09:00:00' },
    { id:'LOG008', adminId:'ADM002', adminName:'Card Officer', action:'Bulk Cards Generated', target:'5 cards for ICT Department – Intake August 2026', category:'card', createdAt:'2026-09-10T15:30:00' },
    { id:'LOG009', adminId:'ADM003', adminName:'Registrar', action:'Student Registered', target:'Chantal BIZIMANA (26RP40011)', category:'student', createdAt:'2026-08-20T10:00:00' },
    { id:'LOG010', adminId:'ADM002', adminName:'Card Officer', action:'Replacement Card Generated', target:'Cedric NKURUNZIZA – Request CREQ-2026-0005', category:'card', createdAt:'2026-10-04T09:00:00' },
  ];
}

/* ── ADMIN USERS ── */
const SEED_ADMIN_USERS = [
  { id:'ADM001', name:'Super Admin', email:'admin@rp.ac.rw',         password:'Admin@123', role:'super-admin',    roleLabel:'Super Administrator',           avatar:null },
  { id:'ADM002', name:'Card Officer',email:'cards@rp.ac.rw',         password:'Card@123',  role:'card-officer',   roleLabel:'Card Management Officer',       avatar:null },
  { id:'ADM003', name:'Jean Registrar',email:'registrar@rp.ac.rw',   password:'Reg@1234',  role:'registrar',      roleLabel:'Registrar',                     avatar:null },
  { id:'ADM004', name:'Affairs Admin', email:'affairs@rp.ac.rw',     password:'Aff@1234',  role:'student-affairs',roleLabel:'Student Affairs Administrator', avatar:null },
  { id:'ADM005', name:'Dept Admin ICT',email:'dept.ict@rp.ac.rw',    password:'Dept@123',  role:'dept-admin',     roleLabel:'Department Administrator',      avatar:null },
];

/* ── SETTINGS DEFAULTS ── */
const DEFAULT_SETTINGS = {
  collegeName:   'Rwanda Polytechnic – Huye College',
  collegeShort:  'RP Huye',
  address:       'Huye District, Southern Province',
  poBox:         'P.O BOX: 572 HUYE-RWANDA',
  email:         'info@iprchuye.rp.ac.rw',
  website:       'www.iprchuye.rp.ac.rw',
  phone:         '+250 791 447 408',
  currentYear:   'AY004',
  cardValidity:  12, // months
  motto:         'Skills for a better destiny',
  principalName: 'The Principal',
  logoPath:      null,
};

/* ============================================================
   PUBLIC API
   ============================================================ */

const Storage = {
  /* generic */
  get(key)       { try { return JSON.parse(localStorage.getItem(key)) || null; } catch { return null; } },
  set(key, val)  { localStorage.setItem(key, JSON.stringify(val)); },
  remove(key)    { localStorage.removeItem(key); },

  /* ── Students ── */
  getStudents()       { return this.get(STORAGE_KEYS.STUDENTS) || []; },
  saveStudents(arr)   { this.set(STORAGE_KEYS.STUDENTS, arr); },
  getStudent(id)      { return this.getStudents().find(s => s.id === id) || null; },
  getStudentByReg(r)  { return this.getStudents().find(s => s.regNo === r) || null; },
  addStudent(s)       { const arr = this.getStudents(); arr.push(s); this.saveStudents(arr); },
  updateStudent(s)    {
    const arr = this.getStudents();
    const idx = arr.findIndex(x => x.id === s.id);
    if (idx !== -1) { arr[idx] = { ...arr[idx], ...s }; this.saveStudents(arr); return true; }
    return false;
  },
  deleteStudent(id)   {
    const arr = this.getStudents().filter(s => s.id !== id);
    this.saveStudents(arr);
  },

  /* ── Departments ── */
  getDepts()          { return this.get(STORAGE_KEYS.DEPARTMENTS) || []; },
  saveDepts(arr)      { this.set(STORAGE_KEYS.DEPARTMENTS, arr); },
  getDept(id)         { return this.getDepts().find(d => d.id === id) || null; },
  addDept(d)          { const arr = this.getDepts(); arr.push(d); this.saveDepts(arr); },
  updateDept(d)       { const arr = this.getDepts(); const i = arr.findIndex(x=>x.id===d.id); if(i!==-1){arr[i]={...arr[i],...d};this.saveDepts(arr);} },
  deleteDept(id)      { this.saveDepts(this.getDepts().filter(d=>d.id!==id)); },

  /* ── Programmes ── */
  getProgs()          { return this.get(STORAGE_KEYS.PROGRAMMES) || []; },
  saveProgs(arr)      { this.set(STORAGE_KEYS.PROGRAMMES, arr); },
  getProg(id)         { return this.getProgs().find(p => p.id === id) || null; },
  addProg(p)          { const arr = this.getProgs(); arr.push(p); this.saveProgs(arr); },
  updateProg(p)       { const arr = this.getProgs(); const i = arr.findIndex(x=>x.id===p.id); if(i!==-1){arr[i]={...arr[i],...p};this.saveProgs(arr);} },
  deleteProg(id)      { this.saveProgs(this.getProgs().filter(p=>p.id!==id)); },

  /* ── Academics ── */
  getAcademics()      { return this.get(STORAGE_KEYS.ACADEMICS) || SEED_ACADEMICS; },
  saveAcademics(a)    { this.set(STORAGE_KEYS.ACADEMICS, a); },

  /* ── Cards ── */
  getCards()          { return this.get(STORAGE_KEYS.CARDS) || []; },
  saveCards(arr)      { this.set(STORAGE_KEYS.CARDS, arr); },
  getCard(id)         { return this.getCards().find(c => c.id === id) || null; },
  getCardByStudent(sid){ return this.getCards().find(c => c.studentId === sid && c.status !== 'replaced') || null; },
  getCardByRef(ref)   { return this.getCards().find(c => c.verifyRef === ref) || null; },
  addCard(c)          { const arr = this.getCards(); arr.push(c); this.saveCards(arr); },
  updateCard(c)       {
    const arr = this.getCards();
    const i = arr.findIndex(x=>x.id===c.id);
    if(i!==-1){arr[i]={...arr[i],...c};this.saveCards(arr); return true;}
    return false;
  },

  /* ── Requests ── */
  getRequests()       { return this.get(STORAGE_KEYS.REQUESTS) || []; },
  saveRequests(arr)   { this.set(STORAGE_KEYS.REQUESTS, arr); },
  getRequest(id)      { return this.getRequests().find(r=>r.id===id)||null; },
  addRequest(r)       { const arr = this.getRequests(); arr.push(r); this.saveRequests(arr); },
  updateRequest(r)    { const arr=this.getRequests(); const i=arr.findIndex(x=>x.id===r.id); if(i!==-1){arr[i]={...arr[i],...r};this.saveRequests(arr);} },

  /* ── Notifications ── */
  getNotifications()  { return this.get(STORAGE_KEYS.NOTIFICATIONS) || []; },
  saveNotifications(a){ this.set(STORAGE_KEYS.NOTIFICATIONS, a); },
  addNotification(n)  { const arr=this.getNotifications(); arr.unshift(n); this.saveNotifications(arr); },
  markNotifRead(nid, uid) {
    const arr = this.getNotifications();
    const n = arr.find(x=>x.id===nid);
    if(n && !n.readBy.includes(uid)) { n.readBy.push(uid); this.saveNotifications(arr); }
  },

  /* ── Activity Log ── */
  getLog()            { return this.get(STORAGE_KEYS.ACTIVITY_LOG) || []; },
  saveLog(arr)        { this.set(STORAGE_KEYS.ACTIVITY_LOG, arr); },
  addLog(entry)       { const arr=this.getLog(); arr.unshift(entry); if(arr.length>200) arr.length=200; this.saveLog(arr); },

  /* ── Settings ── */
  getSettings()       { return { ...DEFAULT_SETTINGS, ...(this.get(STORAGE_KEYS.SETTINGS)||{}) }; },
  saveSettings(s)     { this.set(STORAGE_KEYS.SETTINGS, s); },

  /* ── Student Info Update Requests ──
     Students request changes (incl. new photo); applied
     only after admin approval. */
  getStudentUpdates()    { return this.get(STORAGE_KEYS.STUDENT_UPDATES) || []; },
  saveStudentUpdates(a) { this.set(STORAGE_KEYS.STUDENT_UPDATES, a); },
  getStudentUpdate(id)  { return this.getStudentUpdates().find(u => u.id === id) || null; },
  addStudentUpdate(u)   { const a = this.getStudentUpdates(); a.push(u); this.saveStudentUpdates(a); },
  updateStudentUpdate(u){ const a = this.getStudentUpdates(); const i = a.findIndex(x => x.id === u.id); if (i !== -1) { a[i] = { ...a[i], ...u }; this.saveStudentUpdates(a); } },
  getPendingStudentUpdate(studentId) {
    return this.getStudentUpdates().find(u => u.studentId === studentId && u.status === 'pending') || null;
  },

  /* Apply an approved update request to the student record */
  applyStudentUpdate(update) {
    const s = this.getStudent(update.studentId);
    if (!s) return false;
    if (update.changes && Object.keys(update.changes).length) {
      Object.assign(s, update.changes);
      if (s.firstName || s.lastName) {
        s.fullName = `${s.firstName} ${s.middleName ? s.middleName + ' ' : ''}${s.lastName}`.trim();
      }
    }
    if (update.photo) s.photo = update.photo;
    s.updatedAt = new Date().toISOString();
    this.updateStudent(s);
    update.appliedAt = new Date().toISOString();
    this.updateStudentUpdate(update);
    return true;
  },

  /* ── Card Info Requests (Admin → Student) ──────────────────
     Admin sends a request asking a student to confirm / update
     their info before a card is generated (new or replacement).
     The student fills in the form; on submission it goes to the
     standard update-approval flow.  Admin then generates the
     card once approved. */
  getCardInfoRequests()     { return this.get(STORAGE_KEYS.CARD_INFO_REQUESTS) || []; },
  saveCardInfoRequests(a)   { this.set(STORAGE_KEYS.CARD_INFO_REQUESTS, a); },
  getCardInfoRequest(id)    { return this.getCardInfoRequests().find(r => r.id === id) || null; },
  addCardInfoRequest(r)     { const a = this.getCardInfoRequests(); a.unshift(r); this.saveCardInfoRequests(a); },
  updateCardInfoRequest(r)  {
    const a = this.getCardInfoRequests();
    const i = a.findIndex(x => x.id === r.id);
    if (i !== -1) { a[i] = { ...a[i], ...r }; this.saveCardInfoRequests(a); }
  },
  getCardInfoRequestsForStudent(studentId) {
    return this.getCardInfoRequests().filter(r => r.studentId === studentId);
  },
  getPendingCardInfoRequest(studentId) {
    return this.getCardInfoRequests().find(r => r.studentId === studentId && r.status === 'pending') || null;
  },

  /* ── Card Fee Payments ──
     A completed, unconsumed payment is required before a card
     (or replacement card) can be issued. */
  getPayments()    { return this.get(STORAGE_KEYS.PAYMENTS) || []; },
  savePayments(a)  { this.set(STORAGE_KEYS.PAYMENTS, a); },
  addPayment(p)    { const a = this.getPayments(); a.unshift(p); this.savePayments(a); },
  updatePayment(p) { const a = this.getPayments(); const i = a.findIndex(x => x.id === p.id); if (i !== -1) { a[i] = { ...a[i], ...p }; this.savePayments(a); } },
  getPaymentsFor(studentId) { return this.getPayments().filter(p => p.studentId === studentId); },
  /* A valid payment = completed and not yet used for a card */
  getValidPayment(studentId) {
    return this.getPayments().find(p => p.studentId === studentId && p.status === 'completed' && !p.usedForCard) || null;
  },
  hasValidPayment(studentId) { return !!this.getValidPayment(studentId); },
  consumePayment(studentId, cardId) {
    const p = this.getValidPayment(studentId);
    if (p) { p.usedForCard = cardId; p.consumedAt = new Date().toISOString(); this.updatePayment(p); }
    return p;
  },

  /* ── Message Outbox (simulated Email + SMS) ── */
  getOutbox()     { return this.get(STORAGE_KEYS.OUTBOX) || []; },
  saveOutbox(a)   { this.set(STORAGE_KEYS.OUTBOX, a); },
  addOutbox(m)    { const a = this.getOutbox(); a.unshift(m); this.saveOutbox(a); },
  getOutboxForStudent(studentId) {
    return this.getOutbox().filter(m => m.studentId === studentId);
  },

  /* ── Auth ── */
  getCurrentUser()    { return this.get(STORAGE_KEYS.CURRENT_USER) || null; },
  setCurrentUser(u)   { this.set(STORAGE_KEYS.CURRENT_USER, u); },
  clearCurrentUser()  { this.remove(STORAGE_KEYS.CURRENT_USER); },
  getAdminUsers()     { return this.get(STORAGE_KEYS.ADMIN_USERS) || SEED_ADMIN_USERS; },

  /* ── HELPERS ── */
  getDeptName(id)   { const d=this.getDept(id); return d?d.name:'Unknown Department'; },
  getProgName(id)   { const p=this.getProg(id); return p?p.name:'Unknown Programme'; },
  getProgCode(id)   { const p=this.getProg(id); return p?p.code:''; },
  getLevelName(id)  { const a=this.getAcademics(); const l=a.levels.find(x=>x.id===id); return l?l.name:id; },
  getYearLabel(id)  { const a=this.getAcademics(); const y=a.years.find(x=>x.id===id); return y?y.label:id; },

  /* ── Generate IDs ── */
  newId(prefix) {
    return prefix + Date.now().toString(36).toUpperCase() + Math.random().toString(36).slice(2,5).toUpperCase();
  },

  /* ── SEED / RESET ── */
  seed() {
    if (this.get('rp_seeded')) {
      // Ensure newer stores exist for sessions seeded before they were added
      if (!localStorage.getItem(STORAGE_KEYS.STUDENT_UPDATES)) {
        this.saveStudentUpdates(generateSeedStudentUpdates());
      }
      if (!localStorage.getItem(STORAGE_KEYS.PAYMENTS)) {
        this.savePayments(generateSeedPayments(this.getStudents()));
      }
      if (!localStorage.getItem(STORAGE_KEYS.OUTBOX)) {
        this.saveOutbox([]);
      }
      if (!localStorage.getItem(STORAGE_KEYS.CARD_INFO_REQUESTS)) {
        this.saveCardInfoRequests([]);
      }
      return; // already seeded
    }

    this.saveDepts(SEED_DEPARTMENTS);
    this.saveProgs(SEED_PROGRAMMES);
    this.saveAcademics(SEED_ACADEMICS);
    this.set(STORAGE_KEYS.ADMIN_USERS, SEED_ADMIN_USERS);

    const students = generateStudents();
    const cards    = generateSeedCards(students);
    const requests = generateSeedRequests(students);
    const notifs   = generateSeedNotifications(students);
    const log      = generateSeedActivityLog();

    this.saveStudents(students);
    this.saveCards(cards);
    this.saveRequests(requests);
    this.saveStudentUpdates(generateSeedStudentUpdates());
    this.savePayments(generateSeedPayments(students));
    this.saveCardInfoRequests([]);
    this.saveNotifications(notifs);
    this.saveLog(log);
    this.saveSettings(DEFAULT_SETTINGS);

    // Update dept/prog student counts
    const depts = this.getDepts();
    const progs = this.getProgs();
    students.forEach(s => {
      const d = depts.find(x=>x.id===s.deptId); if(d) d.students++;
      const p = progs.find(x=>x.id===s.progId); if(p) p.students++;
    });
    this.saveDepts(depts);
    this.saveProgs(progs);

    localStorage.setItem('rp_seeded', '1');
    console.log('RP Huye SmartCard: Demo data seeded successfully.');
  },

  reset() {
    Object.values(STORAGE_KEYS).forEach(k => localStorage.removeItem(k));
    localStorage.removeItem('rp_seeded');
    this.seed();
    window.location.reload();
  },
};

// Auto-seed on first load
Storage.seed();

// Export
window.Storage = Storage;
window.STORAGE_KEYS = STORAGE_KEYS;
